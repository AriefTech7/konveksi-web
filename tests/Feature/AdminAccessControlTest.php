<?php

use App\Filament\Pages\FinanceDashboard;
use App\Filament\Pages\Settings;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows the active account into the admin panel and denies deleted accounts', function () {
    $admin = User::factory()->create();
    $deletedAdmin = User::factory()->trashed()->create();
    $panel = Filament::getPanel('admin');

    expect($admin->canAccessPanel($panel))->toBeTrue()
        ->and($deletedAdmin->canAccessPanel($panel))->toBeFalse();

    $this->actingAs($admin)->get('/admin')->assertOk();
    $this->get(FinanceDashboard::getUrl())->assertOk();
    $this->get(Settings::getUrl())->assertOk();

    auth()->logout();
    $this->actingAs($deletedAdmin)->get('/admin')->assertForbidden();
});

it('keeps application debug mode disabled', function () {
    expect(config('app.debug'))->toBeFalse();
});
