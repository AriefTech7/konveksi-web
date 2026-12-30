<?php

use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Models\customer;
use App\Models\katalog;
use App\Models\kategori_produk;
use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\RequestPesanan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Services\FinanceTransactionService;
use App\Services\OrderProgressService;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

/**
 * @return array{order: Order, admin: User, category: KategoriKeuangan}
 */
function makeTrackingContext(string $status = 'draft', bool $custom = false): array
{
    $admin = User::factory()->create();
    $customer = customer::query()->create([
        'nama_customer' => 'Nama Tracking Pelanggan',
        'nomor_whatsapp' => '628111111111',
        'alamat' => 'Alamat Privat',
    ]);
    $category = kategori_produk::query()->create(['nama_kategori' => 'Kaos']);
    $product = katalog::query()->create([
        'kategori_id' => $category->getKey(),
        'nama_katalog' => 'Kaos Tracking',
        'harga' => 50000,
    ]);
    $request = RequestPesanan::factory()->forCustomerAndKatalog($customer->getKey(), $product->getKey())->create();
    $order = Order::query()->create([
        'request_id' => $request->getKey(),
        'nomor_order' => 'ORD-TRACK-0001',
        'status' => $status,
        'total_harga' => 100000,
        'deadline_produksi' => today()->addDays(8),
        'katalog_id' => $product->getKey(),
        'jumlah_pesanan' => 10,
        'created_by' => $admin->getKey(),
        'requires_custom_process' => $custom,
    ]);
    $incomeCategory = KategoriKeuangan::query()->create([
        'nama' => 'DP Tracking',
        'jenis' => 'pemasukan',
        'aktif' => true,
    ]);

    return ['order' => $order, 'admin' => $admin, 'category' => $incomeCategory];
}

function recordTrackingDeposit(Order $order, KategoriKeuangan $category): TransaksiKeuangan
{
    $admin = User::query()->first()
        ?? User::factory()->create();

    return app(FinanceTransactionService::class)->recordOrderPayment($order, [
        'kategori_keuangan_id' => $category->getKey(),
        'nominal' => 30000,
        'tanggal_transaksi' => today()->toDateString(),
        'metode_pembayaran' => 'transfer',
    ], $admin);
}

it('shows a private single-order tracking card and rejects drafts, unsigned and revoked links', function () {
    ['order' => $order, 'admin' => $admin] = makeTrackingContext();
    $link = $order->trackingUrl();

    $this->get($link)->assertNotFound();

    app(OrderProgressService::class)->confirm($order, $admin);
    $order->refresh();

    $this->get(route('orders.track', $order))->assertForbidden();

    $this->get($link)
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('ORD-TRACK-0001')
        ->assertSee('Nama Tracking Pelanggan')
        ->assertSee('Menunggu DP')
        ->assertDontSee('628111111111')
        ->assertDontSee('Alamat Privat')
        ->assertDontSee('Rp 100.000');

    $other = Order::query()->create([
        'request_id' => RequestPesanan::factory()->forCustomerAndKatalog($order->requestPesanan->customer_id, $order->katalog_id)->create()->getKey(),
        'nomor_order' => 'ORD-TRACK-0002',
        'status' => 'menunggu_pembayaran',
        'total_harga' => 100000,
        'katalog_id' => $order->katalog_id,
        'jumlah_pesanan' => 1,
        'created_by' => $admin->getKey(),
    ]);

    $this->get(str_replace('/'.$order->getKey().'?key=', '/'.$other->getKey().'?key=', $link))->assertForbidden();

    app(OrderProgressService::class)->rotateLink($order, $admin);

    $this->get($link)->assertNotFound();
    $this->get($order->fresh()->trackingUrl())->assertOk();
});

