<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('users')->whereNull('deleted_at')->count() > 1) {
            throw new RuntimeException('Hanya satu akun aktif yang boleh ada sebelum role pengguna dihapus.');
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['role', 'is_admin']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('admin');
            $table->boolean('is_admin')->default(false);
        });
    }
};
