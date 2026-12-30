<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('admin');
            $table->boolean('is_active')->default(true);
            $table->unsignedTinyInteger('owner_guard')
                ->nullable()
                ->virtualAs("CASE WHEN role = 'owner' THEN 1 ELSE NULL END");
            $table->unique('owner_guard', 'users_single_owner_guard');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique('users_single_owner_guard');
            $table->dropColumn(['owner_guard', 'is_active', 'role']);
        });
    }
};
