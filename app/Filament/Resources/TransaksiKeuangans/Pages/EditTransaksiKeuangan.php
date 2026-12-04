<?php

namespace App\Filament\Resources\TransaksiKeuangans\Pages;

use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Services\FinanceTransactionService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditTransaksiKeuangan extends EditRecord
{
    protected static string $resource = TransaksiKeuanganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if (($data['jenis'] ?? null) === 'pengeluaran') {
            $data['order_id'] = null;
            $data['metode_pembayaran'] = null;
            $data['referensi'] = null;
        }

        return app(FinanceTransactionService::class)->update($record, $data, auth()->user());
    }
}
