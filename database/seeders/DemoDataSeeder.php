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
    private const CATEGORY_CONTENT = [
        0 => ['name' => 'Kaos Custom', 'description' => 'Untuk komunitas, acara, dan kebutuhan promosi. Pilihan bahan, sablon, serta ukuran dibahas sesuai kebutuhan.'],
        1 => ['name' => 'Seragam Kerja', 'description' => 'Pilihan kemeja kerja dan seragam lapangan. Model, bahan, bordir, dan detail dapat dibahas sebelum penawaran.'],
        2 => ['name' => 'Jaket Komunitas', 'description' => 'Jaket custom untuk komunitas dan acara. Warna, bahan, serta detail desain dikonfirmasi sebelum produksi.'],
    ];

    private const PRODUCT_CONTENT = [
        1 => ['name' => 'Kaos Combed 30s Sablon', 'description' => 'Inspirasi kaos custom dengan pilihan bahan dan teknik cetak yang dapat disesuaikan. Detail akhir dikonfirmasi sebelum penawaran.'],
        2 => ['name' => 'Kaos Combed 24s Polos', 'description' => 'Pilihan kaos polos untuk komunitas dan acara. Warna, ukuran, serta jumlah dibahas saat konsultasi.'],
        3 => ['name' => 'Kemeja PDL American Drill', 'description' => 'Inspirasi seragam lapangan dengan detail saku dan bordir sesuai desain yang disepakati.'],
        4 => ['name' => 'Kemeja PDH Bordir', 'description' => 'Pilihan kemeja kerja yang dapat disesuaikan dengan warna, ukuran, dan identitas instansi.'],
        5 => ['name' => 'Polo Shirt Lacoste CVC', 'description' => 'Polo shirt untuk komunitas atau kebutuhan kerja. Warna, ukuran, dan detail bordir dikonfirmasi saat konsultasi.'],
        6 => ['name' => 'Jaket Varsity Custom', 'description' => 'Jaket komunitas dengan pilihan kombinasi warna dan detail desain sesuai kebutuhan pemesan.'],
    ];

    private const MATERIAL_CONTENT = [
        0 => ['name' => 'Cotton Combed 30s', 'quality' => 'Katun ringan', 'description' => 'Karakter kain ringan dan lembut untuk kaos harian atau acara. Warna dan ketersediaan stok dikonfirmasi sebelum penawaran.'],
        1 => ['name' => 'American Drill', 'quality' => 'Twill', 'description' => 'Kain tenun twill yang umum dipilih untuk kemeja kerja dan seragam lapangan. Warna serta stok dikonfirmasi sebelum penawaran.'],
        2 => ['name' => 'Lacoste CVC Pique', 'quality' => 'Pique CVC', 'description' => 'Tekstur pique untuk polo shirt. Komposisi, warna, dan ketersediaan dikonfirmasi sesuai kebutuhan pesanan.'],
        3 => ['name' => 'Cotton Fleece', 'quality' => 'Fleece', 'description' => 'Bahan bertekstur lembut untuk hoodie atau jaket. Ketebalan dan warna dikonfirmasi sebelum penawaran.'],
        4 => ['name' => 'Dryfit', 'quality' => 'Polyester', 'description' => 'Bahan ringan yang sering dipilih untuk jersey dan pakaian olahraga. Jenis rajut, warna, dan stok perlu dikonfirmasi.'],
    ];

    private const PORTFOLIO_CONTENT = [
        1 => ['name' => 'Kaos Komunitas', 'category' => 0],
        2 => ['name' => 'Kemeja PDL', 'category' => 1],
        3 => ['name' => 'Jaket Varsity', 'category' => 2],
        4 => ['name' => 'Polo Shirt Custom', 'category' => 0],
        5 => ['name' => 'Kemeja PDH', 'category' => 1],
        6 => ['name' => 'Jaket Komunitas', 'category' => 2],
    ];

    private const FAQ_CONTENT = [
        1 => ['question' => 'Produk apa saja yang dapat dipesan?', 'answer' => 'Kami menerima permintaan kaos, kemeja, polo shirt, jaket, dan seragam custom. Kirim detail kebutuhan agar tim dapat membantu menyusun spesifikasi.'],
        2 => ['question' => 'Apakah saya bisa memilih bahan dan ukuran?', 'answer' => 'Bisa. Pilihan bahan, warna, dan ukuran dibahas saat konsultasi, lalu dicantumkan kembali pada penawaran untuk diperiksa sebelum disetujui.'],
        3 => ['question' => 'Berapa jumlah minimum pemesanan?', 'answer' => 'Jumlah minimum bergantung pada jenis produk dan proses yang dipilih. Tim kami akan mengonfirmasikan jumlah yang sesuai setelah menerima detail permintaan.'],
        4 => ['question' => 'Berapa lama waktu produksinya?', 'answer' => 'Estimasi waktu ditentukan setelah spesifikasi, jumlah, bahan, dan desain disepakati. Estimasi akan dicantumkan pada penawaran.'],
        5 => ['question' => 'Bagaimana cara memulai pemesanan?', 'answer' => 'Kirim permintaan melalui formulir dengan detail produk, jumlah, ukuran, dan tenggat yang diharapkan. Permintaan tersebut belum menjadi order sampai penawaran disetujui.'],
        6 => ['question' => 'Bagaimana ketentuan pembayaran?', 'answer' => 'Rincian pembayaran dicantumkan pada penawaran. Untuk pesanan yang disetujui, produksi dimulai setelah pembayaran awal sesuai kesepakatan terverifikasi.'],
        7 => ['question' => 'Apakah melayani pemesanan luar kota?', 'answer' => 'Konsultasi dapat dilakukan secara online. Alamat tujuan dan pilihan pengiriman dibahas sebelum pesanan dikonfirmasi.'],
        8 => ['question' => 'Bagaimana cara melacak pesanan?', 'answer' => 'Setelah order dikonfirmasi, minta tautan tracking pribadi kepada tim kami. Tautan tersebut menampilkan progres untuk pesanan terkait.'],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $actor = $this->demoActor();

            if (Order::query()->where('nomor_order', 'like', 'DEMO-%')->exists()) {
                $this->refreshExistingPublicContent();
                $this->command?->info('Konten contoh publik diperbarui; data operasional tetap dipertahankan.');

                return;
            }

            $faker = FakerFactory::create('id_ID');
            $categories = $this->seedCategories();
            $catalogs = $this->seedCatalogs($faker, $categories);
            $materials = $this->seedMaterials();
            $this->seedPortfolios($categories);
            $this->seedFaqs();
            $this->refreshExistingPublicContent();
            $orders = $this->seedRequestsAndOrders($faker, $actor, $catalogs, $materials);
            $this->seedTransactions($faker, $actor, $orders);
        });
    }

    private function demoActor(): User
    {
        $activeUsers = User::query()->limit(2)->get();

        if ($activeUsers->count() > 1) {
            throw new \RuntimeException('Seeder demo memerlukan tepat satu akun aktif.');
        }

        if ($activeUsers->first() instanceof User) {
            return $activeUsers->first();
        }

        if (User::withTrashed()->exists()) {
            throw new \RuntimeException('Akun yang dihapus tidak dapat dipakai sebagai admin demo.');
        }

        return User::query()->create([
            'name' => 'Admin Demo',
            'email' => 'admin@admin.com',
            'password' => Str::random(40),
        ]);
    }

    private function seedCategories(): Collection
    {
        return collect(self::CATEGORY_CONTENT)
            ->map(function (array $content, int $index): kategori_produk {
                return kategori_produk::query()->firstOrCreate([
                    'nama_kategori' => $content['name'],
                ], [
                    'deskripsi_kategori' => $content['description'],
                    'gambar_kategori' => $this->storeDemoImage('kategori', $index),
                ]);
            });
    }

    private function seedCatalogs(Generator $faker, Collection $categories): Collection
    {
        return collect(self::PRODUCT_CONTENT)->map(function (array $content, int $number) use ($faker, $categories): katalog {
            return katalog::query()->firstOrCreate([
                'nama_katalog' => $content['name'],
            ], [
                'kategori_id' => $categories[($number - 1) % $categories->count()]->getKey(),
                'harga' => $faker->numberBetween(60, 250) * 1000,
                'deskripsi' => $content['description'],
                'gambar_katalog' => $this->storeDemoImage('katalog', $number),
                'minimum_order' => $faker->randomElement([12, 24, 36]),
                'estimasi_produk' => $faker->numberBetween(7, 21).' hari kerja',
            ]);
        })->values();
    }

    private function seedMaterials(): Collection
    {
        return collect(self::MATERIAL_CONTENT)
            ->map(function (array $content, int $index): katalog_bahan {
                return katalog_bahan::query()->firstOrCreate([
                    'nama_bahan' => $content['name'],
                ], [
                    'kualitas_bahan' => $content['quality'],
                    'deskripsi' => $content['description'],
                    'gambar_bahan' => $this->storeDemoImage('bahan', $index),
                    'status_ketersediaan' => 'perlu_konfirmasi',
                ]);
            });
    }

    private function seedPortfolios(Collection $categories): void
    {
        foreach (self::PORTFOLIO_CONTENT as $number => $content) {
            portfolio::query()->firstOrCreate([
                'nama_portofolio' => $content['name'],
            ], [
                'kategori_id' => $categories[$content['category']]->getKey(),
                'deskripsi_portofolio' => 'Ilustrasi jenis produk untuk referensi. Hasil akhir disesuaikan dengan desain, bahan, warna, dan jumlah pesanan.',
                'gambar_portofolio' => $this->storeDemoImage('portofolio', $number),
            ]);
        }
    }

    private function seedFaqs(): void
    {
        foreach (self::FAQ_CONTENT as $number => $content) {
            Faq::query()->firstOrCreate([
                'pertanyaan' => $content['question'],
            ], [
                'jawaban' => '<p>'.$content['answer'].'</p>',
                'sort_order' => $number,
                'is_published' => $number <= 6,
            ]);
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
        $customers = customer::query()
            ->where('nama_customer', 'like', 'Demo %')
            ->orderBy('customer_id')
            ->get();

        foreach (range(0, 11) as $index) {
            $customer = $customers->get($index) ?? customer::query()->create([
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
        $paymentCategory = KategoriKeuangan::query()->firstOrCreate(['nama' => 'Demo Pembayaran Order', 'jenis' => 'pemasukan'], ['aktif' => true]);
        $incomeCategory = KategoriKeuangan::query()->firstOrCreate(['nama' => 'Demo Pemasukan Lain', 'jenis' => 'pemasukan'], ['aktif' => true]);
        $expenseCategory = KategoriKeuangan::query()->firstOrCreate(['nama' => 'Demo Operasional', 'jenis' => 'pengeluaran'], ['aktif' => true]);

        foreach ($orders->take(4) as $order) {
            $transaction = new TransaksiKeuangan([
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
            $transaction->auditActorId = $actor->getKey();
            $transaction->save();
        }

        foreach (range(1, 6) as $number) {
            $isIncome = $number <= 2;
            $transaction = new TransaksiKeuangan([
                'jenis' => $isIncome ? 'pemasukan' : 'pengeluaran',
                'kategori_keuangan_id' => $isIncome ? $incomeCategory->getKey() : $expenseCategory->getKey(),
                'nominal' => $faker->numberBetween(100, 1500) * 1000,
                'tanggal_transaksi' => today()->subDays($faker->numberBetween(0, 20)),
                'metode_pembayaran' => $faker->randomElement(['transfer', 'tunai']),
                'referensi' => "DEMO-TRANSAKSI-{$number}",
                'deskripsi' => $faker->sentence(),
                'created_by' => $actor->getKey(),
            ]);
            $transaction->auditActorId = $actor->getKey();
            $transaction->save();
        }
    }

    private function refreshExistingPublicContent(): void
    {
        DB::transaction(function (): void {
            foreach (kategori_produk::query()->where('gambar_kategori', 'like', 'kategori/demo-seed/%')->get() as $category) {
                $index = $this->demoImageNumber($category->gambar_kategori);
                $content = $index === null ? null : (self::CATEGORY_CONTENT[$index] ?? null);

                if ($content === null) {
                    continue;
                }

                $category->forceFill([
                    'nama_kategori' => $content['name'],
                    'deskripsi_kategori' => $content['description'],
                ])->save();
                $this->storeDemoImage('kategori', $index);
            }

            foreach (katalog::query()->where('gambar_katalog', 'like', 'katalog/demo-seed/%')->get() as $product) {
                $number = $this->demoImageNumber($product->gambar_katalog);
                $content = $number === null ? null : (self::PRODUCT_CONTENT[$number] ?? null);

                if ($content === null) {
                    continue;
                }

                $product->forceFill([
                    'nama_katalog' => $content['name'],
                    'deskripsi' => $content['description'],
                ])->save();
                $this->storeDemoImage('katalog', $number);
            }

            foreach (katalog_bahan::query()->where('gambar_bahan', 'like', 'bahan/demo-seed/%')->get() as $material) {
                $index = $this->demoImageNumber($material->gambar_bahan);
                $content = $index === null ? null : (self::MATERIAL_CONTENT[$index] ?? null);

                if ($content === null) {
                    continue;
                }

                $material->forceFill([
                    'nama_bahan' => $content['name'],
                    'kualitas_bahan' => $content['quality'],
                    'deskripsi' => $content['description'],
                    'status_ketersediaan' => 'perlu_konfirmasi',
                ])->save();
                $this->storeDemoImage('bahan', $index);
            }

            foreach (portfolio::query()->where('gambar_portofolio', 'like', 'portofolio/demo-seed/%')->get() as $portfolio) {
                $number = $this->demoImageNumber($portfolio->gambar_portofolio);
                $content = $number === null ? null : (self::PORTFOLIO_CONTENT[$number] ?? null);

                if ($content === null) {
                    continue;
                }

                $portfolio->forceFill([
                    'nama_portofolio' => $content['name'],
                    'deskripsi_portofolio' => 'Ilustrasi jenis produk untuk referensi. Hasil akhir disesuaikan dengan desain, bahan, warna, dan jumlah pesanan.',
                ])->save();
                $this->storeDemoImage('portofolio', $number);
            }

            foreach (Faq::query()->where('pertanyaan', 'like', 'Demo:%')->get() as $faq) {
                $content = self::FAQ_CONTENT[(int) $faq->sort_order] ?? null;

                if ($content === null) {
                    continue;
                }

                $faq->forceFill([
                    'pertanyaan' => $content['question'],
                    'jawaban' => '<p>'.$content['answer'].'</p>',
                    'is_published' => (int) $faq->sort_order <= 6,
                ])->save();
            }
        });
    }

    private function demoImageNumber(string $path): ?int
    {
        if (preg_match('/\/(\d+)\.svg$/', $path, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    private function storeDemoImage(string $directory, int $number): string
    {
        $path = "{$directory}/demo-seed/{$number}.svg";
        $colors = ['#0E7490', '#155E75', '#334155', '#7C3AED'];
        $color = $colors[$number % count($colors)];
        $label = match ($directory) {
            'kategori' => self::CATEGORY_CONTENT[$number]['name'] ?? 'Produk Custom',
            'katalog' => self::PRODUCT_CONTENT[$number]['name'] ?? 'Produk Custom',
            'bahan' => self::MATERIAL_CONTENT[$number]['name'] ?? 'Bahan Kain',
            'portofolio' => self::PORTFOLIO_CONTENT[$number]['name'] ?? 'Produk Custom',
            default => 'Produk Custom',
        };
        $label = htmlspecialchars(mb_strtoupper($label), ENT_QUOTES | ENT_XML1, 'UTF-8');
        $image = <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
                <defs>
                    <linearGradient id="background" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="{$color}"/>
                        <stop offset="1" stop-color="#172554"/>
                    </linearGradient>
                    <pattern id="texture" width="24" height="24" patternUnits="userSpaceOnUse" patternTransform="rotate(35)">
                        <path d="M0 0V24" stroke="#ffffff" stroke-opacity=".08" stroke-width="5"/>
                    </pattern>
                </defs>
                <rect width="800" height="500" fill="url(#background)"/>
                <rect width="800" height="500" fill="url(#texture)"/>
                <circle cx="400" cy="215" r="164" fill="#ffffff" fill-opacity=".08"/>
                <path d="M326 107 250 140l-76 74 57 49 46-34v154h246V229l46 34 57-49-76-74-76-33c-15 31-42 48-74 48s-59-17-74-48Z" fill="#f8fafc"/>
                <path d="M326 107c15 31 42 48 74 48s59-17 74-48M277 229l-46 34m292-34 46 34" fill="none" stroke="#cbd5e1" stroke-width="8" stroke-linecap="round"/>
                <text x="56" y="58" fill="#ffffff" fill-opacity=".8" font-family="sans-serif" font-size="19" font-weight="700" letter-spacing="3">COMOS PROJECT</text>
                <rect x="48" y="398" width="704" height="70" rx="18" fill="#0f172a" fill-opacity=".78"/>
                <text x="72" y="428" fill="#ffffff" font-family="sans-serif" font-size="23" font-weight="700" letter-spacing="1">{$label}</text>
                <text x="72" y="452" fill="#bae6fd" font-family="sans-serif" font-size="13" font-weight="600" letter-spacing="2">ILUSTRASI PRODUK · BUKAN FOTO PESANAN</text>
            </svg>
            SVG;

        Storage::disk('public')->put($path, $image);

        return $path;
    }
}
