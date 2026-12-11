<?php

use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\RequestPesanans\Pages\ListRequestPesanans;
use App\Filament\Resources\TransaksiKeuangans\Pages\ListTransaksiKeuangans;
use App\Models\customer;
use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\kategori_produk;
use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\OrderQuoteDelivery;
use App\Models\OrderWorkflowAudit;
use App\Models\RequestPesanan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Services\FinanceTransactionService;
use App\Services\OrderProgressService;
use App\Services\OrderQuotationService;
use Filament\Actions\Testing\TestAction;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

/** @return array<string, mixed> */
function makeQuotationContext(bool $approved = false, int $total = 1000000): array
{
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $customer = customer::query()->create(['nama_customer' => 'Pelanggan Penawaran', 'nomor_whatsapp' => '6281234567890']);
    $category = kategori_produk::query()->create(['nama_kategori' => 'Kaos']);
    $product = katalog::query()->create(['kategori_id' => $category->getKey(), 'nama_katalog' => 'Kaos Final', 'harga' => 50000, 'minimum_order' => 24]);
    $material = katalog_bahan::query()->create(['nama_bahan' => 'Cotton Final', 'kualitas_bahan' => 'Premium', 'status_ketersediaan' => 'tersedia']);
    $request = RequestPesanan::factory()->forCustomerAndKatalog($customer->getKey(), $product->getKey())->create(['jumlah_pesanan' => 24]);
    $data = [
        'katalog_id' => $product->getKey(), 'bahan_id' => $material->getKey(),
        'jumlah_pesanan' => 24, 'ukuran' => ['M' => 12, 'L' => 12], 'deskripsi_kebutuhan' => 'Logo depan dan belakang.',
        'total_harga' => $total, 'deadline_produksi' => today()->addDays(14)->toDateString(),
        'requires_custom_process' => true, 'revision_reason' => 'Penawaran awal',
    ];
    $income = KategoriKeuangan::query()->create(['nama' => 'Pembayaran', 'jenis' => 'pemasukan', 'aktif' => true]);
    $quote = app(OrderQuotationService::class)->issue($request, $data, $admin);
    if ($approved) {
        app(OrderQuotationService::class)->recordDelivery($request, $quote->getKey(), $customer->nomor_whatsapp, null, $admin);
        $quote->refresh();
    }
    $order = $approved ? app(OrderQuotationService::class)->approve($request, $quote->getKey(), 'WhatsApp pelanggan setuju versi 1', $admin) : null;

    return compact('admin', 'request', 'product', 'material', 'data', 'income', 'quote', 'order');
}

/** @return array<string, mixed> */
function quotationPayment(array $context, int $amount): array
{
    return [
        'payment_key' => (string) Str::uuid(), 'nominal' => $amount,
        'kategori_keuangan_id' => $context['income']->getKey(), 'tanggal_transaksi' => today()->toDateString(),
        'metode_pembayaran' => 'transfer', 'referensi' => 'BANK-'.Str::uuid(),
    ];
}

it('stores a versioned quotation without overwriting the public request', function () {
    $this->freezeTime();
    $context = makeQuotationContext();
    expect($context['quote']->version)->toBe(1);
    expect($context['quote']->expires_at)->toBeNull();
    expect($context['request']->fresh()->status)->toBe('siap_dikirim');
    expect($context['request']->order()->exists())->toBeFalse();
    expect($context['request']->fresh()->jumlah_pesanan)->toBe(24);
});

it('does not approve or start validity until the first delivery is recorded', function () {
    $this->freezeTime();
    $context = makeQuotationContext();
    $service = app(OrderQuotationService::class);

    expect(fn () => $service->approve($context['request'], $context['quote']->getKey(), 'Setuju', $context['admin']))
        ->toThrow(ValidationException::class);
    expect($context['request']->order()->exists())->toBeFalse();
    $this->travel(2)->days();
    $service->recordDelivery($context['request'], $context['quote']->getKey(), '081234567890', null, $context['admin']);

    expect($context['request']->fresh()->status)->toBe('menunggu_persetujuan');
    expect($context['quote']->fresh()->expires_at->toDateTimeString())->toBe(now()->addDays(7)->toDateTimeString());
    $this->assertDatabaseHas('order_quote_deliveries', [
        'order_quote_id' => $context['quote']->getKey(),
        'phone_number' => '6281234567890',
        'note' => null,
    ]);
});

