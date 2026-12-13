<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->uuid('tracking_key')->nullable()->unique();
            $table->boolean('requires_custom_process')->default(false);
        });

        DB::table('orders')->select('order_id')->orderBy('order_id')->chunkById(100, function ($orders): void {
            foreach ($orders as $order) {
                DB::table('orders')->where('order_id', $order->order_id)->update(['tracking_key' => (string) Str::uuid()]);
            }
        }, 'order_id');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tracking_key', 'requires_custom_process']);
        });
    }
};
