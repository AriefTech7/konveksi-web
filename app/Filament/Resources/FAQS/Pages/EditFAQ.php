<?php

namespace App\Filament\Resources\FAQS\Pages;

use App\Filament\Resources\FAQS\FaqResource;
use Filament\Resources\Pages\EditRecord;

class EditFAQ extends EditRecord
{
    protected static string $resource = FaqResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'FAQ berhasil diperbarui.';
    }
}