it('records resends separately without changing the first delivery deadline', function () {
    $this->freezeTime();
    $context = makeQuotationContext();
    $service = app(OrderQuotationService::class);
    $service->recordDelivery($context['request'], $context['quote']->getKey(), '6281234567890', null, $context['admin']);
    $expiresAt = $context['quote']->fresh()->expires_at->toDateTimeString();
    $this->travel(1)->day();

    $service->recordDelivery($context['request'], $context['quote']->getKey(), '628999888777', 'Kirim ulang ke nomor baru', $context['admin']);

    expect($context['quote']->fresh()->expires_at->toDateTimeString())->toBe($expiresAt);
    expect($context['quote']->deliveries()->pluck('phone_number')->all())->toBe(['6281234567890', '628999888777']);
    expect($context['quote']->deliveries()->reorder()->latest('id')->first()->note)->toBe('Kirim ulang ke nomor baru');
    expect(OrderWorkflowAudit::query()->where('action', 'quote_delivery_recorded')->count())->toBe(2);
});

it('rejects delivery for an old version and does not revive an expired quote', function () {
    $this->freezeTime();
    $context = makeQuotationContext();
    $service = app(OrderQuotationService::class);
    $next = $service->issue($context['request'], $context['data'], $context['admin']);

    expect(fn () => $service->recordDelivery($context['request'], $context['quote']->getKey(), '6281234567890', null, $context['admin']))
        ->toThrow(ValidationException::class);
    $service->recordDelivery($context['request'], $next->getKey(), '6281234567890', null, $context['admin']);
    $this->travel(8)->days();
    expect(fn () => $service->recordDelivery($context['request'], $next->getKey(), '6281234567890', null, $context['admin']))
        ->toThrow(ValidationException::class);
    expect(OrderQuoteDelivery::query()->count())->toBe(1);
});

it('keeps legacy quotations unverified and preserves their original deadline', function () {
    $this->freezeTime();
    $context = makeQuotationContext();
    $context['quote']->update(['status' => 'pending', 'expires_at' => now()->addDays(3)]);
    $context['request']->fresh()->update(['status' => 'menunggu_persetujuan']);
    $service = app(OrderQuotationService::class);

    expect(fn () => $service->approve($context['request'], $context['quote']->getKey(), 'Setuju', $context['admin']))
        ->toThrow(ValidationException::class);
    $this->actingAs($context['admin']);
    Livewire::test(ListRequestPesanans::class)
        ->mountAction(TestAction::make('quoteHistory')->table($context['request']->fresh()))
        ->assertMountedActionModalSee('Riwayat pengiriman belum tersedia');
    $service->recordDelivery($context['request'], $context['quote']->getKey(), '6281234567890', null, $context['admin']);

    expect($context['quote']->fresh()->expires_at->toDateTimeString())->toBe(now()->addDays(3)->toDateTimeString());
    expect($context['quote']->deliveries()->count())->toBe(1);
});

it('requires a valid WhatsApp destination before recording delivery', function () {
    $context = makeQuotationContext();

    expect(fn () => app(OrderQuotationService::class)->recordDelivery($context['request'], $context['quote']->getKey(), '123', null, $context['admin']))
        ->toThrow(ValidationException::class);
    expect($context['request']->fresh()->status)->toBe('siap_dikirim');
    expect(OrderQuoteDelivery::query()->count())->toBe(0);
});

it('rolls back delivery and status together if the audit cannot be saved', function () {
    $this->freezeTime();
    $context = makeQuotationContext();
    OrderWorkflowAudit::creating(function (): void {
        throw new RuntimeException('Audit unavailable');
    });

    try {
        expect(fn () => app(OrderQuotationService::class)->recordDelivery(
            $context['request'], $context['quote']->getKey(), '6281234567890', null, $context['admin'],
        ))->toThrow(RuntimeException::class);
    } finally {
        OrderWorkflowAudit::flushEventListeners();
    }

    expect($context['quote']->fresh()->status)->toBe('ready');
    expect($context['quote']->fresh()->expires_at)->toBeNull();
    expect($context['request']->fresh()->status)->toBe('siap_dikirim');
    expect(OrderQuoteDelivery::query()->count())->toBe(0);
});

