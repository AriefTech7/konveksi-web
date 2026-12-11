<?php

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\RequestPesanans\Pages\ListRequestPesanans;
use App\Filament\Resources\RequestPesanans\RequestPesananResource;
use App\Filament\Widgets\OrderOverview;
use App\Models\customer;
use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\kategori_produk;
use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\RequestPesanan;
use App\Models\User;
use App\Models\whatsapp_settings;
use App\Services\OrderQuotationService;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
    Livewire::test(ListRequestPesanans::class)
        ->mountTableAction('edit', $order)
        ->assertMountedActionModalSee('Catat Tindak Lanjut Permintaan')
        ->assertMountedActionModalSee('Tindak Lanjut Admin')
        ->fillForm([
            'status' => 'dihubungi',
            'catatan_admin' => 'Sudah dihubungi',
            'deadline_kebutuhan' => today()->addDays(3)->toDateString(),
        ])->callMountedAction()->assertHasNoActionErrors();

    expect($order->fresh()->status)->toBe('dihubungi')
        ->and($order->fresh()->catatan_admin)->toBe('Sudah dihubungi')
        ->and($order->fresh()->deadline_kebutuhan->isSameDay(today()->addDays(3)))->toBeTrue();
});

it('does not let admins alter customer-submitted order details in the edit form', function () {
    $this->actingAs(User::factory()->create());
    $order = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create(['jumlah_pesanan' => 20]);

    Livewire::test(ListRequestPesanans::class)
        ->mountTableAction('edit', $order)
        ->fillForm(['jumlah_pesanan' => 999, 'status' => 'diperiksa'])
        ->callMountedAction()->assertHasNoActionErrors();

    expect($order->fresh()->jumlah_pesanan)->toBe(20)
        ->and($order->fresh()->status)->toBe('diperiksa');
});

it('opens the request edit modal from a dashboard link', function () {
    $this->actingAs(User::factory()->create());
    $request = RequestPesanan::factory()
        ->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create();

    $this->get(RequestPesananResource::getUrl(parameters: [
        'tableAction' => 'edit',
        'tableActionRecord' => $request->getKey(),
    ]))->assertOk();

    Livewire::withQueryParams([
        'tableAction' => 'edit',
        'tableActionRecord' => $request->getKey(),
    ])->test(ListRequestPesanans::class)
        ->call('mountDefaultActions')
        ->assertMountedActionModalSee('Catat Tindak Lanjut Permintaan');
});

it('disables dashboard creation even for signed-in users', function () {
    $this->actingAs(User::factory()->create());

    expect(auth()->user()->can('create', RequestPesanan::class))->toBeFalse();
    Livewire::test(ListRequestPesanans::class)->assertDontSee('Buat Permintaan Pesanan');
    $this->get('/admin/request-pesanans/create')->assertNotFound();
});

it('filters requests by status and deadline and badges only new requests in navigation', function () {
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
    expect(RequestPesananResource::getNavigationBadge())->toBe('1');

    $new->update(['status' => 'diperiksa']);

    expect(RequestPesananResource::getNavigationBadge())->toBeNull();
});

it('links each order statistic to the matching order list', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(OrderOverview::class)
        ->assertSee('Order Aktif')
        ->assertSee('Draft Internal')
        ->assertSee('Dalam Produksi')
        ->assertSeeHtml('href="'.e(OrderResource::getUrl('index', [
            'filters' => ['aktif' => ['isActive' => true]],
        ])).'"')
        ->assertSeeHtml('href="'.e(OrderResource::getUrl('index', [
            'filters' => ['status' => ['value' => 'produksi']],
        ])).'"')
        ->assertSeeHtml('href="'.e(OrderResource::getUrl('index', [
            'filters' => ['status' => ['value' => 'draft']],
        ])).'"');
});

it('opens the production order list with its status filter applied', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $requests = RequestPesanan::factory()->count(2)
        ->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();
    foreach (['produksi', 'selesai'] as $index => $status) {
        Order::query()->create([
            'request_id' => $requests[$index]->getKey(),
            'nomor_order' => 'ORD-PRODUKSI-'.($index + 1),
            'status' => $status,
            'katalog_id' => $this->katalog->getKey(),
            'jumlah_pesanan' => 10,
            'created_by' => $user->getKey(),
        ]);
    }

    $this->get(OrderResource::getUrl('index', [
        'filters' => ['status' => ['value' => 'produksi']],
    ]))->assertOk()->assertSee('ORD-PRODUKSI-1')->assertDontSee('ORD-PRODUKSI-2');
});

