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
        Schema::create('transaksi_keuangan', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 16);
            $table->foreignId('kategori_keuangan_id')->constrained('kategori_keuangan')->restrictOnDelete();
            $table->unsignedBigInteger('nominal');
            $table->date('tanggal_transaksi');
            $table->foreignId('order_id')->nullable()->constrained('orders', 'order_id')->restrictOnDelete();
            $table->string('metode_pembayaran', 32)->nullable();
            $table->string('referensi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->index(['tanggal_transaksi', 'jenis']);
            $table->index(['order_id', 'jenis', 'tanggal_transaksi']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_keuangan');
    }
};