it('shows a ready-to-send queue and records delivery through the admin action', function () {
    $this->freezeTime();
    $context = makeQuotationContext();
    $this->actingAs($context['admin']);

    Livewire::test(ListRequestPesanans::class)
        ->filterTable('penawaran_siap_dikirim')
        ->assertCanSeeTableRecords([$context['request']])
        ->assertSee('Aksi')
        ->assertSee('Buka WhatsApp')
        ->assertSee('Catat Sudah Dikirim')
        ->assertSee('Opsi')
        ->assertDontSee('Lainnya')
        ->assertSee('Belum dicatat dikirim')
        ->assertTableActionHidden('approveQuote', $context['request']->fresh())
        ->assertTableActionVisible('sendQuote', $context['request']->fresh())
        ->assertTableActionVisible('recordQuoteDelivery', $context['request']->fresh());
    Livewire::test(ListRequestPesanans::class)
        ->callAction(TestAction::make('recordQuoteDelivery')->table($context['request']), [
            'quote_id' => $context['quote']->getKey(), 'phone_number' => '6281234567890',
        ])->assertHasNoActionErrors();

    Livewire::test(ListRequestPesanans::class)
        ->filterTable('penawaran_siap_dikirim')
        ->assertCanNotSeeTableRecords([$context['request']]);
    Livewire::test(ListRequestPesanans::class)
        ->mountAction(TestAction::make('quoteHistory')->table($context['request']->fresh()))
        ->assertMountedActionModalSee('Pengiriman dicatat')
        ->assertMountedActionModalSee('6281234567890');
});

it('keeps only the relevant primary actions visible as a quotation progresses', function () {
    $context = makeQuotationContext();
    $this->actingAs($context['admin']);
    $request = $context['request']->fresh();

    Livewire::test(ListRequestPesanans::class)
        ->assertTableActionVisible('sendQuote', $request)
        ->assertTableActionVisible('recordQuoteDelivery', $request)
        ->assertTableActionHidden('approveQuote', $request)
        ->assertTableActionVisible('reviseQuote', $request);

    $service = app(OrderQuotationService::class);
    $service->recordDelivery($request, $context['quote']->getKey(), '6281234567890', null, $context['admin']);
    $request = $request->fresh();

    Livewire::test(ListRequestPesanans::class)
        ->assertTableActionVisible('approveQuote', $request)
        ->assertTableActionHidden('sendQuote', $request)
        ->assertTableActionHidden('recordQuoteDelivery', $request)
        ->assertTableActionVisible('openWhatsappAgain', $request)
        ->assertTableActionVisible('recordQuoteResend', $request);

    $service->approve($request, $context['quote']->getKey(), 'Pelanggan setuju', $context['admin']);
    $request = $request->fresh();

    Livewire::test(ListRequestPesanans::class)
        ->assertTableActionVisible('openDraft', $request)
        ->assertTableActionHidden('approveQuote', $request)
        ->assertTableActionHidden('openWhatsappAgain', $request);
});

it('requires a new version and approval when an approved unpaid quotation changes', function () {
    $context = makeQuotationContext(true);
    $data = $context['data'];
    $data['total_harga'] = 1200000;
    $data['revision_reason'] = 'Pelanggan menambah spesifikasi.';
    $next = app(OrderQuotationService::class)->issue($context['request'], $data, $context['admin']);

    expect($next->version)->toBe(2);
    expect($context['quote']->fresh()->status)->toBe('superseded');
    expect($context['quote']->fresh()->total_harga)->toBe(1000000);
    expect($context['request']->fresh()->status)->toBe('siap_dikirim');
    expect(fn () => app(FinanceTransactionService::class)->recordOrderPayment($context['order'], quotationPayment($context, 300000), $context['admin']))->toThrow(ValidationException::class);
    app(OrderQuotationService::class)->recordDelivery($context['request'], $next->getKey(), '6281234567890', null, $context['admin']);
    $order = app(OrderQuotationService::class)->approve($context['request'], $next->getKey(), 'WhatsApp setuju versi 2', $context['admin']);
    expect($order->getKey())->toBe($context['order']->getKey());
    expect($order->total_harga)->toBe(1200000);
    expect(Order::query()->count())->toBe(1);
});

it('rejects invalid final quotations without creating another version', function (string $field, mixed $value) {
    $context = makeQuotationContext();
    $data = $context['data'];
    $data[$field] = $value;

    expect(fn () => app(OrderQuotationService::class)->issue($context['request'], $data, $context['admin']))->toThrow(ValidationException::class);
    expect($context['request']->quotes()->count())->toBe(1);
})->with([
    'fractional quantity' => ['jumlah_pesanan', 24.5],
    'size mismatch' => ['ukuran', ['M' => 1]],
    'zero price' => ['total_harga', 0],
    'fractional price' => ['total_harga', 100.5],
    'no specification' => ['deskripsi_kebutuhan', ''],
    'no reason' => ['revision_reason', ''],
    'below minimum' => ['jumlah_pesanan', 1],
]);

