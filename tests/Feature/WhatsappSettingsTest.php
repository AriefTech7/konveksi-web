<?php

use App\Filament\Pages\Settings;
use App\Models\User;
use App\Models\whatsapp_settings as WhatsappSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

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

it('hides the WhatsApp button on the public website when settings have not been saved', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Konsultasi via WhatsApp')
        ->assertDontSee('https://wa.me/', false);
});

it('shows the saved number and encoded default message on the public website', function () {
    Livewire::test(Settings::class)
        ->fillForm([
            'display_name' => 'WhatsApp Penjualan',
            'phone_number' => '0812-3456-7890',
            'default_message' => 'Halo, saya ingin pesan & bertanya.',
            'is_active' => true,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Konsultasi via WhatsApp')
        ->assertSee('https://wa.me/6281234567890?text=Halo%2C+saya+ingin+pesan+%26+bertanya.');
});

it('uses a separate tracking request message that asks for the customer and order reference', function () {
    WhatsappSetting::updateCurrent([
        'display_name' => 'WhatsApp Penjualan',
        'phone_number' => '6281234567890',
        'default_message' => 'Halo, saya ingin berkonsultasi.',
        'is_active' => true,
    ]);
    $trackingMessage = "Halo Comos Project, saya ingin meminta tautan tracking pesanan saya.\n"
        ."Nama pemesan: [isi nama]\n"
        .'Nomor order (ORD-...) atau referensi permintaan (REQ-...): [isi nomor]';

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Minta tautan tracking')
        ->assertSee('https://wa.me/6281234567890?text='.urlencode($trackingMessage))
        ->assertSee('https://wa.me/6281234567890?text=Halo%2C+saya+ingin+berkonsultasi.');
});

it('hides the public WhatsApp button when the setting is inactive', function () {
    WhatsappSetting::updateCurrent([
        'display_name' => 'WhatsApp Penjualan',
        'phone_number' => '6281234567890',
        'default_message' => 'Halo',
        'is_active' => false,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Konsultasi via WhatsApp')
        ->assertDontSee('Minta tautan tracking')
        ->assertDontSee('https://wa.me/', false);
});

it('updates the public WhatsApp link after the admin changes the settings', function () {
    WhatsappSetting::updateCurrent([
        'display_name' => 'WhatsApp Lama',
        'phone_number' => '6281234567890',
        'default_message' => 'Pesan lama',
        'is_active' => true,
    ]);

    Livewire::test(Settings::class)
        ->fillForm([
            'display_name' => 'WhatsApp Baru',
            'phone_number' => '0899-8888-7777',
            'default_message' => 'Pesan baru',
            'is_active' => true,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('https://wa.me/6289988887777?text=Pesan+baru')
        ->assertDontSee('https://wa.me/6281234567890', false);
});

it('does not show a WhatsApp link on public pages without saved settings', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertDontSee('https://wa.me/', false);
})->with([
    'bahan' => 'bahan',
    'portofolio' => 'portofolio',
]);

it('does not show a WhatsApp link on public pages when the setting is inactive', function (string $routeName) {
    WhatsappSetting::updateCurrent([
        'display_name' => 'WhatsApp Penjualan',
        'phone_number' => '6281234567890',
        'default_message' => 'Halo',
        'is_active' => false,
    ]);

    $this->get(route($routeName))
        ->assertOk()
        ->assertDontSee('https://wa.me/', false);
})->with([
    'bahan' => 'bahan',
    'portofolio' => 'portofolio',
]);

it('uses the current WhatsApp number with a page-specific message', function (string $routeName, string $expectedUrl) {
    WhatsappSetting::updateCurrent([
        'display_name' => 'WhatsApp Lama',
        'phone_number' => '6281234567890',
        'default_message' => 'Pesan umum',
        'is_active' => true,
    ]);

    WhatsappSetting::updateCurrent([
        'display_name' => 'WhatsApp Baru',
        'phone_number' => '6289988887777',
        'default_message' => 'Pesan umum',
        'is_active' => true,
    ]);

    $this->get(route($routeName))
        ->assertOk()
        ->assertSee($expectedUrl)
        ->assertDontSee('https://wa.me/6281234567890', false);
})->with([
    'bahan' => ['bahan', 'https://wa.me/6289988887777?text=Halo+Comos+Project%2C+saya+ingin+konsultasi+pemilihan+jenis+bahan+kain+untuk+produksi.'],
    'portofolio' => ['portofolio', 'https://wa.me/6289988887777?text=Halo+Comos+Project%2C+saya+ingin+konsultasi+pembuatan+seragam+custom.'],
]);
