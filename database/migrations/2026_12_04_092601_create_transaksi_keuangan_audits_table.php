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
        Schema::create('transaksi_keuangan_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_keuangan_id')->nullable()
                ->constrained('transaksi_keuangan')->nullOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 16);
            $table->json('sebelum')->nullable();
            $table->json('sesudah')->nullable();
            $table->timestamp('terjadi_pada')->useCurrent();
            $table->timestamps();
            $table->index(['transaksi_keuangan_id', 'terjadi_pada'], 'transaksi_audit_lookup_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_keuangan_audits');
    }
};