it('rejects expired and stale quotation approvals', function () {
    $this->freezeTime();
    $context = makeQuotationContext();
    app(OrderQuotationService::class)->recordDelivery($context['request'], $context['quote']->getKey(), '6281234567890', null, $context['admin']);
    $this->travel(8)->days();
    expect(fn () => app(OrderQuotationService::class)->approve($context['request'], $context['quote']->getKey(), 'setuju', $context['admin']))->toThrow(ValidationException::class);
    expect(Order::query()->count())->toBe(0);
    $next = app(OrderQuotationService::class)->issue($context['request'], $context['data'] + [], $context['admin']);
    expect(fn () => app(OrderQuotationService::class)->approve($context['request'], $context['quote']->getKey(), 'setuju versi lama', $context['admin']))->toThrow(ValidationException::class);
    expect($next->version)->toBe(2);
});

it('creates a draft only after approval and blocks manual conversion and confirmation', function () {
    $context = makeQuotationContext(true);
    expect($context['order']->status)->toBe('draft');
    expect($context['request']->fresh()->status)->toBe('menunggu_dp');
    expect(fn () => $context['request']->fresh()->update(['status' => 'dikonversi']))->toThrow(ValidationException::class);
    expect(fn () => app(OrderProgressService::class)->confirm($context['order'], $context['admin']))->toThrow(ValidationException::class);
    $this->get($context['order']->trackingUrl())->assertNotFound();
});

it('converts exactly once at the rounded thirty percent threshold with split deposits', function () {
    $context = makeQuotationContext(true, 1000001);
    $finance = app(FinanceTransactionService::class);
    $finance->recordOrderPayment($context['order'], quotationPayment($context, 300000), $context['admin']);
    expect($context['order']->fresh()->minimumDeposit())->toBe(300001);
    expect($context['order']->fresh()->status)->toBe('draft');
    expect($context['request']->fresh()->status)->toBe('menunggu_dp');
    $finance->recordOrderPayment($context['order'], quotationPayment($context, 1), $context['admin']);

    expect($context['order']->fresh()->status)->toBe('menunggu_pembayaran');
    expect($context['request']->fresh()->status)->toBe('dikonversi');
    expect(OrderWorkflowAudit::query()->where('action', 'order_converted')->count())->toBe(1);
    expect(DB::table('order_progress_events')->where('stage', 'confirmed')->count())->toBe(1);
    $this->get($context['order']->fresh()->trackingUrl())->assertOk()->assertSee('DP diterima');
});

it('deduplicates a payment retry without incrementing the paid amount', function () {
    $context = makeQuotationContext(true);
    $data = quotationPayment($context, 300000);
    $first = app(FinanceTransactionService::class)->recordOrderPayment($context['order'], $data, $context['admin']);
    $second = app(FinanceTransactionService::class)->recordOrderPayment($context['order'], $data, $context['admin']);
    expect($first->getKey())->toBe($second->getKey());
    expect($context['order']->fresh()->paidAmount())->toBe(300000);
    expect(TransaksiKeuangan::query()->count())->toBe(1);
    $data['nominal'] = 400000;
    expect(fn () => app(FinanceTransactionService::class)->recordOrderPayment($context['order'], $data, $context['admin']))->toThrow(ValidationException::class);
});

it('blocks duplicate bank references and overpayments', function () {
    $context = makeQuotationContext(true);
    $data = quotationPayment($context, 300000);
    app(FinanceTransactionService::class)->recordOrderPayment($context['order'], $data, $context['admin']);
    $data['payment_key'] = (string) Str::uuid();
    expect(fn () => app(FinanceTransactionService::class)->recordOrderPayment($context['order'], $data, $context['admin']))->toThrow(ValidationException::class);
    expect(fn () => app(FinanceTransactionService::class)->recordOrderPayment($context['order'], quotationPayment($context, 700001), $context['admin']))->toThrow(ValidationException::class);
    expect(TransaksiKeuangan::query()->count())->toBe(1);
});

