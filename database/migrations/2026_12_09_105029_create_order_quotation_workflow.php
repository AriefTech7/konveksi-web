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
        Schema::create('order_quotes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained('request_pesanan', 'request_id')->restrictOnDelete();
            $table->unsignedInteger('version');
            $table->string('status', 24)->default('pending');
            $table->json('snapshot');
            $table->unsignedBigInteger('total_harga');
            $table->timestamp('expires_at');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_reference')->nullable();
            $table->text('revision_reason');
            $table->timestamps();
            $table->unique(['request_id', 'version']);
        });
        Schema::table('request_pesanan', function (Blueprint $table): void {
            $table->foreignId('active_quote_id')->nullable()->constrained('order_quotes')->restrictOnDelete();
        });
        Schema::table('orders', function (Blueprint $table): void {
            $table->foreignId('quote_id')->nullable()->unique()->constrained('order_quotes')->restrictOnDelete();
            $table->json('agreement_snapshot')->nullable();
            $table->string('refund_decision', 24)->nullable();
            $table->unsignedBigInteger('refund_amount')->nullable();
            $table->text('refund_note')->nullable();
        });
        Schema::table('transaksi_keuangan', function (Blueprint $table): void {
            $table->uuid('payment_key')->nullable()->unique();
            $table->foreignId('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('verified_at')->nullable();
        });
        Schema::create('order_workflow_audits', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('request_id')->constrained('request_pesanan', 'request_id')->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders', 'order_id')->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('action', 48);
            $table->text('reason');
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_workflow_audits');
        Schema::table('transaksi_keuangan', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropUnique(['payment_key']);
            $table->dropColumn(['payment_key', 'verified_at']);
        });
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('quote_id');
            $table->dropColumn(['agreement_snapshot', 'refund_decision', 'refund_amount', 'refund_note']);
        });
        Schema::table('request_pesanan', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('active_quote_id');
        });
        Schema::dropIfExists('order_quotes');
    }
};
