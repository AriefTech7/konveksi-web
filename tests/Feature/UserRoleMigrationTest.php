<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

function legacyUserRoleMigration(): Migration
{
    return require database_path('migrations/2026_12_30_112816_remove_legacy_user_roles_from_users_table.php');
}

it('removes legacy role columns from an empty user table', function () {
    $migration = legacyUserRoleMigration();
    $migration->down();
    $migration->up();

    expect(Schema::hasColumn('users', 'role'))->toBeFalse()
        ->and(Schema::hasColumn('users', 'is_admin'))->toBeFalse();
});

it('preserves the existing account identity when legacy role columns are removed', function () {
    $admin = User::factory()->create(['email' => 'admin@admin.com']);
    $migration = legacyUserRoleMigration();
    $migration->down();
    $migration->up();

    expect(User::query()->sole()->getKey())->toBe($admin->getKey())
        ->and(User::query()->sole()->email)->toBe($admin->email);
});

it('refuses to grant admin access to multiple active accounts', function () {
    User::factory()->count(2)->create();
    $migration = legacyUserRoleMigration();
    $migration->down();

    expect(fn () => $migration->up())
        ->toThrow(RuntimeException::class, 'Hanya satu akun aktif yang boleh ada sebelum role pengguna dihapus.');

    expect(Schema::hasColumn('users', 'role'))->toBeTrue();
});
