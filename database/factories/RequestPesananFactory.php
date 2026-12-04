<?php

namespace Database\Factories;

use App\Models\RequestPesanan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RequestPesanan>
 */
class RequestPesananFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'jumlah_pesanan' => fake()->numberBetween(14, 200),
            'ukuran_detail' => fake()->sentence(),
            'teknik_custom' => 'Sablon',
            'deskripsi_kebutuhan' => fake()->sentence(),
            'deadline_kebutuhan' => today()->addWeeks(2),
            'status' => 'baru',
        ];
    }

    public function forCustomerAndKatalog(int $customerId, int $katalogId): static
    {
        return $this->state(fn (): array => [
            'customer_id' => $customerId,
            'katalog_id' => $katalogId,
        ]);
    }
}
