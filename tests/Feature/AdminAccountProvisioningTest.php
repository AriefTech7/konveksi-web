<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('resets the password of the existing admin without replacing its identity', function () {
    $admin = User::factory()->create(['email' => 'admin@example.test']);
    $originalId = $admin->getKey();
    $password = 'SecureAdminPass123!';

    $this->artisan('app:reset-admin-password', ['email' => $admin->email])
        ->expectsQuestion('Kata sandi baru (minimal 12 karakter)', $password)
        ->expectsQuestion('Ulangi kata sandi baru', $password)
        ->assertExitCode(0);

    expect($admin->fresh()->getKey())->toBe($originalId)
        ->and(Hash::check($password, $admin->fresh()->password))->toBeTrue();
});

it('does not create another account when the requested admin is missing', function () {
    User::factory()->create();

    $this->artisan('app:reset-admin-password', ['email' => 'second@example.test'])
        ->expectsOutput('Akun admin tidak ditemukan.')
        ->assertExitCode(1);

    expect(User::query()->count())->toBe(1);
});

it('does not restore a deleted account through password reset', function () {
    $admin = User::factory()->trashed()->create([
        'email' => 'admin@example.test',
    ]);

    $this->artisan('app:reset-admin-password', ['email' => $admin->email])
        ->expectsOutput('Akun admin tidak ditemukan.')
        ->assertExitCode(1);

    $admin->refresh();

    expect($admin->trashed())->toBeTrue();
});
