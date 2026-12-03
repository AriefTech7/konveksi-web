<?php

use App\Filament\Resources\Customers\Pages\ListCustomers;
use App\Filament\Resources\KatalogBahans\Pages\ListKatalogBahans;
use App\Filament\Resources\Katalogs\Pages\ListKatalogs;
use App\Filament\Resources\Kategoris\Pages\ListKategoris;
use App\Filament\Resources\Portfolios\Pages\ListPortfolios;
use App\Models\customer as Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('groups the create form into clear sections', function (string $page, array $headings) {
    $this->actingAs(User::factory()->create());

    $form = Livewire::test($page)->mountAction('create');

    foreach ($headings as $heading) {
        $form->assertMountedActionModalSee($heading);
    }
})->with([
    'portofolio' => [ListPortfolios::class, ['Informasi Portofolio', 'Foto Portofolio']],
    'pelanggan' => [ListCustomers::class, ['Informasi Pelanggan', 'Alamat Pelanggan']],
    'kategori' => [ListKategoris::class, ['Detail Kategori', 'Gambar Kategori']],
    'produk' => [ListKatalogs::class, ['Informasi Produk', 'Harga dan Produksi', 'Gambar Produk']],
    'bahan' => [ListKatalogBahans::class, ['Informasi Bahan', 'Ketersediaan Bahan', 'Gambar Bahan']],
]);

it('shows the same sections when editing a customer', function () {
    $this->actingAs(User::factory()->create());
    $customer = Customer::create([
        'nama_customer' => 'Budi',
        'nomor_whatsapp' => '081234567890',
    ]);

    Livewire::test(ListCustomers::class)
        ->mountTableAction('edit', $customer)
        ->assertMountedActionModalSee('Informasi Pelanggan')
        ->assertMountedActionModalSee('Alamat Pelanggan');
});