it('locks the agreement permanently after the first payment including a later void', function () {
    $context = makeQuotationContext(true);
    $payment = app(FinanceTransactionService::class)->recordOrderPayment($context['order'], quotationPayment($context, 1), $context['admin']);
    app(FinanceTransactionService::class)->void($payment, 'Transfer dibatalkan bank', $context['admin']);

    expect(fn () => app(OrderQuotationService::class)->issue($context['request'], $context['data'], $context['admin']))->toThrow(ValidationException::class);
    expect(fn () => $context['order']->fresh()->update(['jumlah_pesanan' => 99]))->toThrow(ValidationException::class);
    expect(fn () => $context['quote']->fresh()->update(['total_harga' => 9]))->toThrow(ValidationException::class);
});

it('holds production after deposit correction without deleting the confirmed order', function () {
    $context = makeQuotationContext(true);
    $finance = app(FinanceTransactionService::class);
    $payment = $finance->recordOrderPayment($context['order'], quotationPayment($context, 300000), $context['admin']);
    app(OrderProgressService::class)->startProduction($context['order']->fresh(), $context['admin'], true);
    $finance->void($payment, 'Bukti transfer salah', $context['admin']);

    expect($context['order']->fresh()->status)->toBe('produksi');
    expect(app(OrderProgressService::class)->availableStages($context['order']->fresh()))->toBeEmpty();
    expect($context['request']->fresh()->status)->toBe('dikonversi');
    $this->assertModelExists($context['order']);
    $this->get($context['order']->fresh()->trackingUrl())->assertOk()->assertSee('Menunggu DP');
});

it('requires production readiness even after the automatic conversion', function () {
    $context = makeQuotationContext(true);
    app(FinanceTransactionService::class)->recordOrderPayment($context['order'], quotationPayment($context, 300000), $context['admin']);
    expect(fn () => app(OrderProgressService::class)->startProduction($context['order']->fresh(), $context['admin']))->toThrow(ValidationException::class);
    expect($context['order']->fresh()->status)->toBe('menunggu_pembayaran');
});

it('requires a documented refund decision for cancellation after payment', function () {
    $context = makeQuotationContext(true);
    app(FinanceTransactionService::class)->recordOrderPayment($context['order'], quotationPayment($context, 300000), $context['admin']);
    $service = app(OrderQuotationService::class);
    expect(fn () => $service->cancel($context['request'], 'Pelanggan membatalkan', 'not_applicable', 0, 'Belum diputuskan', $context['admin']))->toThrow(ValidationException::class);
    $service->cancel($context['request'], 'Pelanggan membatalkan', 'pending', 0, 'Menunggu kesepakatan refund', $context['admin']);
    expect($context['order']->fresh()->status)->toBe('dibatalkan');
    expect($context['order']->fresh()->refund_decision)->toBe('pending');
    expect($context['order']->fresh()->paidAmount())->toBe(300000);
    expect(TransaksiKeuangan::query()->where('jenis', 'pengeluaran')->count())->toBe(0);
});

it('restricts approvals payment verification and cancellation to finance administrators', function () {
    $context = makeQuotationContext();
    $staff = User::factory()->create();
    expect(fn () => app(OrderQuotationService::class)->approve($context['request'], $context['quote']->getKey(), 'Setuju', $staff))->toThrow(AuthorizationException::class);
    app(OrderQuotationService::class)->recordDelivery($context['request'], $context['quote']->getKey(), '6281234567890', null, $context['admin']);
    $order = app(OrderQuotationService::class)->approve($context['request'], $context['quote']->getKey(), 'Setuju', $context['admin']);
    expect(fn () => app(FinanceTransactionService::class)->recordOrderPayment($order, quotationPayment($context, 300000), $staff))->toThrow(AuthorizationException::class);
    expect(fn () => app(OrderQuotationService::class)->cancel($context['request'], 'Batal', 'not_applicable', 0, 'Tanpa pembayaran', $staff))->toThrow(AuthorizationException::class);
    expect(TransaksiKeuangan::query()->count())->toBe(0);
});

it('keeps historical product and material names when the catalog changes', function () {
    $context = makeQuotationContext(true);
    app(FinanceTransactionService::class)->recordOrderPayment($context['order'], quotationPayment($context, 300000), $context['admin']);
    $context['product']->update(['nama_katalog' => 'Produk berubah']);
    $context['material']->update(['nama_bahan' => 'Bahan berubah']);
    expect($context['quote']->fresh()->snapshot['material_name'])->toBe('Cotton Final');
    $this->get($context['order']->fresh()->trackingUrl())->assertOk()->assertSee('Kaos Final')->assertDontSee('Produk berubah');
});

