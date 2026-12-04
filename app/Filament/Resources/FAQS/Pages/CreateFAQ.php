<?php

namespace App\Filament\Resources\FAQS\Pages;

use App\Filament\Resources\FAQS\FaqResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFAQ extends CreateRecord
{
    protected static string $resource = FaqResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return $this->record->is_published
            ? 'FAQ berhasil dipublikasikan.'
            : 'FAQ berhasil dibuat sebagai draft.';
    }
}