it('filters production deadlines consistently on the dashboard and order list', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    $requests = RequestPesanan::factory()->count(3)
        ->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();
    foreach ([
        ['status' => 'produksi', 'deadline_produksi' => today()->addDays(2)],
        ['status' => 'produksi', 'deadline_produksi' => today()->addDays(10)],
        ['status' => 'selesai', 'deadline_produksi' => today()->addDays(2)],
    ] as $index => $attributes) {
        Order::query()->create([
            'request_id' => $requests[$index]->getKey(),
            'nomor_order' => 'ORD-DEADLINE-'.($index + 1),
            'katalog_id' => $this->katalog->getKey(),
            'jumlah_pesanan' => 10,
            'created_by' => $user->getKey(),
            ...$attributes,
        ]);
    }

    expect(Order::dueSoon()->count())->toBe(1);
    $this->get(OrderResource::getUrl('index', [
        'filters' => ['deadline_mendekat' => ['isActive' => true]],
    ]))->assertOk()->assertSee('ORD-DEADLINE-1')
        ->assertDontSee('ORD-DEADLINE-2')
        ->assertDontSee('ORD-DEADLINE-3');
});

it('opens the request list with the selected status filter applied', function (string $status) {
    $this->actingAs(User::factory()->create());
    $matchingCustomer = customer::create(['nama_customer' => 'Pesanan Cocok', 'nomor_whatsapp' => '6281111111111']);
    $otherCustomer = customer::create(['nama_customer' => 'Pesanan Lain', 'nomor_whatsapp' => '6282222222222']);
    RequestPesanan::factory()->forCustomerAndKatalog($matchingCustomer->getKey(), $this->katalog->getKey())
        ->create(['status' => $status]);
    RequestPesanan::factory()->forCustomerAndKatalog($otherCustomer->getKey(), $this->katalog->getKey())
        ->create(['status' => $status === 'baru' ? 'diproses' : 'baru']);

    $this->get(RequestPesananResource::getUrl('index', [
        'filters' => ['status' => ['value' => $status]],
    ]))->assertOk()->assertSee('Pesanan Cocok')->assertDontSee('Pesanan Lain');
})->with(['baru', 'diproses']);

