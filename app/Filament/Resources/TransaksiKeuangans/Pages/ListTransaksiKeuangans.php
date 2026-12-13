<?php

namespace App\Filament\Resources\TransaksiKeuangans\Pages;

use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Models\TransaksiKeuangan;
use App\Services\FinanceTransactionService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTransaksiKeuangans extends ListRecords
{
    protected static string $resource = TransaksiKeuanganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Transaksi')
                ->using(fn (array $data): TransaksiKeuangan => app(FinanceTransactionService::class)->create($data, auth()->user()))
                ->modal()
                ->modalHeading(false)
                ->modalSubmitAction(

                    fn (Action $action) => $action
                        ->label('Buat transaksi')
                        ->icon('heroicon-o-check')
                        ->color('success')
                )
                ->modalCancelAction(
                    fn (Action $action) => $action
                        ->label('Batal')
                        ->color('danger')
                )
                ->createAnother(false),
        ];
    }
}
