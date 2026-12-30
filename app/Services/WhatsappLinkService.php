<?php

namespace App\Services;

use App\Models\whatsapp_settings;

class WhatsappLinkService
{
    public function phoneNumber(): ?string
    {
        $setting = whatsapp_settings::current();

        if (! $setting?->is_active || ! $setting->phone_number) {
            return null;
        }

        return $setting->phone_number;
    }

    public function url(?string $message = null): ?string
    {
        $setting = whatsapp_settings::current();

        if (! $setting?->is_active || ! $setting->phone_number) {
            return null;
        }

        return 'https://wa.me/'.$setting->phone_number.'?text='.urlencode($message ?? $setting->default_message ?? '');
    }
}
