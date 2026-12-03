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
        Schema::table('request_pesanan', function (Blueprint $table): void {
            $table->string('status', 32)->default('baru');
            $table->index(['status', 'created_at']);
            $table->index('deadline_kebutuhan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('request_pesanan', function (Blueprint $table): void {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['deadline_kebutuhan']);
            $table->dropColumn('status');
        });
    }
};
