<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\FinanceDashboard;
use App\Filament\Pages\Settings;
use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\FAQS\FaqResource;
use App\Filament\Resources\KatalogBahans\KatalogBahanResource;
use App\Filament\Resources\Katalogs\KatalogResource;
use App\Filament\Resources\KategoriKeuangans\KategoriKeuanganResource;
use App\Filament\Resources\Kategoris\KategoriResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Portfolios\PortfolioResource;
use App\Filament\Resources\RequestPesanans\RequestPesananResource;
use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('renders an authorized panel page with demo data', function (string $page, ?string $resourcePage) {
    Storage::fake('public');
    $this->seed(DemoDataSeeder::class);
    $user = User::query()->sole();
    $this->actingAs($user);

    $url = $resourcePage ? $page::getUrl($resourcePage) : $page::getUrl();

    $response = $this->get($url)->assertOk();

    if ($resourcePage) {
        $response->assertSee('Aksi');
    }
})->with([
    'dashboard' => [Dashboard::class, null],
    'ringkasan keuangan' => [FinanceDashboard::class, null],
    'pengaturan WhatsApp' => [Settings::class, null],
    'pelanggan' => [CustomerResource::class, 'index'],
    'kategori produk' => [KategoriResource::class, 'index'],
    'katalog produk' => [KatalogResource::class, 'index'],
    'bahan katalog' => [KatalogBahanResource::class, 'index'],
    'portofolio' => [PortfolioResource::class, 'index'],
    'FAQ' => [FaqResource::class, 'index'],
    'permintaan pesanan' => [RequestPesananResource::class, 'index'],
    'order' => [OrderResource::class, 'index'],
    'kategori keuangan' => [KategoriKeuanganResource::class, 'index'],
    'transaksi keuangan' => [TransaksiKeuanganResource::class, 'index'],
]);

it('redirects guests away from the admin dashboard', function () {
    $this->get(Dashboard::getUrl())->assertRedirect(route('filament.admin.auth.login'));
});

it('renders the expanded sidebar width as 18rem', function () {
    $this->actingAs(User::factory()->create())
        ->get(Dashboard::getUrl())
        ->assertOk()
        ->assertSee('--sidebar-width: 18rem;', false)
        ->assertSee('id="fi-main-sidebar"', false);
});
