<?php

use App\Filament\Pages\Settings;
use App\Models\whatsapp_settings as WhatsappSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

it('normalizes supported Indonesian WhatsApp number formats', function (string $input, string $expected) {
    expect(WhatsappSetting::normalizePhoneNumber($input))->toBe($expected);
})->with([
    'local number with zero' => ['0812-3456-7890', '6281234567890'],
    'local number without zero' => ['812 3456 7890', '6281234567890'],
    'international number' => ['+62 812-3456-7890', '6281234567890'],
]);

it('stores updates in a single settings record', function () {
    Livewire::test(Settings::class)
        ->fillForm([
            'display_name' => 'WhatsApp Penjualan',
            'phone_number' => '0812-3456-7890',
            'default_message' => 'Halo',
            'is_active' => true,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    Livewire::test(Settings::class)
        ->fillForm([
            'display_name' => 'WhatsApp Utama',
            'phone_number' => '812 9999 8888',
            'default_message' => 'Halo, saya ingin bertanya.',
            'is_active' => false,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(WhatsappSetting::query()->count())->toBe(1);

    assertDatabaseHas(WhatsappSetting::class, [
        'setting_key' => WhatsappSetting::SETTING_KEY,
        'display_name' => 'WhatsApp Utama',
        'phone_number' => '6281299998888',
        'default_message' => 'Halo, saya ingin bertanya.',
        'is_active' => false,
    ]);
});

it('rejects a non-Indonesian WhatsApp number', function () {
    Livewire::test(Settings::class)
        ->fillForm([
            'display_name' => 'WhatsApp Utama',
            'phone_number' => '+1 202-555-0123',
            'default_message' => null,
            'is_active' => true,
        ])
        ->call('save')
        ->assertHasFormErrors(['phone_number']);

    expect(WhatsappSetting::query()->count())->toBe(0);
});
