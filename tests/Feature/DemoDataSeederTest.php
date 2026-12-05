<?php

use App\Models\customer;
use App\Models\Faq;
use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\kategori_produk;
use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\portfolio;
use App\Models\RequestPesanan;
use App\Models\TransaksiKeuangan;
use App\Models\TransaksiKeuanganAudit;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('seeds linked demo data across the application without changing whatsapp settings', function () {
    Storage::fake('public');
    DB::table('whatsapp_settings')->insert([
        'phone_number' => '628123456789',
        'display_name' => 'Nomor Asli',
        'default_message' => 'Pesan asli',
    ]);
    $existingCustomer = customer::query()->create([
        'nama_customer' => 'Pelanggan Asli',
        'nomor_whatsapp' => '628987654321',
    ]);

    $this->seed(DemoDataSeeder::class);

    expect(kategori_produk::query()->count())->toBe(3)
        ->and(katalog::query()->count())->toBe(6)
        ->and(katalog_bahan::query()->count())->toBe(5)
        ->and(customer::query()->count())->toBe(13)
        ->and(portfolio::query()->count())->toBe(6)
        ->and(Faq::query()->count())->toBe(8)
        ->and(Faq::published()->count())->toBe(6)
        ->and(RequestPesanan::query()->count())->toBe(12)
        ->and(RequestPesanan::query()->where('status', 'baru')->count())->toBe(3)
        ->and(Order::query()->count())->toBe(6)
        ->and(Order::dueSoon()->count())->toBe(2)
        ->and(KategoriKeuangan::query()->count())->toBe(3)
        ->and(TransaksiKeuangan::query()->count())->toBe(10)
        ->and(TransaksiKeuanganAudit::query()->count())->toBe(10);
    expect($existingCustomer->fresh()->nama_customer)->toBe('Pelanggan Asli');
    expect(DB::table('whatsapp_settings')->first()->display_name)->toBe('Nomor Asli');
    expect(User::query()->where('email', 'seed-demo@konveksi.test')->exists())->toBeTrue();

    Storage::disk('public')->assertExists(portfolio::query()->firstOrFail()->gambar_portofolio);
    Storage::disk('public')->assertExists(katalog::query()->firstOrFail()->gambar_katalog);
});

it('does not duplicate demo records when the seeder is run again', function () {
    Storage::fake('public');

    $this->seed(DemoDataSeeder::class);
    $this->seed(DemoDataSeeder::class);

    expect(Order::query()->count())->toBe(6)
        ->and(RequestPesanan::query()->count())->toBe(12)
        ->and(User::query()->where('email', 'seed-demo@konveksi.test')->count())->toBe(1);
});
