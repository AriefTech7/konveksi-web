<?php

namespace App\Filament\Resources\Katalogs\Pages;

use App\Filament\Resources\Katalogs\KatalogResource;
use Filament\Resources\Pages\EditRecord;

class EditKatalog extends EditRecord
{
    protected static string $resource = KatalogResource::class;

    protected static ?string $title = 'Ubah Katalog Produk';

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()->label('Simpan'),
            $this->getCancelFormAction()->label('Batal'),
        ];
    }
}
