<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriKeuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('kategori_keuangan')->upsert([
            ['nama' => 'Pembayaran Order', 'jenis' => 'pemasukan', 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Pemasukan Lain', 'jenis' => 'pemasukan', 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Bahan Baku', 'jenis' => 'pengeluaran', 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Operasional', 'jenis' => 'pengeluaran', 'aktif' => true, 'created_at' => $now, 'updated_at' => $now],
        ], ['nama', 'jenis'], ['aktif', 'updated_at']);
    }
}
