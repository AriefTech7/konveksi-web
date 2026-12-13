<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Validation\ValidationException;

class OrderObserver
{
    public function updating(Order $order): void
    {
        if ($order->getOriginal('quote_id') && $order->isDirty([
            'katalog_id', 'bahan_id', 'jumlah_pesanan', 'ukuran_detail', 'deskripsi_kebutuhan',
            'total_harga', 'requires_custom_process', 'file_desain', 'agreement_snapshot', 'quote_id',
        ])) {
            if ($order->transactions()->withTrashed()->exists() || ! $order->isDirty('quote_id') || $order->getOriginal('status') !== 'draft') {
                throw ValidationException::withMessages(['quote' => 'Kesepakatan terkunci. Revisi harus melalui penawaran baru sebelum pembayaran pertama.']);
            }
        }
        if ($order->quote_id && $order->isDirty('status') && $order->status === 'menunggu_pembayaran'
            && $order->getOriginal('status') === 'draft'
            && ($order->quote?->status !== 'approved' || $order->paidAmount() < $order->minimumDeposit())) {
            throw ValidationException::withMessages(['status' => 'DP terverifikasi minimal 30% wajib dipenuhi.']);
        }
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
