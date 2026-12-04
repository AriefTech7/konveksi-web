<?php

namespace App\Services;

use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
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
            $this->validateTransaction($data, $order);
            $data['created_by'] = $actor->getKey();

            return TransaksiKeuangan::query()->create($data);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $actor): TransaksiKeuangan
    {
        Gate::forUser($actor)->authorize('create', TransaksiKeuangan::class);

        return DB::transaction(function () use ($data, $actor): TransaksiKeuangan {
            if (filled($data['order_id'] ?? null)) {
                throw ValidationException::withMessages([
                    'order_id' => 'Pembayaran Order harus dicatat melalui halaman Order.',
                ]);
            }

            $data['order_id'] = null;
            $this->validateTransaction($data, null);
            $data['created_by'] = $actor->getKey();

            return TransaksiKeuangan::query()->create($data);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(TransaksiKeuangan $transaction, array $data, User $actor): TransaksiKeuangan
    {
        Gate::forUser($actor)->authorize('update', $transaction);

        return DB::transaction(function () use ($transaction, $data): TransaksiKeuangan {
            unset($data['created_by']);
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

            $orders = Order::query()
                ->whereIn('order_id', $lockedOrderIds)
                ->orderBy('order_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('order_id');

            $order = filled($data['order_id'] ?? null) ? $orders->get($data['order_id']) : null;
            $this->validateTransaction($data, $order, $transaction->getKey());
            $transaction->update($data);

            return $transaction->refresh();
        });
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

        if (in_array($order->status, ['draft', 'dibatalkan'], true) || ! $order->total_harga || $order->total_harga < 1) {
            throw ValidationException::withMessages([
                'order_id' => 'Pembayaran hanya dapat dicatat untuk Order terkonfirmasi dengan nilai kesepakatan.',
            ]);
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

        return Order::query()->whereKey($orderId)->lockForUpdate()->first();
    }
}
