<?php

use App\Filament\Resources\Customers\Pages\ListCustomers;
use App\Filament\Resources\FAQS\Pages\ListFaqs;
use App\Filament\Resources\KatalogBahans\Pages\ListKatalogBahans;
use App\Filament\Resources\Katalogs\Pages\ListKatalogs;
use App\Filament\Resources\Kategoris\Pages\ListKategoris;
use App\Filament\Resources\Portfolios\Pages\ListPortfolios;
use App\Models\customer;
use App\Models\Faq;
use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\kategori_produk;
use App\Models\portfolio;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('renders master records as mobile cards with an overflow hint available', function (string $path) {
    Storage::fake('public');
    $this->seed(DemoDataSeeder::class);
    $this->actingAs(User::factory()->create());

    $this->get($path)
        ->assertOk()
        ->assertSee('fi-ta-table-stacked-on-mobile', false)
        ->assertSee('Geser untuk melihat kolom lainnya');
})->with([
    '/admin/customers',
    '/admin/katalogs',
    '/admin/katalog-bahans',
    '/admin/kategoris',
    '/admin/portfolios',
    '/admin/faqs',
    '/admin/kategori-keuangans',
]);

it('opens the complete secondary information in a read-only detail modal', function (string $page, string $model, string $field) {
    Storage::fake('public');
    $this->seed(DemoDataSeeder::class);
    $this->actingAs(User::factory()->create());
    $record = $model::query()->firstOrFail();
    $detail = 'Informasi lengkap yang tidak boleh terpotong di modal detail. '.str_repeat('Isi tambahan. ', 12).'Akhir detail.';
    $record->update([$field => $detail]);

    Livewire::test($page)
        ->mountTableAction('view', $record)
        ->assertMountedActionModalSee($detail);

    expect($record->fresh()->{$field})->toBe($detail);
})->with([
    'pelanggan' => [ListCustomers::class, customer::class, 'alamat'],
    'produk' => [ListKatalogs::class, katalog::class, 'deskripsi'],
    'bahan' => [ListKatalogBahans::class, katalog_bahan::class, 'deskripsi'],
    'kategori' => [ListKategoris::class, kategori_produk::class, 'deskripsi_kategori'],
    'portofolio' => [ListPortfolios::class, portfolio::class, 'deskripsi_portofolio'],
    'FAQ' => [ListFaqs::class, Faq::class, 'jawaban'],
]);

it('escapes customer supplied markup in the detail modal', function () {
    $this->actingAs(User::factory()->create());
    $record = customer::query()->create([
        'nama_customer' => 'Pelanggan Uji',
        'nomor_whatsapp' => '6281234567890',
        'alamat' => '<script>alert("unsafe")</script>',
    ]);

    Livewire::test(ListCustomers::class)
        ->mountTableAction('view', $record)
        ->assertMountedActionModalSee('<script>alert("unsafe")</script>')
        ->assertDontSeeHtml('<script>alert("unsafe")</script>');
});
