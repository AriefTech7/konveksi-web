<?php

namespace Database\Seeders;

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
use App\Models\User;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->where('email', 'seed-demo@konveksi.test')->exists()) {
            $this->command?->info('Data demo sudah ada; tidak ada data yang ditambahkan.');

            return;
        }

        $faker = FakerFactory::create('id_ID');

        DB::transaction(function () use ($faker): void {
            $actor = User::factory()->create([
                'name' => 'Pengguna Data Demo',
                'email' => 'seed-demo@konveksi.test',
                'password' => Str::random(40),
            ]);

            $categories = $this->seedCategories($faker);
            $catalogs = $this->seedCatalogs($faker, $categories);
            $materials = $this->seedMaterials($faker);
            $this->seedPortfolios($faker, $categories);
            $this->seedFaqs($faker);
            $orders = $this->seedRequestsAndOrders($faker, $actor, $catalogs, $materials);
            $this->seedTransactions($faker, $actor, $orders);
        });
    }

    /**
     * @return Collection<int, kategori_produk>
     */
    private function seedCategories(Generator $faker): Collection
    {
        return collect(['Kaos Custom', 'Seragam Kerja', 'Jaket Komunitas'])
            ->map(function (string $name, int $index) use ($faker): kategori_produk {
                return kategori_produk::query()->create([
                    'nama_kategori' => "Demo {$name}",
                    'deskripsi_kategori' => $faker->sentence(),
                    'gambar_kategori' => $this->storeDemoImage('kategori', $index),
                ]);
            });
    }

    /**
     * @param  Collection<int, kategori_produk>  $categories
     * @return Collection<int, katalog>
     */
    private function seedCatalogs(Generator $faker, Collection $categories): Collection
    {
        return collect(range(1, 6))->map(function (int $number) use ($faker, $categories): katalog {
            return katalog::query()->create([
                'kategori_id' => $categories[($number - 1) % $categories->count()]->getKey(),
                'nama_katalog' => "Demo Produk {$number} - ".$faker->randomElement(['Kaos Sablon', 'Kemeja Bordir', 'Jaket Varsity']),
                'harga' => $faker->numberBetween(60, 250) * 1000,
                'deskripsi' => $faker->paragraph(),
                'gambar_katalog' => $this->storeDemoImage('katalog', $number),
                'minimum_order' => $faker->randomElement([12, 24, 36]),
                'estimasi_produk' => $faker->numberBetween(7, 21).' hari kerja',
            ]);
        });
    }

    /**
     * @return Collection<int, katalog_bahan>
     */
    private function seedMaterials(Generator $faker): Collection
    {
        return collect(['Cotton Combed', 'American Drill', 'Lacoste CVC', 'Cotton Fleece', 'Dryfit'])
            ->map(function (string $name, int $index) use ($faker): katalog_bahan {
                return katalog_bahan::query()->create([
                    'nama_bahan' => "Demo {$name}",
                    'kualitas_bahan' => $faker->randomElement(['Premium', 'Standar']),
                    'deskripsi' => $faker->paragraph(),
                    'gambar_bahan' => $this->storeDemoImage('bahan', $index),
                    'status_ketersediaan' => $faker->randomElement(['tersedia', 'tersedia', 'perlu_konfirmasi']),
                ]);
            });
    }

    /**
     * @param  Collection<int, kategori_produk>  $categories
     */
    private function seedPortfolios(Generator $faker, Collection $categories): void
    {
        foreach (range(1, 6) as $number) {
            portfolio::query()->create([
                'kategori_id' => $categories[($number - 1) % $categories->count()]->getKey(),
                'nama_portofolio' => "Demo Proyek Konveksi {$number}",
                'deskripsi_portofolio' => $faker->paragraph(),
                'gambar_portofolio' => $this->storeDemoImage('portofolio', $number),
            ]);
        }
    }

    private function seedFaqs(Generator $faker): void
    {
        foreach (range(1, 8) as $number) {
            Faq::factory()->state([
                'pertanyaan' => 'Demo: '.rtrim($faker->sentence(), '.').'?',
                'jawaban' => '<p>'.$faker->sentence().'</p>',
                'sort_order' => $number,
                'is_published' => $number <= 6,
            ])->create();
        }
    }

    /**
     * @param  Collection<int, katalog>  $catalogs
     * @param  Collection<int, katalog_bahan>  $materials
     * @return Collection<int, Order>
     */
    private function seedRequestsAndOrders(Generator $faker, User $actor, Collection $catalogs, Collection $materials): Collection
    {
        $orders = collect();
        $orderStatuses = ['menunggu_pembayaran', 'produksi', 'produksi', 'selesai', 'draft', 'dibatalkan'];
        $requestStatuses = ['baru', 'baru', 'baru', 'diperiksa', 'diproses', 'selesai'];

        foreach (range(0, 11) as $index) {
            $customer = customer::query()->create([
                'nama_customer' => 'Demo '.$faker->name(),
                'nomor_whatsapp' => '628'.$faker->unique()->numerify('##########'),
                'alamat' => $faker->address(),
            ]);
            $catalog = $catalogs[$index % $catalogs->count()];
            $material = $materials[$index % $materials->count()];
            $request = RequestPesanan::factory()
                ->forCustomerAndKatalog($customer->getKey(), $catalog->getKey())
                ->create([
                    'bahan_id' => $material->getKey(),
                    'status' => $index < 6 ? 'dikonversi' : $requestStatuses[$index - 6],
                    'deadline_kebutuhan' => today()->addDays($faker->numberBetween(3, 25)),
                ]);

            if ($index >= 6) {
                continue;
            }

            $orders->push(Order::query()->create([
                'request_id' => $request->getKey(),
                'nomor_order' => 'DEMO-'.now()->format('Y').'-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'status' => $orderStatuses[$index],
                'total_harga' => (int) ($catalog->harga * $request->jumlah_pesanan),
                'deadline_produksi' => today()->addDays([2, 5, 10, 14, 21, 4][$index]),
                'katalog_id' => $catalog->getKey(),
                'bahan_id' => $material->getKey(),
                'jumlah_pesanan' => $request->jumlah_pesanan,
                'ukuran_detail' => $request->ukuran_detail,
                'teknik_custom' => $request->teknik_custom,
                'deskripsi_kebutuhan' => $request->deskripsi_kebutuhan,
                'created_by' => $actor->getKey(),
            ]));
        }

        return $orders;
    }

    /**
     * @param  Collection<int, Order>  $orders
     */
    private function seedTransactions(Generator $faker, User $actor, Collection $orders): void
    {
        $paymentCategory = KategoriKeuangan::query()->create(['nama' => 'Demo Pembayaran Order', 'jenis' => 'pemasukan', 'aktif' => true]);
        $incomeCategory = KategoriKeuangan::query()->create(['nama' => 'Demo Pemasukan Lain', 'jenis' => 'pemasukan', 'aktif' => true]);
        $expenseCategory = KategoriKeuangan::query()->create(['nama' => 'Demo Operasional', 'jenis' => 'pengeluaran', 'aktif' => true]);

        foreach ($orders->take(4) as $order) {
            TransaksiKeuangan::query()->create([
                'jenis' => 'pemasukan',
                'kategori_keuangan_id' => $paymentCategory->getKey(),
                'nominal' => intdiv($order->total_harga, 2),
                'tanggal_transaksi' => today()->subDays($faker->numberBetween(0, 14)),
                'order_id' => $order->getKey(),
                'metode_pembayaran' => $faker->randomElement(['transfer', 'tunai']),
                'referensi' => 'DEMO-BAYAR-'.$order->getKey(),
                'deskripsi' => 'Pembayaran awal order demo',
                'created_by' => $actor->getKey(),
            ]);
        }

        foreach (range(1, 6) as $number) {
            $isIncome = $number <= 2;
            TransaksiKeuangan::query()->create([
                'jenis' => $isIncome ? 'pemasukan' : 'pengeluaran',
                'kategori_keuangan_id' => $isIncome ? $incomeCategory->getKey() : $expenseCategory->getKey(),
                'nominal' => $faker->numberBetween(100, 1500) * 1000,
                'tanggal_transaksi' => today()->subDays($faker->numberBetween(0, 20)),
                'metode_pembayaran' => $faker->randomElement(['transfer', 'tunai']),
                'referensi' => "DEMO-TRANSAKSI-{$number}",
                'deskripsi' => $faker->sentence(),
                'created_by' => $actor->getKey(),
            ]);
        }
    }

    private function storeDemoImage(string $directory, int $number): string
    {
        $path = "{$directory}/demo-seed/{$number}.svg";
        $colors = ['#0369a1', '#7c3aed', '#059669', '#b45309'];
        $color = $colors[$number % count($colors)];
        $image = <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
                <rect width="800" height="500" fill="{$color}"/>
                <circle cx="400" cy="215" r="115" fill="#ffffff" opacity=".12"/>
                <text x="400" y="230" fill="#ffffff" text-anchor="middle" font-family="sans-serif" font-size="46" font-weight="bold">KONVEKSI</text>
                <text x="400" y="300" fill="#ffffff" text-anchor="middle" font-family="sans-serif" font-size="32">DATA DEMO</text>
            </svg>
            SVG;

        Storage::disk('public')->put($path, $image);

        return $path;
    }
}
