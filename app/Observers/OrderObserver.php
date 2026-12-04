<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Validation\ValidationException;

class OrderObserver
{
    public function updating(Order $order): void
    {
        if (! $order->isDirty('total_harga') || ! $order->transactions()->where('jenis', 'pemasukan')->exists()) {
            return;
        }

        throw ValidationException::withMessages([
            'total_harga' => 'Nilai kesepakatan tidak dapat diubah setelah pembayaran dicatat.',
        ]);
    }

    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