it('exposes quotation approval history and verified payment through dashboard actions', function () {
    $context = makeQuotationContext();
    $this->actingAs($context['admin']);
    Livewire::test(ListRequestPesanans::class)
        ->callAction(TestAction::make('recordQuoteDelivery')->table($context['request']), [
            'quote_id' => $context['quote']->getKey(), 'phone_number' => '6281234567890',
        ])->assertHasNoActionErrors();
    Livewire::test(ListRequestPesanans::class)
        ->callAction(TestAction::make('approveQuote')->table($context['request']), [
            'quote_id' => $context['quote']->getKey(), 'approval_reference' => 'WhatsApp setuju versi 1',
        ])->assertHasNoActionErrors();
    $order = $context['request']->order()->firstOrFail();
    Livewire::test(ListRequestPesanans::class)
        ->mountAction(TestAction::make('quoteHistory')->table($context['request']->fresh()))
        ->assertMountedActionModalSee('WhatsApp setuju versi 1');
    Livewire::test(EditOrder::class, ['record' => $order->getKey()])
        ->callAction('recordPayment', quotationPayment($context, 300000))
        ->assertHasNoActionErrors();
    expect($context['request']->fresh()->status)->toBe('dikonversi');
    expect($order->fresh()->paidAmount())->toBe(300000);
});

it('creates a quotation through the admin modal and preserves the original specification', function () {
    $context = makeQuotationContext();
    $this->actingAs($context['admin']);
    $original = $context['request']->fresh()->deskripsi_kebutuhan;
    $data = $context['data'];
    $data['jumlah_pesanan'] = 30;
    $data['ukuran'] = ['M' => 15, 'L' => 15];
    $data['revision_reason'] = 'Revisi jumlah setelah konsultasi';
    Livewire::test(ListRequestPesanans::class)
        ->callAction(TestAction::make('reviseQuote')->table($context['request']), $data)
        ->assertHasNoActionErrors();
    expect($context['request']->fresh()->activeQuote->version)->toBe(2);
    expect($context['request']->fresh()->jumlah_pesanan)->toBe(24);
    expect($context['request']->fresh()->deskripsi_kebutuhan)->toBe($original);
});

it('rejects unavailable materials and closed requests when issuing quotations', function () {
    $context = makeQuotationContext();
    $context['material']->update(['status_ketersediaan' => 'tidak_tersedia']);
    expect(fn () => app(OrderQuotationService::class)->issue($context['request'], $context['data'], $context['admin']))->toThrow(ValidationException::class);
    app(OrderQuotationService::class)->cancel($context['request'], 'Batal sebelum pembayaran', 'not_applicable', 0, 'Tidak ada pembayaran', $context['admin']);
    expect(fn () => app(OrderQuotationService::class)->issue($context['request']->fresh(), $context['data'], $context['admin']))->toThrow(ValidationException::class);
    expect($context['request']->fresh()->status)->toBe('dibatalkan');
});

it('requires the approval reference and rejects repeated approvals without creating a second order', function () {
    $context = makeQuotationContext();
    $service = app(OrderQuotationService::class);
    expect(fn () => $service->approve($context['request'], $context['quote']->getKey(), '', $context['admin']))->toThrow(ValidationException::class);
    $service->recordDelivery($context['request'], $context['quote']->getKey(), '6281234567890', null, $context['admin']);
    $service->approve($context['request'], $context['quote']->getKey(), 'WhatsApp setuju', $context['admin']);
    expect(fn () => $service->approve($context['request'], $context['quote']->getKey(), 'WhatsApp setuju', $context['admin']))->toThrow(ValidationException::class);
    expect(Order::query()->count())->toBe(1);
});

it('does not count unverified entries towards the deposit threshold', function () {
    $context = makeQuotationContext(true);
    TransaksiKeuangan::query()->create([
        'jenis' => 'pemasukan', 'kategori_keuangan_id' => $context['income']->getKey(),
        'nominal' => 300000, 'tanggal_transaksi' => today(), 'order_id' => $context['order']->getKey(),
        'created_by' => $context['admin']->getKey(),
    ]);
    app(OrderQuotationService::class)->convertWhenPaid($context['order'], $context['admin']);
    expect($context['order']->fresh()->status)->toBe('draft');
    expect($context['order']->fresh()->paidAmount())->toBe(0);
    expect(app(OrderProgressService::class)->hasDeposit($context['order']->fresh()))->toBeFalse();
});

