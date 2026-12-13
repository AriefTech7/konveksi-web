<?php

namespace App\Observers;

use App\Models\TransaksiKeuangan;
use App\Models\TransaksiKeuanganAudit;

class TransaksiKeuanganObserver
{
    /**
     * Handle the TransaksiKeuangan "created" event.
     */
    public function created(TransaksiKeuangan $transaksiKeuangan): void
    {
        $this->record($transaksiKeuangan, 'dibuat', null, $transaksiKeuangan->auditSnapshot());
    }

    public function updating(TransaksiKeuangan $transaksiKeuangan): void
    {
        $transaksiKeuangan->auditBefore = $transaksiKeuangan->auditSnapshot(original: true);
    }

    /**
     * Handle the TransaksiKeuangan "updated" event.
     */
    public function updated(TransaksiKeuangan $transaksiKeuangan): void
    {
        $this->record(
            $transaksiKeuangan,
            'diubah',
            $transaksiKeuangan->auditBefore,
            $transaksiKeuangan->auditSnapshot(),
        );
        $transaksiKeuangan->auditBefore = null;
    }

    /**
     * Handle the TransaksiKeuangan "deleted" event.
     */
    public function deleted(TransaksiKeuangan $transaksiKeuangan): void
    {
        $before = $transaksiKeuangan->auditSnapshot();
        $before['deleted_at'] = null;

        $this->record(
            $transaksiKeuangan,
            'dihapus',
            $before,
            $transaksiKeuangan->auditSnapshot(),
        );
    }

    /**
     * Handle the TransaksiKeuangan "restored" event.
     */
    public function restoring(TransaksiKeuangan $transaksiKeuangan): void
    {
        $transaksiKeuangan->auditBefore = $transaksiKeuangan->auditSnapshot();
    }

    public function restored(TransaksiKeuangan $transaksiKeuangan): void
    {
        $this->record(
            $transaksiKeuangan,
            'dipulihkan',
            $transaksiKeuangan->auditBefore,
            $transaksiKeuangan->auditSnapshot(),
        );
        $transaksiKeuangan->auditBefore = null;
    }

    /**
     * Handle the TransaksiKeuangan "force deleted" event.
     */
    public function forceDeleted(TransaksiKeuangan $transaksiKeuangan): void
    {
        $this->record(
            $transaksiKeuangan,
            'dihapus_permanen',
            $transaksiKeuangan->auditSnapshot(),
            null,
            preserveTransactionId: false,
        );
    }

    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    private function record(
        TransaksiKeuangan $transaction,
        string $action,
        ?array $before,
        ?array $after,
        bool $preserveTransactionId = true,
    ): void {
        TransaksiKeuanganAudit::query()->create([
            'transaksi_keuangan_id' => $preserveTransactionId ? $transaction->getKey() : null,
            'actor_id' => $transaction->auditActorId ?? auth()->id(),
            'aksi' => $action,
            'sebelum' => $before,
            'sesudah' => $after,
            'terjadi_pada' => now(),
        ]);
    }
}
