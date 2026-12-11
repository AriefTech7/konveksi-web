<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\FinanceDashboard;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\TransaksiKeuangans\Pages\CreateTransaksiKeuangan;
use App\Filament\Resources\TransaksiKeuangans\Pages\EditTransaksiKeuangan;
use App\Filament\Resources\TransaksiKeuangans\Pages\ListTransaksiKeuangans;
use App\Filament\Resources\TransaksiKeuangans\RelationManagers\AuditsRelationManager;
use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Filament\Widgets\FinanceActivityOverview;
use App\Filament\Widgets\FinanceCashflowChart;
use App\Filament\Widgets\FinanceOverview;
use App\Filament\Widgets\OrderOverview;
use App\Models\customer;
use App\Models\katalog;
use App\Models\kategori_produk;
use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\RequestPesanan;
use App\Models\TransaksiKeuangan;
use App\Models\TransaksiKeuanganAudit;
use App\Models\User;
use App\Services\FinanceTransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

/**
 * @return array{admin: User, order: Order, incomeCategory: KategoriKeuangan, expenseCategory: KategoriKeuangan}
 */
function makeFinanceContext(string $orderStatus = 'menunggu_pembayaran', int $orderTotal = 100000): array
{
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $customer = customer::query()->create([
        'nama_customer' => 'Finance Customer',
        'nomor_whatsapp' => '6281234567890',
    ]);
    $productCategory = kategori_produk::query()->create(['nama_kategori' => 'Finance Category']);
    $product = katalog::query()->create([
        'kategori_id' => $productCategory->getKey(),
        'nama_katalog' => 'Finance Product',
        'harga' => 50000,
    ]);
    $request = RequestPesanan::factory()
        ->forCustomerAndKatalog($customer->getKey(), $product->getKey())
        ->create();
    $order = Order::query()->create([
        'request_id' => $request->getKey(),
        'nomor_order' => 'ORD-FIN-'.fake()->unique()->numerify('######'),
        'status' => $orderStatus,
        'total_harga' => $orderTotal,
        'katalog_id' => $product->getKey(),
        'jumlah_pesanan' => 10,
        'created_by' => $admin->getKey(),
    ]);
    $incomeCategory = KategoriKeuangan::query()->create([
        'nama' => 'Pembayaran Order',
        'jenis' => 'pemasukan',
        'aktif' => true,
    ]);
    $expenseCategory = KategoriKeuangan::query()->create([
        'nama' => 'Operasional',
        'jenis' => 'pengeluaran',
        'aktif' => true,
    ]);

    return compact('admin', 'order', 'incomeCategory', 'expenseCategory');
}

it('records order payments once, calculates the remaining balance and rejects overpayment', function () {
    ['admin' => $admin, 'order' => $order, 'incomeCategory' => $category] = makeFinanceContext();
    $service = app(FinanceTransactionService::class);
    $attributes = [
        'kategori_keuangan_id' => $category->getKey(),
        'tanggal_transaksi' => '2026-12-04',
        'metode_pembayaran' => 'transfer',
        'referensi' => 'TRX-001',
        'deskripsi' => 'Pembayaran DP',
    ];

    $firstPayment = $service->recordOrderPayment($order, $attributes + ['nominal' => 40000], $admin);
    $service->recordOrderPayment($order, $attributes + ['nominal' => 60000, 'referensi' => 'TRX-002'], $admin);

    expect($firstPayment->jenis)->toBe('pemasukan')
        ->and($firstPayment->order_id)->toBe($order->getKey())
        ->and($order->transactions()->where('jenis', 'pemasukan')->sum('nominal'))->toBe(100000)
        ->and(TransaksiKeuangan::query()->count())->toBe(2);

    expect(fn () => $service->recordOrderPayment($order, $attributes + ['nominal' => 1], $admin))
        ->toThrow(ValidationException::class);

    expect(TransaksiKeuangan::query()->count())->toBe(2);
});

