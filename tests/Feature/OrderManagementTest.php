<?php

use App\Filament\Resources\RequestPesanans\Pages\EditRequestPesanan;
use App\Filament\Resources\RequestPesanans\Pages\ListRequestPesanans;
use App\Filament\Resources\RequestPesanans\RequestPesananResource;
use App\Filament\Widgets\OrderOverview;
use App\Models\customer;
use App\Models\katalog;
use App\Models\kategori_produk;
use App\Models\RequestPesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->customer = customer::create([
        'nama_customer' => 'Customer Pesanan',
        'nomor_whatsapp' => '6281234567890',
    ]);
    $kategori = kategori_produk::create(['nama_kategori' => 'Kaos']);
    $this->katalog = katalog::create([
        'kategori_id' => $kategori->getKey(),
        'nama_katalog' => 'Kaos Custom',
        'harga' => 50000,
    ]);
});

it('defaults existing and new orders to baru and relates customer and product', function () {
    $order = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();

    expect($order->getKey())->toBeInt()
        ->and($order->status)->toBe('baru')
        ->and($order->customer->nama_customer)->toBe('Customer Pesanan')
        ->and($order->katalog->nama_katalog)->toBe('Kaos Custom');
});

it('allows dashboard staff to update status, notes and deadline on a public request', function () {
    $this->actingAs(User::factory()->create());

    $order = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();
    Livewire::test(EditRequestPesanan::class, ['record' => $order->getKey()])
        ->fillForm([
            'status' => 'dihubungi',
            'catatan_admin' => 'Sudah dihubungi',
            'deadline_kebutuhan' => today()->addDays(3)->toDateString(),
        ])->call('save')->assertHasNoFormErrors();

    expect($order->fresh()->status)->toBe('dihubungi')
        ->and($order->fresh()->catatan_admin)->toBe('Sudah dihubungi')
        ->and($order->fresh()->deadline_kebutuhan->isSameDay(today()->addDays(3)))->toBeTrue();
});

it('does not let admins alter customer-submitted order details in the edit form', function () {
    $this->actingAs(User::factory()->create());
    $order = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create(['jumlah_pesanan' => 20]);

    Livewire::test(EditRequestPesanan::class, ['record' => $order->getKey()])
        ->fillForm(['jumlah_pesanan' => 999, 'status' => 'diperiksa'])
        ->call('save')->assertHasNoFormErrors();

    expect($order->fresh()->jumlah_pesanan)->toBe(20)
        ->and($order->fresh()->status)->toBe('diperiksa');
});

it('disables dashboard creation even for signed-in users', function () {
    $this->actingAs(User::factory()->create());

    expect(auth()->user()->can('create', RequestPesanan::class))->toBeFalse();
    Livewire::test(ListRequestPesanans::class)->assertDontSee('Buat Permintaan Pesanan');
    $this->get('/admin/request-pesanans/create')->assertNotFound();
});

it('filters status and upcoming deadlines in the dashboard', function () {
    $this->actingAs(User::factory()->create());
    $new = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create(['deadline_kebutuhan' => today()->addDays(2)]);
    $done = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create(['status' => 'selesai', 'deadline_kebutuhan' => today()->addDays(2)]);

    Livewire::test(ListRequestPesanans::class)
        ->filterTable('status', 'baru')
        ->assertCanSeeTableRecords([$new])
        ->assertCanNotSeeTableRecords([$done]);

    Livewire::test(ListRequestPesanans::class)
        ->filterTable('deadline_mendekat')
        ->assertCanSeeTableRecords([$new])
        ->assertCanNotSeeTableRecords([$done]);

    expect(RequestPesanan::dueSoon()->count())->toBe(1);
    Livewire::test(OrderOverview::class)->assertSee('Pesanan Baru')->assertSee('Deadline 7 Hari');
});

it('filters orders by their creation date', function () {
    $this->actingAs(User::factory()->create());
    $old = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create(['created_at' => now()->subDays(10)]);
    $recent = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create();

    Livewire::test(ListRequestPesanans::class)
        ->filterTable('tanggal_masuk', ['dari' => today()->subDay()->toDateString(), 'sampai' => today()->toDateString()])
        ->assertCanSeeTableRecords([$recent])
        ->assertCanNotSeeTableRecords([$old]);
});

