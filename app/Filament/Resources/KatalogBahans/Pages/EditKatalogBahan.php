<?php

namespace App\Filament\Resources\KatalogBahans\Pages;

use App\Filament\Resources\KatalogBahans\KatalogBahanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKatalogBahan extends EditRecord
{
    protected static string $resource = KatalogBahanResource::class;

    protected static ?string $title = 'Ubah Katalog Bahan';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Hapus'),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Simpan'),
            $this->getCancelFormAction()->label('Batal'),
        ];
    }
}
