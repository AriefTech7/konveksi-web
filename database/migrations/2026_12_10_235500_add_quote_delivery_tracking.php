<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_quotes', function (Blueprint $table): void {
            $table->timestamp('expires_at')->nullable()->change();
        });

        Schema::create('order_quote_deliveries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_quote_id')->constrained('order_quotes')->restrictOnDelete();
            $table->string('phone_number', 25);
            $table->timestamp('sent_at');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('order_quotes')->whereNull('expires_at')->exists()) {
            throw new RuntimeException('Penawaran yang belum dikirim masih ada. Rollback memerlukan penyelesaian data tersebut terlebih dahulu.');
        }

        Schema::dropIfExists('order_quote_deliveries');
        Schema::table('order_quotes', function (Blueprint $table): void {
            $table->timestamp('expires_at')->nullable(false)->change();
        });
    }
};
