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
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_id');
            $table->foreignId('request_id')->unique()->constrained('request_pesanan', 'request_id')->restrictOnDelete();
            $table->string('nomor_order')->unique();
            $table->string('status', 32)->default('draft');
            $table->unsignedBigInteger('total_harga')->nullable();
            $table->date('deadline_produksi')->nullable();
            $table->foreignId('katalog_id')->constrained('katalog', 'katalog_id')->restrictOnDelete();
            $table->foreignId('bahan_id')->nullable()->constrained('katalog_bahan', 'bahan_id')->nullOnDelete();
            $table->unsignedInteger('jumlah_pesanan');
            $table->text('ukuran_detail')->nullable();
            $table->string('teknik_custom')->nullable();
            $table->text('deskripsi_kebutuhan')->nullable();
            $table->string('file_desain')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->index('status');
            $table->index('deadline_produksi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