it('requires a deposit and deadline before production and shows payment changes from active transactions', function () {
    ['order' => $order, 'admin' => $admin, 'category' => $category] = makeTrackingContext();
    $progress = app(OrderProgressService::class);
    $progress->confirm($order, $admin);

    expect(fn () => $progress->startProduction($order, $admin))->toThrow(ValidationException::class);
    $deposit = recordTrackingDeposit($order, $category);

    $this->get($order->trackingUrl())->assertOk()->assertSee('DP diterima');
    $order->update(['deadline_produksi' => null]);

    expect(fn () => $progress->startProduction($order, $admin))->toThrow(ValidationException::class);
    $deposit->delete();

    expect($progress->snapshot($order->fresh())['steps'][1]['done'])->toBeFalse();
    expect($order->fresh()->status)->toBe('menunggu_pembayaran');
});

it('pauses further production updates if the previously recorded deposit is removed', function () {
    ['order' => $order, 'admin' => $admin, 'category' => $category] = makeTrackingContext();
    $progress = app(OrderProgressService::class);
    $progress->confirm($order, $admin);
    $deposit = recordTrackingDeposit($order, $category);
    $progress->startProduction($order, $admin);
    $deposit->delete();

    expect($progress->availableStages($order->fresh()))->toBeEmpty()
        ->and($progress->snapshot($order->fresh())['active'])->toBe('Menunggu DP');
    expect(fn () => $progress->complete($order, $admin, 'preparation'))->toThrow(ValidationException::class);

    recordTrackingDeposit($order, $category);

    expect($progress->availableStages($order->fresh()))->toHaveKey('preparation');
});

it('records detailed stages in any production-work order and guards finishing and completion', function () {
    ['order' => $order, 'admin' => $admin, 'category' => $category] = makeTrackingContext(custom: true);
    $progress = app(OrderProgressService::class);
    $progress->confirm($order, $admin);
    recordTrackingDeposit($order, $category);
    $progress->startProduction($order, $admin);

    expect(fn () => $progress->complete($order, $admin, 'finishing'))->toThrow(ValidationException::class);

    $progress->complete($order, $admin, 'preparation');
    $progress->complete($order, $admin, 'sewing');
    $progress->complete($order, $admin, 'custom');

    expect(fn () => $progress->complete($order, $admin, 'finishing'))->toThrow(ValidationException::class);

    $progress->complete($order, $admin, 'cutting');
    $progress->complete($order, $admin, 'finishing');
    $progress->complete($order, $admin, 'quality');
    $progress->complete($order, $admin, 'ready');
    $progress->complete($order, $admin, 'completed');

    expect($order->fresh()->status)->toBe('selesai')
        ->and($progress->snapshot($order->fresh())['completed_count'])->toBe(10)
        ->and($progress->snapshot($order->fresh())['total'])->toBe(10);

    $this->get($order->trackingUrl())->assertOk()
        ->assertSee('Sablon/Bordir/Custom')
        ->assertSee('10 dari 10 tahap selesai');
});

it('records a reason for correction and cancellation without fabricating historic stage dates', function () {
    ['order' => $order, 'admin' => $admin, 'category' => $category] = makeTrackingContext();
    $progress = app(OrderProgressService::class);
    $progress->confirm($order, $admin);
    recordTrackingDeposit($order, $category);
    $progress->startProduction($order, $admin);
    $progress->complete($order, $admin, 'preparation');
    $progress->complete($order, $admin, 'cutting');

    $progress->reopenLast($order, $admin, 'Perlu potong ulang');
    expect($progress->availableStages($order->fresh()))->toHaveKey('cutting');

    $progress->cancel($order, $admin, 'Pelanggan membatalkan');

    expect($order->fresh()->status)->toBe('dibatalkan')
        ->and(DB::table('order_progress_events')->where('stage', 'cancelled')->value('reason'))->toBe('Pelanggan membatalkan');

    $this->get($order->trackingUrl())->assertOk()->assertSee('Pesanan dibatalkan');
    expect(fn () => $progress->complete($order, $admin, 'cutting'))->toThrow(ValidationException::class);
});

