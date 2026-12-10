<?php

namespace App\Services;

use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\RequestPesanan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FinanceTransactionService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function recordOrderPayment(Order $order, array $data, User $actor): TransaksiKeuangan
    {
        Gate::forUser($actor)->authorize('create', TransaksiKeuangan::class);
        $data['jenis'] = 'pemasukan';
        $data['order_id'] = $order->getKey();

        return DB::transaction(function () use ($data, $actor): TransaksiKeuangan {
            $order = $this->lockOrder($data['order_id']);
            if ($existing = $this->existingPayment($order, $data, $actor)) {
                return $existing;
            }
            $this->validateTransaction($data, $order);
            $data['created_by'] = $actor->getKey();
            $data = $this->verifiedData($order, $data, $actor);

            return $this->persistPayment($order, $data, $actor);
        }, 3);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $actor): TransaksiKeuangan
    {
        Gate::forUser($actor)->authorize('create', TransaksiKeuangan::class);

        return DB::transaction(function () use ($data, $actor): TransaksiKeuangan {
            $order = $this->lockOrder($data['order_id'] ?? null);
            if ($existing = $this->existingPayment($order, $data, $actor)) {
                return $existing;
            }
            $this->validateTransaction($data, $order);
            $data['created_by'] = $actor->getKey();

            $data = $this->verifiedData($order, $data, $actor);

            return $this->persistPayment($order, $data, $actor);
        }, 3);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(TransaksiKeuangan $transaction, array $data, User $actor): TransaksiKeuangan
    {
        Gate::forUser($actor)->authorize('update', $transaction);

        return DB::transaction(function () use ($transaction, $data, $actor): TransaksiKeuangan {
            unset($data['created_by'], $data['payment_key'], $data['verified_by'], $data['verified_at']);
            if (filled($transaction->order_id)) {
                if (($data['jenis'] ?? null) !== 'pemasukan') {
                    throw ValidationException::withMessages([
                        'jenis' => 'Pembayaran yang terkait dengan Order harus tetap menjadi pemasukan.',
                    ]);
                }

                $data['order_id'] = $transaction->order_id;
            } else {
                $data['order_id'] ??= null;
            }

            $lockedOrderIds = collect([
                $transaction->order_id,
                $data['order_id'] ?? null,
            ])->filter()->unique()->sort()->values();
            RequestPesanan::query()->whereIn('request_id', Order::query()->whereIn('order_id', $lockedOrderIds)->pluck('request_id'))
                ->orderBy('request_id')->lockForUpdate()->get();

            $orders = Order::query()
                ->whereIn('order_id', $lockedOrderIds)
                ->orderBy('order_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('order_id');

            $order = filled($data['order_id'] ?? null) ? $orders->get($data['order_id']) : null;
            $expectedOrderId = $transaction->order_id;
            $transaction = TransaksiKeuangan::query()->lockForUpdate()->findOrFail($transaction->getKey());
            if ((int) $transaction->order_id !== (int) $expectedOrderId) {
                throw ValidationException::withMessages(['order_id' => 'Relasi pembayaran sudah berubah. Muat ulang sebelum melakukan koreksi.']);
            }
            $before = $transaction->auditSnapshot();
            if ($order?->quote_id) {
                Gate::forUser($actor)->authorize('verify-order-payment');
                Validator::make($data, ['correction_reason' => ['required', 'string', 'max:2000']])->validate();
            }
            $reason = $data['correction_reason'] ?? 'Koreksi transaksi';
            unset($data['correction_reason']);
            $this->validateTransaction($data, $order, $transaction->getKey());
            if ($order?->quote_id) {
                $data['verified_by'] = $actor->getKey();
                $data['verified_at'] = now();
                $data['payment_key'] = $transaction->payment_key ?? (string) Str::uuid();
            }
            $transaction->auditActorId = $actor->getKey();
            $transaction->update($data);
            if ($order?->quote_id) {
                app(OrderQuotationService::class)->audit($order->requestPesanan, $actor, 'payment_corrected', $reason, $before, $transaction->auditSnapshot(), $order);
                app(OrderQuotationService::class)->convertWhenPaid($order, $actor);
            }

            return $transaction->refresh();
        }, 3);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function validateTransaction(array $data, ?Order $order, ?int $ignoreTransactionId = null): void
    {
        if (! in_array($data['jenis'] ?? null, ['pemasukan', 'pengeluaran'], true)) {
            throw ValidationException::withMessages(['jenis' => 'Jenis transaksi tidak valid.']);
        }

        $category = KategoriKeuangan::query()
            ->whereKey($data['kategori_keuangan_id'] ?? null)
            ->where('aktif', true)
            ->first();

        if (! $category || $category->jenis !== $data['jenis']) {
            throw ValidationException::withMessages([
                'kategori_keuangan_id' => 'Kategori aktif harus sesuai dengan jenis transaksi.',
            ]);
        }

        $amount = filter_var($data['nominal'] ?? null, FILTER_VALIDATE_INT);

        if ($amount === false || $amount <= 0) {
            throw ValidationException::withMessages(['nominal' => 'Nominal harus berupa bilangan bulat lebih dari nol.']);
        }

        if ($order === null) {
            if (filled($data['order_id'] ?? null)) {
                throw ValidationException::withMessages(['order_id' => 'Order tidak ditemukan.']);
            }

            return;
        }

        if (($data['jenis'] ?? null) !== 'pemasukan') {
            throw ValidationException::withMessages(['order_id' => 'Pengeluaran tidak dapat dikaitkan ke Order.']);
        }

        $approvedDraft = $order->quote_id && $order->quote?->status === 'approved'
            && $order->requestPesanan->active_quote_id === $order->quote_id
            && $order->requestPesanan->status === 'menunggu_dp';
        if (($order->status === 'draft' && ! $approvedDraft) || $order->status === 'dibatalkan' || ! $order->total_harga || $order->total_harga < 1) {
            throw ValidationException::withMessages([
                'order_id' => 'Pembayaran hanya dapat dicatat untuk Order terkonfirmasi dengan nilai kesepakatan.',
            ]);
        }

        if ($order->quote_id) {
            Validator::make($data, [
                'tanggal_transaksi' => ['required', 'date', 'before_or_equal:today'],
                'metode_pembayaran' => ['required', 'in:transfer,tunai,lainnya'],
                'referensi' => ['required', 'string', 'max:255'],
            ])->validate();
            if ($order->transactions()->withTrashed()->where('referensi', $data['referensi'])
                ->when($ignoreTransactionId, fn ($query, int $id) => $query->where('id', '!=', $id))->exists()) {
                throw ValidationException::withMessages(['referensi' => 'Referensi pembayaran sudah pernah dicatat pada order ini.']);
            }
        }
        $paid = TransaksiKeuangan::query()
            ->where('order_id', $order->getKey())
            ->where('jenis', 'pemasukan')
            ->when($ignoreTransactionId, fn ($query, int $id) => $query->where('id', '!=', $id))
            ->sum('nominal');
        $remaining = $order->total_harga - $paid;

        if ($amount > $remaining) {
            throw ValidationException::withMessages([
                'nominal' => 'Nominal pembayaran melebihi sisa tagihan sebesar Rp '.number_format(max(0, $remaining), 0, ',', '.').'.',
            ]);
        }
    }

    private function lockOrder(mixed $orderId): ?Order
    {
        if (blank($orderId)) {
            return null;
        }

        $reference = Order::query()->find($orderId);
        if ($reference) {
            RequestPesanan::query()->whereKey($reference->request_id)->lockForUpdate()->first();
        }

        return Order::query()->whereKey($orderId)->lockForUpdate()->first();
    }

    /** @param array<string, mixed> $data */
    private function existingPayment(?Order $order, array $data, User $actor): ?TransaksiKeuangan
    {
        if (! $order?->quote_id) {
            return null;
        }
        Gate::forUser($actor)->authorize('verify-order-payment');
        Validator::make($data, ['payment_key' => ['required', 'uuid']])->validate();
        $existing = TransaksiKeuangan::withTrashed()->where('payment_key', $data['payment_key'])->first();
        if (! $existing) {
            return null;
        }
        foreach (['order_id', 'jenis', 'nominal', 'kategori_keuangan_id', 'referensi', 'metode_pembayaran', 'tanggal_transaksi'] as $field) {
            $previous = $field === 'tanggal_transaksi' ? $existing->tanggal_transaksi->toDateString() : $existing->{$field};
            if ((string) $previous !== (string) ($data[$field] ?? '')) {
                throw ValidationException::withMessages(['payment_key' => 'Kunci pembayaran sudah digunakan untuk data berbeda.']);
            }
        }
        if ($existing->trashed()) {
            throw ValidationException::withMessages(['payment_key' => 'Pembayaran ini sudah dibatalkan. Gunakan transaksi baru.']);
        }

        return $existing;
    }

    /** @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function verifiedData(?Order $order, array $data, User $actor): array
    {
        unset($data['verified_by'], $data['verified_at']);
        if ($order?->quote_id) {
            Gate::forUser($actor)->authorize('verify-order-payment');
            $data['verified_by'] = $actor->getKey();
            $data['verified_at'] = now();
        }

        return $data;
    }

    /** @param array<string, mixed> $data */
    private function persistPayment(?Order $order, array $data, User $actor): TransaksiKeuangan
    {
        $transaction = new TransaksiKeuangan($data);
        $transaction->auditActorId = $actor->getKey();
        $transaction->save();
        if ($order?->quote_id) {
            app(OrderQuotationService::class)->audit($order->requestPesanan, $actor, 'payment_verified',
                'Pembayaran diterima dan diverifikasi: '.$transaction->referensi, null, $transaction->auditSnapshot(), $order);
            app(OrderQuotationService::class)->convertWhenPaid($order, $actor);
        }

        return $transaction;
    }

    public function void(TransaksiKeuangan $transaction, string $reason, User $actor): void
    {
        Gate::forUser($actor)->authorize('delete', $transaction);
        DB::transaction(function () use ($transaction, $reason, $actor): void {
            $order = $this->lockOrder($transaction->order_id);
            $locked = TransaksiKeuangan::query()->lockForUpdate()->findOrFail($transaction->getKey());
            if ((int) $locked->order_id !== (int) $transaction->order_id) {
                throw ValidationException::withMessages(['order_id' => 'Relasi pembayaran sudah berubah. Muat ulang sebelum membatalkan.']);
            }
            if ($order?->quote_id) {
                Gate::forUser($actor)->authorize('verify-order-payment');
                Validator::make(['reason' => $reason], ['reason' => ['required', 'string', 'max:2000']])->validate();
                app(OrderQuotationService::class)->audit($order->requestPesanan, $actor, 'payment_voided', $reason, $locked->auditSnapshot(), null, $order);
            }
            $locked->auditActorId = $actor->getKey();
            $locked->delete();
        }, 3);
    }

    public function restore(TransaksiKeuangan $transaction, string $reason, User $actor): void
    {
        Gate::forUser($actor)->authorize('restore', $transaction);
        DB::transaction(function () use ($transaction, $reason, $actor): void {
            $order = $this->lockOrder($transaction->order_id);
            $locked = TransaksiKeuangan::withTrashed()->lockForUpdate()->findOrFail($transaction->getKey());
            if ((int) $locked->order_id !== (int) $transaction->order_id) {
                throw ValidationException::withMessages(['order_id' => 'Relasi pembayaran sudah berubah. Muat ulang sebelum memulihkan.']);
            }
            if (! $locked->trashed()) {
                return;
            }
            $before = $locked->auditSnapshot();
            if ($order?->quote_id) {
                Gate::forUser($actor)->authorize('verify-order-payment');
                Validator::make(['reason' => $reason], ['reason' => ['required', 'string', 'max:2000']])->validate();
                $data = $locked->getAttributes();
                $data['tanggal_transaksi'] = $locked->tanggal_transaksi->toDateString();
                $this->validateTransaction($data, $order, $locked->getKey());
            }
            $locked->auditActorId = $actor->getKey();
            $locked->restore();
            if ($order?->quote_id) {
                app(OrderQuotationService::class)->audit($order->requestPesanan, $actor, 'payment_restored', $reason, $before, $locked->auditSnapshot(), $order);
                app(OrderQuotationService::class)->convertWhenPaid($order, $actor);
            }
        }, 3);
    }
}
