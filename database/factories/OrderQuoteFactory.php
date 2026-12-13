<?php

namespace Database\Factories;

use App\Models\OrderQuote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderQuote>
 */
class OrderQuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'version' => 1,
            'status' => 'pending',
            'snapshot' => [
                'product_name' => 'Kaos Custom',
                'material_name' => 'Cotton Combed',
                'jumlah_pesanan' => 24,
                'ukuran' => ['M' => 12, 'L' => 12],
                'deskripsi_kebutuhan' => 'Logo depan sesuai kesepakatan.',
                'deadline_produksi' => today()->addWeeks(2)->toDateString(),
            ],
            'total_harga' => 1000000,
            'expires_at' => now()->addDays(7),
            'created_by' => User::factory(),
            'revision_reason' => 'Penawaran awal',
        ];
    }
}
