<?php

namespace Database\Seeders;

use App\Models\customer;
use App\Models\katalog;
use App\Models\RequestPesanan;
use Illuminate\Database\Seeder;

class RequestPesananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerId = customer::query()->value('customer_id');
        $katalogId = katalog::query()->value('katalog_id');

        if ($customerId !== null && $katalogId !== null) {
            RequestPesanan::factory()->forCustomerAndKatalog($customerId, $katalogId)->count(3)->create();
        }
    }
}