it('rejects payments for drafts, canceled orders, and mismatched income categories', function (string $status) {
    ['admin' => $admin, 'order' => $order, 'incomeCategory' => $income, 'expenseCategory' => $expense] = makeFinanceContext($status);
    $service = app(FinanceTransactionService::class);
    $attributes = [
        'kategori_keuangan_id' => $income->getKey(),
        'nominal' => 1000,
        'tanggal_transaksi' => '2026-12-04',
        'metode_pembayaran' => 'tunai',
    ];

    expect(fn () => $service->recordOrderPayment($order, $attributes, $admin))
        ->toThrow(ValidationException::class);
    expect(TransaksiKeuangan::query()->count())->toBe(0);

    $order->update(['status' => 'menunggu_pembayaran']);
    $attributes['kategori_keuangan_id'] = $expense->getKey();

    expect(fn () => $service->recordOrderPayment($order, $attributes, $admin))
        ->toThrow(ValidationException::class);
    expect(TransaksiKeuangan::query()->count())->toBe(0);
})->with(['draft', 'dibatalkan']);

it('records manual non-order income and expenses and filters the finance ledger by date', function () {
    ['admin' => $admin, 'incomeCategory' => $income, 'expenseCategory' => $expense] = makeFinanceContext();
    $service = app(FinanceTransactionService::class);
    $incomeTransaction = $service->create([
        'jenis' => 'pemasukan',
        'kategori_keuangan_id' => $income->getKey(),
        'nominal' => 25000,
        'tanggal_transaksi' => '2026-12-04',
        'deskripsi' => 'Pemasukan non-order',
    ], $admin);
    $oldExpense = $service->create([
        'jenis' => 'pengeluaran',
        'kategori_keuangan_id' => $expense->getKey(),
        'nominal' => 5000,
        'tanggal_transaksi' => '2026-11-30',
        'deskripsi' => 'Pembelian perlengkapan',
    ], $admin);
    $this->actingAs($admin);

    Livewire::test(ListTransaksiKeuangans::class)
        ->filterTable('periode', ['dari' => '2026-12-01', 'sampai' => '2026-12-31'])
        ->assertCanSeeTableRecords([$incomeTransaction])
        ->assertCanNotSeeTableRecords([$oldExpense]);

    expect(TransaksiKeuangan::query()->where('jenis', 'pemasukan')->sum('nominal'))->toBe(25000)
        ->and(TransaksiKeuangan::query()->where('jenis', 'pengeluaran')->sum('nominal'))->toBe(5000)
        ->and($incomeTransaction->order_id)->toBeNull();
});

