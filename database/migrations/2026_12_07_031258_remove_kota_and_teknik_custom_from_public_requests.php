<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('customer', 'kota')) {
            Schema::table('customer', function (Blueprint $table): void {
                $table->dropColumn('kota');
            });
        }

        Schema::table('request_pesanan', function (Blueprint $table): void {
            $table->dropColumn('teknik_custom');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('request_pesanan', function (Blueprint $table): void {
            $table->string('teknik_custom')->nullable();
        });

        if (! Schema::hasColumn('customer', 'kota')) {
            Schema::table('customer', function (Blueprint $table): void {
                $table->string('kota')->nullable();
            });
        }
    }
};
