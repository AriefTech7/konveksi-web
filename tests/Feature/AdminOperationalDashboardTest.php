<?php

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\RequestPesanans\Pages\ListRequestPesanans;
use App\Filament\Widgets\LatestOrders;
use App\Filament\Widgets\NeedsAttention;
use App\Filament\Widgets\OrderOverview;
use App\Models\customer;
use App\Models\katalog;
use App\Models\kategori_produk;
use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\OrderQuote;
use App\Models\OrderWorkflowAudit;
use App\Models\RequestPesanan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function operationalRequest(string $name): RequestPesanan
{
    $customer = customer::query()->create(['nama_customer' => $name, 'nomor_whatsapp' => '6281234567890']);
    $category = kategori_produk::query()->firstOrCreate(['nama_kategori' => 'Kaos']);
    $product = katalog::query()->firstOrCreate(['nama_katalog' => 'Kaos Kerja'], ['kategori_id' => $category->getKey(), 'harga' => 50000]);

    return RequestPesanan::factory()->forCustomerAndKatalog($customer->getKey(), $product->getKey())->create();
}

function operationalOrder(RequestPesanan $request, User $user, string $status, ?string $deadline = null): Order
{
    return Order::query()->create([
        'request_id' => $request->getKey(), 'nomor_order' => 'ORDER-'.$request->getKey(),
        'status' => $status, 'katalog_id' => $request->katalog_id,
        'jumlah_pesanan' => 24, 'total_harga' => 1000000,
        'created_by' => $user->getKey(), 'deadline_produksi' => $deadline,
    ]);
}

function operationalQuote(RequestPesanan $request, User $user, bool $expired = false, bool $approved = false): OrderQuote
{
    $quote = OrderQuote::factory()->create([
        'request_id' => $request->getKey(), 'created_by' => $user->getKey(),
        'status' => $approved ? 'approved' : 'pending',
        'expires_at' => $expired ? now()->subDay() : now()->addDays(7),
    ]);
    $request->update(['active_quote_id' => $quote->getKey(), 'status' => $approved ? 'menunggu_dp' : 'menunggu_persetujuan']);

    return $quote;
}

it('counts active orders separately from drafts completed orders and cancellations', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    foreach (['draft', 'menunggu_pembayaran', 'produksi', 'selesai', 'dibatalkan'] as $status) {
        operationalOrder(operationalRequest($status), $user, $status);
    }
    $html = Livewire::test(OrderOverview::class)->html();
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $xpath = new DOMXPath($document);
    $labels = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " fi-wi-stats-overview-stat-label ")]');
    $values = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " fi-wi-stats-overview-stat-value ")]');
    $stats = [];
    foreach ($labels as $index => $label) {
        $stats[trim($label->textContent)] = trim($values->item($index)->textContent);
    }
    expect($stats)->toBe(['Order Aktif' => '2', 'Draft Internal' => '1', 'Dalam Produksi' => '1']);
});

it('links the active order card to a list excluding drafts and closed orders', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $active = operationalOrder(operationalRequest('Pekerjaan Aktif'), $user, 'produksi');
    $draft = operationalOrder(operationalRequest('Draft Internal'), $user, 'draft');
    $closed = operationalOrder(operationalRequest('Pekerjaan Selesai'), $user, 'selesai');

    $this->get(OrderResource::getUrl('index', ['filters' => ['aktif' => ['isActive' => true]]]))
        ->assertOk()->assertSee($active->nomor_order)->assertDontSee($draft->nomor_order)->assertDontSee($closed->nomor_order);
});

it('shows actionable quotation and deposit queues without unrelated empty panels', function () {
    $this->freezeTime();
    $user = User::factory()->create();
    $this->actingAs($user);
    $expired = operationalRequest('Penawaran Lama');
    operationalQuote($expired, $user, expired: true);
    $pending = operationalRequest('Menunggu Jawaban');
    operationalQuote($pending, $user);
    $deposit = operationalRequest('Menunggu Transfer');
    operationalQuote($deposit, $user, approved: true);
    operationalOrder($deposit, $user, 'draft');

    Livewire::test(NeedsAttention::class)
        ->assertSee('Penawaran Kedaluwarsa')->assertSee('Penawaran Lama')->assertSee('Perbarui penawaran')
        ->assertSee('Menunggu Persetujuan')->assertSee('Menunggu Jawaban')->assertSee('Catat persetujuan')
        ->assertSee('Menunggu DP 30%')->assertSee('Menunggu Transfer')->assertSee('Kekurangan DP: Rp 300.000')
        ->assertDontSee('Permintaan Baru')->assertDontSee('Tidak ada pekerjaan yang perlu ditindaklanjuti.');
});

it('keeps expired and valid quotations in separate linked filters', function () {
    $this->freezeTime();
    $user = User::factory()->create();
    $this->actingAs($user);
    $expired = operationalRequest('Kedaluwarsa');
    operationalQuote($expired, $user, expired: true);
    $pending = operationalRequest('Masih Berlaku');
    operationalQuote($pending, $user);

    Livewire::test(ListRequestPesanans::class)->filterTable('penawaran_kedaluwarsa')
        ->assertCanSeeTableRecords([$expired])->assertCanNotSeeTableRecords([$pending]);
    Livewire::test(ListRequestPesanans::class)->filterTable('penawaran_menunggu')
        ->assertCanSeeTableRecords([$pending])->assertCanNotSeeTableRecords([$expired]);
});

