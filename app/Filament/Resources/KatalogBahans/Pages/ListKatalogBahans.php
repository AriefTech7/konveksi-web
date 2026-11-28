<?php

namespace App\Filament\Resources\KatalogBahans\Pages;

use App\Filament\Resources\KatalogBahans\KatalogBahanResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKatalogBahans extends ListRecords
{
    protected static string $resource = KatalogBahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Katalog Bahan')
                ->modalHeading('Tambah Katalog Bahan')
                ->modal()
                ->modalSubmitAction(

                    fn (Action $action) => $action
                        ->label('Tambah Katalog Bahan')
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
