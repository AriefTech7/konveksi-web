<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\Settings;
use App\Filament\Resources\RequestPesanans\RequestPesananResource;
use App\Filament\Widgets\LatestOrders;
use App\Filament\Widgets\NeedsAttention;
use App\Models\Order;
use App\Models\RequestPesanan;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('shows the project navigation and dashboard action only in the admin panel', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get(Dashboard::getUrl())
        ->assertOk()
        ->assertSee('Lihat Permintaan')
        ->assertSee('Operasional')
        ->assertSee('Produk')
        ->assertSee('Keuangan')
        ->assertSee('Konten')
        ->assertSee('Pengaturan WhatsApp')
        ->assertDontSee('Departemen');

    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $xpath = new DOMXPath($document);
    $userMenu = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' fi-sidebar-footer ')]//*[contains(concat(' ', normalize-space(@class), ' '), ' fi-user-menu ')]");
    $sidebarNavigation = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' fi-sidebar-nav-groups ')]");

    expect($userMenu->length)->toBe(1)
        ->and($userMenu->item(0)->textContent)->toContain('Pengaturan WhatsApp')
        ->and($userMenu->item(0)->textContent)->toContain('Sign out')
        ->and($sidebarNavigation->item(0)->textContent)->not->toContain('Pengaturan');

    $this->get(Settings::getUrl())->assertOk();
    $this->get('/')->assertDontSee('Perlu Perhatian');
});

it('shows empty attention and order states when there is no work', function () {
    $this->actingAs(User::factory()->create());
    filament()->setCurrentPanel(filament()->getPanel('admin'));

    Livewire::test(NeedsAttention::class)
        ->assertSee('Tidak ada permintaan baru')
        ->assertSee('Tidak ada tenggat produksi');

    Livewire::test(LatestOrders::class)->assertSee('Belum ada order');
});

it('links new requests and approaching production deadlines to their records', function () {
    Storage::fake('public');
    $this->seed(DemoDataSeeder::class);
    $this->actingAs(User::factory()->create());
    filament()->setCurrentPanel(filament()->getPanel('admin'));

    $request = RequestPesanan::query()->where('status', 'baru')->latest()->firstOrFail();
    $order = Order::dueSoon()->orderBy('deadline_produksi')->firstOrFail();

    Livewire::test(NeedsAttention::class)
        ->assertSee('Permintaan #'.$request->getKey())
        ->assertSee(RequestPesananResource::getUrl(parameters: ['tableAction' => 'edit', 'tableActionRecord' => $request->getKey()]))
        ->assertSee($order->nomor_order);

    Livewire::test(LatestOrders::class)
        ->searchTable($order->nomor_order)
        ->assertCanSeeTableRecords([$order]);

    Livewire::test(LatestOrders::class)
        ->filterTable('status', 'produksi')
        ->assertCanNotSeeTableRecords(Order::query()->where('status', 'selesai')->get());
});