it('searches order requests by customer name and WhatsApp number', function () {
    $this->actingAs(User::factory()->create());
    $otherCustomer = customer::create([
        'nama_customer' => 'Pelanggan Lain',
        'nomor_whatsapp' => '6289988877766',
    ]);
    $matching = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();
    $other = RequestPesanan::factory()->forCustomerAndKatalog($otherCustomer->getKey(), $this->katalog->getKey())->create();

    foreach (['Customer Pesanan', '6281234567890'] as $term) {
        Livewire::test(ListRequestPesanans::class)
            ->searchTable($term)
            ->assertCanSeeTableRecords([$matching])
            ->assertCanNotSeeTableRecords([$other]);
    }
});

it('requires login and an existing private design file to download', function () {
    Storage::fake('local');
    $order = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create(['file_desain' => 'desain-pesanan/desain.pdf']);
    Storage::disk('local')->put('desain-pesanan/desain.pdf', 'pdf content');

    $this->get(route('orders.design.download', $order))
        ->assertRedirect(route('filament.admin.auth.login'));
    $this->actingAs(User::factory()->create())
        ->get(route('orders.design.download', $order))->assertOk()->assertDownload('desain.pdf');

    $order->update(['file_desain' => 'desain-pesanan/tidak-ada.pdf']);
    $this->get(route('orders.design.download', $order))->assertNotFound();
});

it('accepts a valid public request with a private design upload', function () {
    Storage::fake('local');
    $this->postJson(route('order-requests.store'), [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => '+6281234567890',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 20,
        'file_desain' => UploadedFile::fake()->create('design.pdf', 100, 'application/pdf'),
        'status' => 'selesai',
        'catatan_admin' => 'palsu',
    ])->assertCreated()->assertJsonPath('message', 'Permintaan pesanan berhasil dikirim.')
        ->assertJsonStructure(['request_id']);
    $order = RequestPesanan::firstOrFail();
    expect($order->file_desain)->toStartWith('desain-pesanan/');
    Storage::disk('local')->assertExists($order->file_desain);
    expect($order->status)->toBe('baru')
        ->and($order->catatan_admin)->toBeNull()
        ->and($order->customer->nama_customer)->toBe('Pelanggan Baru')
        ->and($order->customer->nomor_whatsapp)->toBe('6281234567890');
});

it('rejects invalid public requests without creating customers or orders', function () {
    $this->postJson(route('order-requests.store'), [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => 'not a number',
        'katalog_id' => 99999,
        'jumlah_pesanan' => 0,
        'status' => 'selesai',
        'file_desain' => UploadedFile::fake()->create('script.php', 10, 'text/x-php'),
    ])->assertUnprocessable()->assertJsonValidationErrors([
        'nomor_whatsapp', 'katalog_id', 'jumlah_pesanan', 'file_desain',
    ]);

    expect(RequestPesanan::count())->toBe(0)
        ->and(customer::count())->toBe(1);
});

it('rejects oversized and spoofed design files from public submissions', function () {
    $payload = [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => '081234567890',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 20,
    ];

    $this->postJson(route('order-requests.store'), $payload + [
        'file_desain' => UploadedFile::fake()->create('design.pdf', 10241, 'application/pdf'),
    ])->assertUnprocessable()->assertJsonValidationErrors(['file_desain']);

    $this->postJson(route('order-requests.store'), $payload + [
        'file_desain' => UploadedFile::fake()->create('design.php', 10, 'application/pdf'),
    ])->assertUnprocessable()->assertJsonValidationErrors(['file_desain']);

    expect(RequestPesanan::count())->toBe(0);
});

it('redirects browser form submissions to the public page with confirmation', function () {
    $this->post(route('order-requests.store'), [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => '081234567890',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 20,
    ])->assertRedirect(route('home'))->assertSessionHas('order_submitted', true);

    expect(RequestPesanan::firstOrFail()->customer->nomor_whatsapp)->toBe('6281234567890');
});

it('rate limits repeated public requests', function () {
    $payload = [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => '081234567890',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 20,
    ];

    foreach (range(1, 5) as $attempt) {
        $this->postJson(route('order-requests.store'), $payload)->assertCreated();
    }

    $this->postJson(route('order-requests.store'), $payload)->assertTooManyRequests();
    expect(RequestPesanan::count())->toBe(5);
});

it('does not expose order administration to anonymous visitors', function () {
    $this->get(RequestPesananResource::getUrl('index'))->assertRedirect();
});