it('shows a current status without inventing old history or leaking data for existing orders', function () {
    ['order' => $order] = makeTrackingContext(status: 'selesai');

    $this->get($order->trackingUrl())->assertOk()
        ->assertSee('Pesanan selesai')
        ->assertSee('Tanggal belum tercatat')
        ->assertDontSee('Alamat Privat');
});

it('lets staff advance progress from the Order table after DP', function () {
    ['order' => $order, 'admin' => $admin, 'category' => $category] = makeTrackingContext(status: 'menunggu_pembayaran');
    recordTrackingDeposit($order, $category);
    $this->actingAs($admin);

    Livewire::test(ListOrders::class)
        ->callAction(TestAction::make('startProduction')->table($order))
        ->assertHasNoActionErrors();

    expect($order->fresh()->status)->toBe('produksi');

    Livewire::test(ListOrders::class)
        ->callAction(TestAction::make('updateProgress')->table($order->fresh()), ['stage' => 'preparation'])
        ->assertHasNoActionErrors();

    expect(DB::table('order_progress_events')->where('stage', 'preparation')->count())->toBe(1);
});

it('reopens a completed order with a logged reason and does not skip required production stages', function () {
    ['order' => $order, 'admin' => $admin, 'category' => $category] = makeTrackingContext();
    $progress = app(OrderProgressService::class);
    $progress->confirm($order, $admin);
    recordTrackingDeposit($order, $category);
    $progress->startProduction($order, $admin);

    foreach (['preparation', 'cutting', 'sewing', 'finishing', 'quality', 'ready', 'completed'] as $stage) {
        $progress->complete($order, $admin, $stage);
    }

    expect(fn () => $progress->complete($order, $admin, 'completed'))->toThrow(ValidationException::class);

    $progress->reopenLast($order, $admin, 'Serah terima tertunda');

    expect($order->fresh()->status)->toBe('produksi')
        ->and($progress->availableStages($order->fresh()))->toHaveKey('completed')
        ->and(DB::table('order_progress_events')->where('stage', 'completed')->where('action', 'reopened')->value('reason'))->toBe('Serah terima tertunda');
});

it('allows the admin to copy and revoke the tracking link from the order table', function () {
    ['order' => $order, 'admin' => $admin] = makeTrackingContext(status: 'menunggu_pembayaran');
    $this->actingAs($admin);
    $oldLink = $order->trackingUrl();

    Livewire::test(ListOrders::class)
        ->mountAction(TestAction::make('trackingLink')->table($order))
        ->assertMountedActionModalSee($oldLink);

    Livewire::test(ListOrders::class)
        ->callAction(TestAction::make('rotateTrackingLink')->table($order))
        ->assertHasNoActionErrors();

    $this->get($oldLink)->assertNotFound();
    $this->get($order->fresh()->trackingUrl())->assertOk();
});

it('uses calendar days for estimates and keeps timestamps after editing unrelated order details', function () {
    ['order' => $order, 'admin' => $admin] = makeTrackingContext();
    $progress = app(OrderProgressService::class);
    $progress->confirm($order, $admin);
    $recordedAt = DB::table('order_progress_events')->where('stage', 'confirmed')->value('occurred_at');

    $order->update(['jumlah_pesanan' => 12, 'deadline_produksi' => today()->subDays(2)]);

    expect(DB::table('order_progress_events')->where('stage', 'confirmed')->value('occurred_at'))->toBe($recordedAt);
    $this->get($order->trackingUrl())->assertOk()->assertSee('Melewati estimasi 2 hari');
});

it('logs actual deadline changes through the edit form without changing the production stage', function () {
    ['order' => $order, 'admin' => $admin] = makeTrackingContext(status: 'menunggu_pembayaran');
    $this->actingAs($admin);

    Livewire::test(EditOrder::class, ['record' => $order->getKey()])
        ->fillForm(['deadline_produksi' => today()->addDays(11)->toDateString()])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(DB::table('order_progress_events')->where('stage', 'deadline_updated')->count())->toBe(1)
        ->and($order->fresh()->status)->toBe('menunggu_pembayaran');
});