it('prioritizes a ready quotation without claiming it has been sent', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $ready = operationalRequest('Siap Kirim');
    $quote = OrderQuote::factory()->create([
        'request_id' => $ready->getKey(), 'created_by' => $user->getKey(),
        'status' => 'ready', 'expires_at' => null,
    ]);
    $ready->update(['active_quote_id' => $quote->getKey(), 'status' => 'siap_dikirim']);

    Livewire::test(NeedsAttention::class)
        ->assertSee('Penawaran Siap Dikirim')
        ->assertSee('Siap Kirim')
        ->assertSee('belum dicatat dikirim')
        ->assertDontSee('Menunggu Persetujuan');
    Livewire::test(ListRequestPesanans::class)->filterTable('penawaran_siap_dikirim')
        ->assertCanSeeTableRecords([$ready]);
});

it('prioritizes overdue work and excludes draft and completed deadlines', function () {
    $this->freezeTime();
    $user = User::factory()->create();
    $this->actingAs($user);
    $overdue = operationalOrder(operationalRequest('Terlambat'), $user, 'produksi', today()->subDay()->toDateString());
    $due = operationalOrder(operationalRequest('Segera Selesai'), $user, 'produksi', today()->addDay()->toDateString());
    $draft = operationalOrder(operationalRequest('Draft Bukan Produksi'), $user, 'draft', today()->subDay()->toDateString());
    $completed = operationalOrder(operationalRequest('Selesai'), $user, 'selesai', today()->subDay()->toDateString());

    Livewire::test(NeedsAttention::class)
        ->assertSeeInOrder(['Lewat Tenggat', 'Deadline Produksi 7 Hari'])
        ->assertSee($overdue->nomor_order)->assertSee($due->nomor_order)
        ->assertDontSee($draft->nomor_order)->assertDontSee($completed->nomor_order);
    $this->get(OrderResource::getUrl('index', ['filters' => ['terlambat' => ['isActive' => true]]]))
        ->assertOk()->assertSee($overdue->nomor_order)->assertDontSee($due->nomor_order);
});

it('counts the whole request backlog while showing the oldest three first', function () {
    $this->freezeTime();
    $this->actingAs(User::factory()->create());
    foreach (range(1, 5) as $number) {
        operationalRequest('Antrean '.$number)->forceFill(['created_at' => now()->subDays($number)])->save();
    }
    $widget = Livewire::test(NeedsAttention::class)
        ->assertSee('Antrean 5')->assertSee('Antrean 4')->assertSee('Antrean 3')
        ->assertDontSee('Antrean 1')->assertDontSee('Antrean 2');
    $document = new DOMDocument;
    @$document->loadHTML($widget->html());
    $xpath = new DOMXPath($document);
    expect(trim($xpath->query('//section[@aria-label="Permintaan Baru"]//h3')->item(0)->textContent))->toContain('5');
});

it('keeps internal drafts out of the recent confirmed order table', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $draft = operationalOrder(operationalRequest('Draft'), $user, 'draft');
    $active = operationalOrder(operationalRequest('Aktif'), $user, 'menunggu_pembayaran');
    Livewire::test(LatestOrders::class)->assertCanSeeTableRecords([$active])->assertCanNotSeeTableRecords([$draft]);
});

it('shows plain language audit changes to staff without raw payloads', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $request = operationalRequest('Pelanggan Riwayat');
    operationalQuote($request, $user);
    OrderWorkflowAudit::query()->create([
        'request_id' => $request->getKey(), 'actor_id' => $user->getKey(),
        'action' => 'payment_corrected', 'reason' => 'Nominal sesuai mutasi bank <script>alert("bad")</script>',
        'before' => ['nominal' => 100000, 'referensi' => 'BANK-123'],
        'after' => ['nominal' => 300000, 'referensi' => 'BANK-123'],
    ]);

    Livewire::test(ListRequestPesanans::class)->mountTableAction('quoteHistory', $request->fresh())
        ->assertMountedActionModalSee('Mengoreksi pembayaran')
        ->assertMountedActionModalSee('Rp 100.000')->assertMountedActionModalSee('Rp 300.000')
        ->assertMountedActionModalSee('Menunggu persetujuan')
        ->assertDontSee('payment_corrected')->assertDontSee('Data teknis')
        ->assertDontSeeHtml('<script>alert("bad")</script>');
});

it('does not translate references that happen to match an internal status name', function () {
    $audit = new OrderWorkflowAudit([
        'action' => 'payment_verified', 'before' => null,
        'after' => ['referensi' => 'pending', 'nominal' => 300000],
    ]);
    expect(collect($audit->displayChanges())->firstWhere('label', 'Referensi pembayaran')['after'])->toBe('pending');
});

it('shows payment amounts as separate labelled values in the order detail', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $order = operationalOrder(operationalRequest('Pelanggan Pembayaran'), $user, 'menunggu_pembayaran');
    $category = KategoriKeuangan::query()->create(['nama' => 'Pembayaran', 'jenis' => 'pemasukan', 'aktif' => true]);
    TransaksiKeuangan::query()->create([
        'jenis' => 'pemasukan', 'kategori_keuangan_id' => $category->getKey(), 'order_id' => $order->getKey(),
        'nominal' => 300000, 'tanggal_transaksi' => today(), 'created_by' => $user->getKey(),
    ]);
    Livewire::test(EditOrder::class, ['record' => $order->getKey()])
        ->assertSee('Harga Kesepakatan')->assertSee('Sudah Dibayar')
        ->assertSee('Minimum DP 30%')->assertSee('Sisa Tagihan')->assertSee('DP terpenuhi')
        ->assertSee('Permintaan Awal')->assertDontSee('Referensi Request');
});
