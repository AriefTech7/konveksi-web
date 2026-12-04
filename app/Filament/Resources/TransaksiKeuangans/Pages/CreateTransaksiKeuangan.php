<?php

namespace App\Filament\Resources\TransaksiKeuangans\Pages;

use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Models\TransaksiKeuangan;
use App\Services\FinanceTransactionService;
use Filament\Resources\Pages\CreateRecord;

class CreateTransaksiKeuangan extends CreateRecord
{
    protected static string $resource = TransaksiKeuanganResource::class;

    protected function handleRecordCreation(array $data): TransaksiKeuangan
    {
        unset($data['order_id']);

        if (($data['jenis'] ?? null) === 'pengeluaran') {
            $data['metode_pembayaran'] = null;
        }

        return app(FinanceTransactionService::class)->create($data, auth()->user());
    }
}