it('opens the request list with the upcoming deadline filter applied', function () {
    $this->actingAs(User::factory()->create());
    $matchingCustomer = customer::create(['nama_customer' => 'Deadline Dekat', 'nomor_whatsapp' => '6283333333333']);
    $otherCustomer = customer::create(['nama_customer' => 'Deadline Jauh', 'nomor_whatsapp' => '6284444444444']);
    RequestPesanan::factory()->forCustomerAndKatalog($matchingCustomer->getKey(), $this->katalog->getKey())
        ->create(['deadline_kebutuhan' => today()->addDays(2)]);
    RequestPesanan::factory()->forCustomerAndKatalog($otherCustomer->getKey(), $this->katalog->getKey())
        ->create(['deadline_kebutuhan' => today()->addDays(15)]);

    $this->get(RequestPesananResource::getUrl('index', [
        'filters' => ['deadline_mendekat' => ['isActive' => true]],
    ]))->assertOk()->assertSee('Deadline Dekat')->assertDontSee('Deadline Jauh');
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

it('shows the request reference and finds it by the value customers receive', function (string $search) {
    $this->actingAs(User::factory()->create());
    $matching = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();
    $other = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();

    Livewire::test(ListRequestPesanans::class)
        ->searchTable($search)
        ->assertCanSeeTableRecords([$matching])
        ->assertCanNotSeeTableRecords([$other])
        ->assertSee($matching->reference());
})->with([
    'formatted reference' => 'REQ-000001',
    'short reference' => 'req-1',
]);

it('shows customer and specification details without changing the request', function () {
    $this->actingAs(User::factory()->create());
    $this->customer->update(['alamat' => 'Jalan Mawar 123']);
    $request = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create([
            'jumlah_pesanan' => 24,
            'ukuran_detail' => 'M: 10, L: 14',
            'deskripsi_kebutuhan' => 'Bordir di dada kiri',
            'file_desain' => 'desain-pesanan/desain.pdf',
            'deadline_kebutuhan' => today()->addDays(7),
        ]);

    Livewire::test(ListRequestPesanans::class)
        ->mountTableAction('viewRequest', $request)
        ->assertMountedActionModalSee($request->reference())
        ->assertMountedActionModalSee('Jalan Mawar 123')
        ->assertMountedActionModalSee('M: 10, L: 14')
        ->assertMountedActionModalSee('Bordir di dada kiri')
        ->assertMountedActionModalSee('Tersedia (Opsi → Unduh Desain)');

    expect($request->fresh()->status)->toBe('baru');
});

it('keeps request details private even when someone knows the reference', function () {
    $request = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();
    $order = Order::query()->create([
        'request_id' => $request->getKey(),
        'nomor_order' => 'ORD-PRIVATE-000001',
        'status' => 'menunggu_pembayaran',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 20,
        'created_by' => User::factory()->create()->getKey(),
    ]);

    $this->get(RequestPesananResource::getUrl('index', [
        'tableAction' => 'viewRequest',
        'tableActionRecord' => $request->getKey(),
    ]))->assertRedirect(route('filament.admin.auth.login'));

    $this->get(route('orders.track', ['order' => $order->getKey(), 'key' => $request->reference()]))
        ->assertForbidden();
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

it('allows authenticated staff to view and download a design from an order', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $request = RequestPesanan::factory()
        ->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create(['file_desain' => 'desain-pesanan/order-design.pdf']);
    $order = Order::query()->create([
        'request_id' => $request->getKey(),
        'nomor_order' => 'ORD-TEST-000001',
        'status' => 'draft',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 10,
        'file_desain' => $request->file_desain,
        'created_by' => $user->getKey(),
    ]);
    Storage::disk('local')->put($order->file_desain, "%PDF-1.4\npdf content");

    $this->get(route('orders.design.view', $order))
        ->assertRedirect(route('filament.admin.auth.login'));

    $this->actingAs($user)
        ->get(route('orders.design.view', $order))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->get(route('orders.design.download-order', $order))
        ->assertOk()
        ->assertDownload('order-design.pdf');
});

it('accepts a valid public request with a private design upload', function () {
    Storage::fake('local');
    $this->postJson(route('order-requests.store'), [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => '+6281234567890',
        'kota' => 'Pekanbaru',
        'teknik_custom' => 'Sablon',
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
    expect(Schema::hasColumn('customer', 'kota'))->toBeFalse();
    expect(Schema::hasColumn('request_pesanan', 'teknik_custom'))->toBeFalse();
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
    ])->assertRedirect(route('order-requests.create').'#konfirmasi-permintaan')
        ->assertSessionHas('order_submitted', true)
        ->assertSessionHas('order_reference', 'REQ-000001');

    expect(RequestPesanan::firstOrFail()->customer->nomor_whatsapp)->toBe('6281234567890');
});

it('shows the saved reference and prepares an optional WhatsApp message after submission', function () {
    whatsapp_settings::updateCurrent([
        'display_name' => 'Tim Pesanan',
        'phone_number' => '6281234567890',
        'default_message' => 'Pesan umum',
        'is_active' => true,
    ]);

    $response = $this->followingRedirects()->post(route('order-requests.store'), [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => '081234567890',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 20,
    ]);

    $request = RequestPesanan::firstOrFail();
    $response->assertOk()
        ->assertSee('Permintaan diterima, belum menjadi order')
        ->assertSee($request->reference())
        ->assertSee('Tanyakan permintaan ini via WhatsApp')
        ->assertSee('https://wa.me/6281234567890?text=Halo+Comos+Project%2C+saya+ingin+menanyakan+permintaan+REQ-000001.')
        ->assertSee('Anda tetap perlu mengirimnya di WhatsApp.')
        ->assertSee('Buat permintaan lain')
        ->assertDontSee('action="'.route('order-requests.store').'"', false);

    expect(RequestPesanan::count())->toBe(1);
    $this->get(route('order-requests.create'))->assertOk()->assertDontSee('Referensi permintaan:');
});

it('confirms the saved request without a chat link when WhatsApp is inactive', function () {
    whatsapp_settings::updateCurrent([
        'display_name' => 'Tim Pesanan',
        'phone_number' => '6281234567890',
        'default_message' => 'Pesan umum',
        'is_active' => false,
    ]);

    $this->followingRedirects()->post(route('order-requests.store'), [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => '081234567890',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 20,
    ])->assertOk()
        ->assertSee('REQ-000001')
        ->assertDontSee('https://wa.me/', false)
        ->assertSee('href="'.route('order-requests.create').'"', false);

    expect(RequestPesanan::count())->toBe(1);
});

it('does not create a request by visiting the consultation WhatsApp CTA', function () {
    whatsapp_settings::updateCurrent([
        'display_name' => 'Tim Pesanan',
        'phone_number' => '6281234567890',
        'default_message' => 'Konsultasi',
        'is_active' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Konsultasi via WhatsApp')
        ->assertSee('Konsultasi lewat chat tidak otomatis membuat permintaan pesanan.')
        ->assertSee('href="'.route('order-requests.create').'"', false)
        ->assertDontSee('action="'.route('order-requests.store').'"', false);

    expect(RequestPesanan::count())->toBe(0);
});

it('renders a public order form with valid catalog and material choices', function () {
    $bahan = katalog_bahan::create([
        'nama_bahan' => 'Cotton Combed',
        'kualitas_bahan' => 'Premium',
        'status_ketersediaan' => 'tersedia',
    ]);
    $unavailableBahan = katalog_bahan::create([
        'nama_bahan' => 'Bahan Kosong',
        'kualitas_bahan' => 'Standar',
        'status_ketersediaan' => 'tidak_tersedia',
    ]);

    $this->get(route('order-requests.create'))
        ->assertOk()
        ->assertSee('action="'.route('order-requests.store').'"', false)
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('type="submit" class="btn-submit-order"', false)
        ->assertSee('name="ukuran_detail"', false)
        ->assertSee('value="'.$this->katalog->getKey().'"', false)
        ->assertSee('value="'.$bahan->getKey().'"', false)
        ->assertDontSee('value="'.$unavailableBahan->getKey().'"', false);
});

it('saves optional details submitted by the public order form', function () {
    $bahan = katalog_bahan::create([
        'nama_bahan' => 'Cotton Combed',
        'kualitas_bahan' => 'Premium',
        'status_ketersediaan' => 'tersedia',
    ]);

    $this->post(route('order-requests.store'), [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => '081234567890',
        'katalog_id' => $this->katalog->getKey(),
        'bahan_id' => $bahan->getKey(),
        'jumlah_pesanan' => 24,
        'ukuran_detail' => 'S(4), M(10), L(8), XL(2)',
    ])->assertRedirect(route('order-requests.create').'#konfirmasi-permintaan')->assertSessionHas('order_submitted', true);

    expect(RequestPesanan::firstOrFail())
        ->bahan_id->toBe($bahan->getKey())
        ->ukuran_detail->toBe('S(4), M(10), L(8), XL(2)');
});

it('shows validation feedback and keeps entered values on the public page', function () {
    $this->followingRedirects()->from(route('order-requests.create'))->post(route('order-requests.store'), [
        'nama_customer' => 'Pelanggan Baru',
        'nomor_whatsapp' => 'nomor tidak valid',
        'katalog_id' => $this->katalog->getKey(),
        'jumlah_pesanan' => 24,
        'ukuran_detail' => 'M(24)',
    ])->assertOk()
        ->assertSee('Periksa kembali data berikut:')
        ->assertSee('value="Pelanggan Baru"', false)
        ->assertSee('value="M(24)"', false)
        ->assertSee('action="'.route('order-requests.store').'"', false);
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

it('creates a locked quotation draft without changing the original public request', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin);
    $request = RequestPesanan::factory()
        ->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())
        ->create([
            'jumlah_pesanan' => 25,
            'ukuran_detail' => 'M: 10, L: 15',
            'deskripsi_kebutuhan' => 'Logo depan',
        ]);

    $material = katalog_bahan::query()->create(['nama_bahan' => 'Cotton', 'kualitas_bahan' => 'Premium', 'status_ketersediaan' => 'tersedia']);
    $quote = app(OrderQuotationService::class)->issue($request, [
        'katalog_id' => $this->katalog->getKey(), 'bahan_id' => $material->getKey(),
        'jumlah_pesanan' => 25, 'ukuran' => ['M' => 10, 'L' => 15],
        'deskripsi_kebutuhan' => 'Logo depan', 'total_harga' => 1500000,
        'deadline_produksi' => today()->addDays(14)->toDateString(), 'requires_custom_process' => true,
        'revision_reason' => 'Penawaran awal',
    ], $admin);
    app(OrderQuotationService::class)->recordDelivery($request, $quote->getKey(), $this->customer->nomor_whatsapp, null, $admin);
    Livewire::test(ListRequestPesanans::class)
        ->callAction(TestAction::make('approveQuote')->table($request), [
            'quote_id' => $quote->getKey(), 'approval_reference' => 'WhatsApp pelanggan setuju',
        ])->assertHasNoActionErrors();

    $order = Order::query()->sole();
    expect($order->request_id)->toBe($request->getKey())
        ->and($order->status)->toBe('draft')
        ->and($order->created_by)->toBe(auth()->id())
        ->and($order->nomor_order)->toStartWith('ORD-'.now()->format('Y').'-')
        ->and($order->jumlah_pesanan)->toBe(25)
        ->and($request->fresh()->status)->toBe('menunggu_dp')
        ->and($order->requestPesanan->deskripsi_kebutuhan)->toBe('Logo depan');

    Livewire::test(EditOrder::class, ['record' => $order->getKey()])
        ->fillForm(['jumlah_pesanan' => 30, 'total_harga' => 1500000])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($request->fresh()->jumlah_pesanan)->toBe(25)
        ->and($order->fresh()->jumlah_pesanan)->toBe(25)
        ->and($order->fresh()->total_harga)->toBe(1500000);
});

it('prevents a request from being converted twice and keeps drafts out of production counts', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin);
    $request = RequestPesanan::factory()->forCustomerAndKatalog($this->customer->getKey(), $this->katalog->getKey())->create();

    $material = katalog_bahan::query()->create(['nama_bahan' => 'Cotton', 'kualitas_bahan' => 'Premium', 'status_ketersediaan' => 'tersedia']);
    $quote = app(OrderQuotationService::class)->issue($request, [
        'katalog_id' => $this->katalog->getKey(), 'bahan_id' => $material->getKey(),
        'jumlah_pesanan' => 24, 'ukuran' => ['M' => 24],
        'deskripsi_kebutuhan' => 'Logo depan', 'total_harga' => 100000,
        'deadline_produksi' => today()->addDays(14)->toDateString(), 'requires_custom_process' => true,
        'revision_reason' => 'Penawaran awal',
    ], $admin);
    app(OrderQuotationService::class)->recordDelivery($request, $quote->getKey(), $this->customer->nomor_whatsapp, null, $admin);
    Livewire::test(ListRequestPesanans::class)
        ->callAction(TestAction::make('approveQuote')->table($request), [
            'quote_id' => $quote->getKey(), 'approval_reference' => 'WhatsApp pelanggan setuju',
        ])->assertHasNoActionErrors();

    Livewire::test(ListRequestPesanans::class)
        ->assertTableActionHidden('approveQuote', $request->fresh());

    expect(Order::query()->count())->toBe(1)
        ->and(Order::query()->where('status', 'produksi')->count())->toBe(0);

    $order = Order::query()->firstOrFail();
    $category = KategoriKeuangan::query()->create(['nama' => 'Pembayaran', 'jenis' => 'pemasukan', 'aktif' => true]);
    Livewire::test(EditOrder::class, ['record' => $order->getKey()])
        ->callAction('recordPayment', [
            'kategori_keuangan_id' => $category->getKey(), 'nominal' => 30000,
            'tanggal_transaksi' => today()->toDateString(), 'metode_pembayaran' => 'transfer',
            'referensi' => 'DP-TEST', 'payment_key' => (string) Str::uuid(),
        ])
        ->assertHasNoActionErrors();

    expect($order->fresh()->status)->toBe('menunggu_pembayaran')
        ->and(Order::query()->whereIn('status', ['produksi', 'menunggu_pembayaran'])->count())->toBe(1);
});

it('does not expose order administration to anonymous visitors', function () {
    $this->get(RequestPesananResource::getUrl('index'))->assertRedirect();
});
