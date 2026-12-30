<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'owner')->update(['role' => 'admin']);

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique('users_single_owner_guard');
            $table->dropColumn('owner_guard');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedTinyInteger('owner_guard')
                ->nullable()
                ->virtualAs("CASE WHEN role = 'owner' THEN 1 ELSE NULL END");
            $table->unique('owner_guard', 'users_single_owner_guard');
        });
    }
};