it('rejects malformed unverified and future payment inputs without persisting a transaction', function (string $field, mixed $value) {
    $context = makeQuotationContext(true);
    $data = quotationPayment($context, 300000);
    $data[$field] = $value === 'future' ? today()->addDay()->toDateString() : $value;
    expect(fn () => app(FinanceTransactionService::class)->recordOrderPayment($context['order'], $data, $context['admin']))->toThrow(ValidationException::class);
    expect(TransaksiKeuangan::query()->count())->toBe(0);
    expect($context['request']->fresh()->status)->toBe('menunggu_dp');
})->with([
    'missing retry token' => ['payment_key', null],
    'empty bank reference' => ['referensi', ''],
    'future date' => ['tanggal_transaksi', 'future'],
    'fractional amount' => ['nominal', 100.5],
    'invalid method' => ['metode_pembayaran', 'unknown'],
]);

it('audits payment corrections and conversion using the explicit actor even without an auth session', function () {
    $context = makeQuotationContext(true);
    $finance = app(FinanceTransactionService::class);
    $data = quotationPayment($context, 100000);
    $payment = $finance->recordOrderPayment($context['order'], $data, $context['admin']);
    $data['jenis'] = 'pemasukan';
    $data['nominal'] = 300000;
    expect(fn () => $finance->update($payment, $data, $context['admin']))->toThrow(ValidationException::class);
    $data['correction_reason'] = 'Nominal bank dikoreksi sesuai mutasi';
    $finance->update($payment, $data, $context['admin']);
    expect($context['order']->fresh()->status)->toBe('menunggu_pembayaran');
    expect(OrderWorkflowAudit::query()->where('action', 'payment_corrected')->value('actor_id'))->toBe($context['admin']->getKey());
    expect($payment->audits()->where('aksi', 'diubah')->value('actor_id'))->toBe($context['admin']->getKey());
});

it('validates restoration against the remaining balance and never resurrects a voided retry', function () {
    $context = makeQuotationContext(true);
    $finance = app(FinanceTransactionService::class);
    $data = quotationPayment($context, 300000);
    $payment = $finance->recordOrderPayment($context['order'], $data, $context['admin']);
    $finance->void($payment, 'Koreksi pembayaran', $context['admin']);
    expect(fn () => $finance->recordOrderPayment($context['order'], $data, $context['admin']))->toThrow(ValidationException::class);
    $finance->recordOrderPayment($context['order']->fresh(), quotationPayment($context, 1000000), $context['admin']);
    expect(fn () => $finance->restore($payment, 'Pemulihan salah', $context['admin']))->toThrow(ValidationException::class);
    expect($payment->fresh()->trashed())->toBeTrue();
    expect($context['order']->fresh()->paidAmount())->toBe(1000000);
});

it('restores a corrected deposit safely without making another order or conversion event', function () {
    $context = makeQuotationContext(true);
    $finance = app(FinanceTransactionService::class);
    $payment = $finance->recordOrderPayment($context['order'], quotationPayment($context, 300000), $context['admin']);
    $finance->void($payment, 'Periksa mutasi ulang', $context['admin']);
    $finance->restore($payment, 'Mutasi sudah cocok', $context['admin']);
    expect($context['order']->fresh()->paidAmount())->toBe(300000);
    expect(OrderWorkflowAudit::query()->where('action', 'order_converted')->count())->toBe(1);
    expect(Order::query()->count())->toBe(1);
});

it('records a refund decision separately from actual disbursement', function () {
    $context = makeQuotationContext(true);
    app(FinanceTransactionService::class)->recordOrderPayment($context['order'], quotationPayment($context, 300000), $context['admin']);
    $service = app(OrderQuotationService::class);
    $service->cancel($context['request'], 'Batal pelanggan', 'pending', 0, 'Diskusikan refund', $context['admin']);
    expect(fn () => $service->decideRefund($context['order'], 'refund', 300001, 'Nominal terlalu besar', $context['admin']))->toThrow(ValidationException::class);
    $service->decideRefund($context['order'], 'refund', 250000, 'WhatsApp setuju refund sebagian', $context['admin']);
    expect($context['order']->fresh()->refund_amount)->toBe(250000);
    expect($context['order']->fresh()->refund_decision)->toBe('refund');
    expect(OrderWorkflowAudit::query()->where('action', 'refund_decided')->count())->toBe(1);
    expect(TransaksiKeuangan::query()->where('jenis', 'pengeluaran')->count())->toBe(0);
});