it('creates a non-order finance transaction from the Filament resource and records its creator', function () {
    ['admin' => $admin, 'expenseCategory' => $category] = makeFinanceContext();
    $this->actingAs($admin);

    Livewire::test(CreateTransaksiKeuangan::class)
        ->fillForm([
            'jenis' => 'pengeluaran',
            'kategori_keuangan_id' => $category->getKey(),
            'nominal' => 7500,
            'tanggal_transaksi' => today()->toDateString(),
            'metode_pembayaran' => null,
            'referensi' => 'NOTA-123',
            'deskripsi' => 'Biaya operasional',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $transaction = TransaksiKeuangan::query()->sole();
    expect($transaction->jenis)->toBe('pengeluaran')
        ->and($transaction->order_id)->toBeNull()
        ->and($transaction->created_by)->toBe($admin->getKey())
        ->and($transaction->audits()->where('aksi', 'dibuat')->exists())->toBeTrue();
});

it('records an optional order payment through the Buku Transaksi create modal', function () {
    ['admin' => $admin, 'order' => $order, 'incomeCategory' => $category] = makeFinanceContext();
    $this->actingAs($admin);

    Livewire::test(ListTransaksiKeuangans::class)
        ->callAction('create', [
            'jenis' => 'pemasukan',
            'kategori_keuangan_id' => $category->getKey(),
            'nominal' => 25000,
            'tanggal_transaksi' => today()->toDateString(),
            'order_id' => $order->getKey(),
            'metode_pembayaran' => 'transfer',
            'deskripsi' => 'DP order',
        ])
        ->assertHasNoActionErrors()
        ->assertSee($order->nomor_order)
        ->assertDontSee("#{$order->getKey()} · {$order->nomor_order}");

    $transaction = TransaksiKeuangan::query()->sole();
    expect($transaction->order_id)->toBe($order->getKey())
        ->and($transaction->deskripsi)->toBe('DP order')
        ->and($transaction->created_by)->toBe($admin->getKey())
        ->and($transaction->audits()->where('aksi', 'dibuat')->exists())->toBeTrue();
});

it('shows eligible order numbers when opening the Buku Transaksi order select', function () {
    ['admin' => $admin, 'order' => $order] = makeFinanceContext();
    $this->actingAs($admin);

    Livewire::test(ListTransaksiKeuangans::class)
        ->mountAction('create')
        ->set('mountedActions.0.data.jenis', 'pemasukan')
        ->assertMountedActionModalSee($order->nomor_order);
});

it('rejects an overpayment when creating an order transaction from Buku Transaksi', function () {
    ['admin' => $admin, 'order' => $order, 'incomeCategory' => $category] = makeFinanceContext();
    $this->actingAs($admin);

    Livewire::test(ListTransaksiKeuangans::class)
        ->callAction('create', [
            'jenis' => 'pemasukan',
            'kategori_keuangan_id' => $category->getKey(),
            'nominal' => 100001,
            'tanggal_transaksi' => today()->toDateString(),
            'order_id' => $order->getKey(),
        ])
        ->assertHasErrors(['nominal']);

    expect(TransaksiKeuangan::query()->count())->toBe(0);
});

it('keeps order linking optional and rejects linking an expense', function () {
    ['admin' => $admin, 'order' => $order, 'incomeCategory' => $income, 'expenseCategory' => $expense] = makeFinanceContext();
    $this->actingAs($admin);

    Livewire::test(ListTransaksiKeuangans::class)
        ->callAction('create', [
            'jenis' => 'pemasukan',
            'kategori_keuangan_id' => $income->getKey(),
            'nominal' => 5000,
            'tanggal_transaksi' => today()->toDateString(),
        ])
        ->assertHasNoActionErrors();

    expect(TransaksiKeuangan::query()->sole()->order_id)->toBeNull();

    expect(fn () => app(FinanceTransactionService::class)->create([
        'jenis' => 'pengeluaran',
        'kategori_keuangan_id' => $expense->getKey(),
        'nominal' => 5000,
        'tanggal_transaksi' => today()->toDateString(),
        'order_id' => $order->getKey(),
    ], $admin))->toThrow(ValidationException::class);

    expect(TransaksiKeuangan::query()->count())->toBe(1);
});

it('rejects an unconfirmed or unknown order when creating a transaction', function (string $status, int|string $orderId) {
    ['admin' => $admin, 'order' => $order, 'incomeCategory' => $category] = makeFinanceContext($status);

    expect(fn () => app(FinanceTransactionService::class)->create([
        'jenis' => 'pemasukan',
        'kategori_keuangan_id' => $category->getKey(),
        'nominal' => 10000,
        'tanggal_transaksi' => today()->toDateString(),
        'order_id' => $orderId === 'existing' ? $order->getKey() : $orderId,
    ], $admin))->toThrow(ValidationException::class);

    expect(TransaksiKeuangan::query()->count())->toBe(0);
})->with([
    'draft' => ['draft', 'existing'],
    'canceled' => ['dibatalkan', 'existing'],
    'unknown' => ['menunggu_pembayaran', 999999],
]);

it('audits transaction creation, edits, and soft deletion', function () {
    ['admin' => $admin, 'incomeCategory' => $category] = makeFinanceContext();
    $service = app(FinanceTransactionService::class);
    $transaction = $service->create([
        'jenis' => 'pemasukan',
        'kategori_keuangan_id' => $category->getKey(),
        'nominal' => 10000,
        'tanggal_transaksi' => '2026-12-04',
        'deskripsi' => 'Catatan awal',
    ], $admin);

    $service->update($transaction, [
        'jenis' => 'pemasukan',
        'kategori_keuangan_id' => $category->getKey(),
        'nominal' => 12000,
        'tanggal_transaksi' => '2026-12-04',
        'deskripsi' => 'Catatan diperbarui',
    ], $admin);
    $transaction->delete();

    expect(TransaksiKeuanganAudit::query()->where('transaksi_keuangan_id', $transaction->getKey())->pluck('aksi')->all())
        ->toBe(['dibuat', 'diubah', 'dihapus'])
        ->and(TransaksiKeuanganAudit::query()->where('transaksi_keuangan_id', $transaction->getKey())->where('aksi', 'diubah')->firstOrFail()->sebelum['nominal'])
        ->toBe(10000)
        ->and($transaction->trashed())->toBeTrue();
});

it('shows five recent audit entries and opens their full details on demand', function () {
    ['admin' => $admin, 'expenseCategory' => $category] = makeFinanceContext();
    $transaction = app(FinanceTransactionService::class)->create([
        'jenis' => 'pengeluaran',
        'kategori_keuangan_id' => $category->getKey(),
        'nominal' => 10000,
        'tanggal_transaksi' => '2026-12-04',
        'deskripsi' => 'Catatan awal',
    ], $admin);

    foreach (range(1, 5) as $amount) {
        $transaction->update(['nominal' => 10000 + $amount]);
    }

    $this->actingAs($admin);
    $audits = $transaction->audits()->latest('id')->get();

    Livewire::test(AuditsRelationManager::class, [
        'ownerRecord' => $transaction,
        'pageClass' => EditTransaksiKeuangan::class,
    ])
        ->assertOk()
        ->assertSee('Jenis Perubahan')
        ->assertSee('Aksi')
        ->assertCanSeeTableRecords($audits->take(5))
        ->assertCanNotSeeTableRecords($audits->skip(5))
        ->assertDontSee('Catatan awal')
        ->mountTableAction('detail', $audits->first())
        ->assertMountedActionModalSee('Sebelum')
        ->assertMountedActionModalSee('Sesudah')
        ->assertMountedActionModalSee('10004');
});

it('prevents changing an order agreement after recording a payment', function () {
    ['admin' => $admin, 'order' => $order, 'incomeCategory' => $category] = makeFinanceContext();
    app(FinanceTransactionService::class)->recordOrderPayment($order, [
        'kategori_keuangan_id' => $category->getKey(),
        'nominal' => 1000,
        'tanggal_transaksi' => '2026-12-04',
        'metode_pembayaran' => 'tunai',
    ], $admin);

    expect(fn () => $order->update(['total_harga' => 90000]))
        ->toThrow(ValidationException::class);

    expect($order->fresh()->total_harga)->toBe(100000);
});

it('allows panel users without the finance admin flag to access finance pages', function () {
    $staff = User::factory()->create();
    $this->actingAs($staff)
        ->get(FinanceDashboard::getUrl())
        ->assertOk();
    $this->get(TransaksiKeuanganResource::getUrl('index'))->assertOk();

    $this->get(Dashboard::getUrl())
        ->assertOk()
        ->assertSee('Ringkasan Usaha')
        ->assertSee('Permintaan Pesanan')
        ->assertDontSee('Pengelompokan Grafik');
    $this->get(FinanceDashboard::getUrl())
        ->assertOk()
        ->assertSee('Filter Periode')
        ->assertSee('Pengelompokan Grafik')
        ->assertSee('Buka Buku Transaksi');

    expect(app(Dashboard::class)->getWidgets())->toContain(OrderOverview::class);
    expect(app(Dashboard::class)->getWidgets())->not->toContain(FinanceActivityOverview::class);
    expect(app(Dashboard::class)->getWidgets())->not->toContain(FinanceOverview::class);
    expect(app(Dashboard::class)->getWidgets())->not->toContain(FinanceCashflowChart::class);
    expect(app(FinanceDashboard::class)->getWidgets())->toContain(FinanceOverview::class, FinanceCashflowChart::class);

    Livewire::test(FinanceActivityOverview::class)
        ->assertSee('Transaksi Bulan Ini');
});

it('shows filtered income, expense, net totals and the cashflow chart on the finance dashboard', function () {
    ['admin' => $admin, 'incomeCategory' => $income, 'expenseCategory' => $expense] = makeFinanceContext();
    $service = app(FinanceTransactionService::class);
    $service->create([
        'jenis' => 'pemasukan',
        'kategori_keuangan_id' => $income->getKey(),
        'nominal' => 25000,
        'tanggal_transaksi' => today()->toDateString(),
    ], $admin);
    $service->create([
        'jenis' => 'pengeluaran',
        'kategori_keuangan_id' => $expense->getKey(),
        'nominal' => 5000,
        'tanggal_transaksi' => today()->toDateString(),
    ], $admin);
    $this->actingAs($admin);

    $widget = Livewire::test(FinanceOverview::class);

    $widget
        ->assertSee('Pemasukan')
        ->assertSee('Rp 25.000')
        ->assertSee('Pengeluaran')
        ->assertSee('Rp 5.000')
        ->assertSee('Rp 20.000');

    Livewire::test(FinanceCashflowChart::class)
        ->assertSee('Tren Pemasukan dan Pengeluaran');
});

it('links finance totals to transactions filtered by the selected period', function () {
    ['admin' => $admin, 'incomeCategory' => $income] = makeFinanceContext();
    $service = app(FinanceTransactionService::class);
    $included = $service->create([
        'jenis' => 'pemasukan',
        'kategori_keuangan_id' => $income->getKey(),
        'nominal' => 25000,
        'tanggal_transaksi' => '2026-12-04',
    ], $admin);
    $excluded = $service->create([
        'jenis' => 'pemasukan',
        'kategori_keuangan_id' => $income->getKey(),
        'nominal' => 5000,
        'tanggal_transaksi' => '2026-11-30',
    ], $admin);
    $this->actingAs($admin);

    $widget = Livewire::test(FinanceOverview::class, [
        'pageFilters' => ['startDate' => '2026-12-01', 'endDate' => '2026-12-31'],
    ]);

    preg_match('/href="([^"]+)"/', $widget->html(), $matches);
    $url = html_entity_decode($matches[1] ?? '');
    parse_str(parse_url($url, PHP_URL_QUERY) ?: '', $query);

    expect($url)->toStartWith(TransaksiKeuanganResource::getUrl('index').'?')
        ->and($query['filters']['periode'] ?? null)->toBe([
            'dari' => '2026-12-01',
            'sampai' => '2026-12-31',
        ]);

    Livewire::withQueryParams($query)->test(ListTransaksiKeuangans::class)
        ->assertCanSeeTableRecords([$included])
        ->assertCanNotSeeTableRecords([$excluded]);
});

it('allows a panel user without the finance admin flag to record payments on eligible orders', function () {
    ['order' => $order, 'incomeCategory' => $category] = makeFinanceContext();
    $staff = User::factory()->create();
    $this->actingAs($staff);

    Livewire::test(EditOrder::class, ['record' => $order->getKey()])
        ->callAction('recordPayment', [
            'nominal' => 25000,
            'tanggal_transaksi' => today()->toDateString(),
            'kategori_keuangan_id' => $category->getKey(),
            'metode_pembayaran' => 'transfer',
            'referensi' => 'TRANSFER-TEST',
            'deskripsi' => 'DP',
        ])
        ->assertHasNoActionErrors();

    expect(TransaksiKeuangan::query()->count())->toBe(1)
        ->and(TransaksiKeuangan::query()->firstOrFail()->order_id)->toBe($order->getKey())
        ->and(TransaksiKeuangan::query()->firstOrFail()->created_by)->toBe($staff->getKey());

    $orderPage = Livewire::test(EditOrder::class, ['record' => $order->getKey()]);

    $orderPage
        ->assertSee('Riwayat Pembayaran')
        ->assertSee('TRANSFER-TEST');
});
