<?php
namespace App\Filament\Resources\KategoriKeuangans\Pages;

use App\Filament\Resources\KategoriKeuangans\KategoriKeuanganResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;

class ListKategoriKeuangans extends ListRecords
{
    protected static string $resource = KategoriKeuanganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Kategori')
                ->modal()
                ->modalHeading(false)
                ->modalSubmitAction(

                    fn(Action $action) => $action
                        ->label('Buat Kategori')
                        ->icon('heroicon-o-check')
                        ->color('success')
                )
                ->modalCancelAction(
                    fn(Action $action) => $action
                        ->label('Batal')
                        ->color('danger')
                )
                ->createAnother(false),
        ];
    }
}