it('rolls back payment and conversion together when workflow auditing fails', function () {
    $context = makeQuotationContext(true);
    OrderWorkflowAudit::creating(function (): void {
        throw new RuntimeException('Audit unavailable');
    });
    try {
        expect(fn () => app(FinanceTransactionService::class)->recordOrderPayment(
            $context['order'], quotationPayment($context, 300000), $context['admin'],
        ))->toThrow(RuntimeException::class);
    } finally {
        OrderWorkflowAudit::flushEventListeners();
    }
    expect(TransaksiKeuangan::query()->count())->toBe(0);
    expect($context['order']->fresh()->status)->toBe('draft');
    expect($context['request']->fresh()->status)->toBe('menunggu_dp');
    expect(DB::table('order_progress_events')->count())->toBe(0);
});

it('grants super administrators all dashboard permissions without bypassing deposit rules', function () {
    $context = makeQuotationContext(true);
    expect($context['admin']->isSuperAdmin())->toBeTrue();
    expect(Gate::forUser($context['admin'])->allows('create', Order::class))->toBeTrue();
    expect(Gate::forUser($context['admin'])->allows('approve-order-quote'))->toBeTrue();
    expect(Gate::forUser($context['admin'])->allows('verify-order-payment'))->toBeTrue();
    expect(fn () => app(OrderProgressService::class)->confirm($context['order'], $context['admin']))->toThrow(ValidationException::class);
    expect($context['order']->fresh()->status)->toBe('draft');
});

it('hides restricted quotation actions from ordinary staff', function () {
    $context = makeQuotationContext();
    $this->actingAs(User::factory()->create());
    Livewire::test(ListRequestPesanans::class)
        ->assertTableActionHidden('approveQuote', $context['request']->fresh())
        ->assertTableActionHidden('cancelQuotation', $context['request']->fresh())
        ->assertTableActionHidden('edit', $context['request']->fresh())
        ->assertTableActionVisible('viewRequest', $context['request']->fresh())
        ->assertTableActionVisible('reviseQuote', $context['request']->fresh());
});

it('verifies a draft deposit from the transaction book and converts the request', function () {
    $context = makeQuotationContext(true);
    $this->actingAs($context['admin']);
    $data = ['jenis' => 'pemasukan'] + quotationPayment($context, 300000);
    $data['order_id'] = $context['order']->getKey();
    Livewire::test(ListTransaksiKeuangans::class)
        ->callAction('create', $data)
        ->assertHasNoActionErrors();
    expect($context['request']->fresh()->status)->toBe('dikonversi');
    expect($context['order']->fresh()->paidAmount())->toBe(300000);
    expect(TransaksiKeuangan::query()->sole()->verified_by)->toBe($context['admin']->getKey());
});

it('verifies a preexisting manual income when linking it to a quotation draft', function () {
    $context = makeQuotationContext(true);
    $finance = app(FinanceTransactionService::class);
    $data = quotationPayment($context, 300000);
    $data['jenis'] = 'pemasukan';
    $payment = $finance->create($data, $context['admin']);
    expect($payment->verified_at)->toBeNull();
    $data['order_id'] = $context['order']->getKey();
    $data['correction_reason'] = 'Pemasukan ternyata DP order ini';
    $finance->update($payment, $data, $context['admin']);
    expect($payment->fresh()->verified_by)->toBe($context['admin']->getKey());
    expect($context['request']->fresh()->status)->toBe('dikonversi');
    expect($context['order']->fresh()->paidAmount())->toBe(300000);
});

it('rejects stale transaction records after income is linked to a protected quotation', function () {
    $context = makeQuotationContext(true);
    $finance = app(FinanceTransactionService::class);
    $data = ['jenis' => 'pemasukan'] + quotationPayment($context, 300000);
    $payment = $finance->create($data, $context['admin']);
    $stale = $payment->fresh();
    $data['order_id'] = $context['order']->getKey();
    $data['correction_reason'] = 'Tautkan DP ke order';
    $finance->update($payment, $data, $context['admin']);
    $staff = User::factory()->create();
    expect(fn () => $finance->void($stale, 'Hapus dari halaman lama', $staff))->toThrow(ValidationException::class);
    expect(fn () => $finance->update($stale, [
        'jenis' => 'pemasukan', 'nominal' => 1, 'kategori_keuangan_id' => $context['income']->getKey(),
    ], $staff))->toThrow(ValidationException::class);
    expect($context['order']->fresh()->paidAmount())->toBe(300000);
    expect($payment->fresh()->trashed())->toBeFalse();
});
