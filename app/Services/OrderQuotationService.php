<?php

namespace App\Services;

use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\Order;
use App\Models\OrderQuote;
use App\Models\OrderWorkflowAudit;
use App\Models\RequestPesanan;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderQuotationService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function issue(RequestPesanan $request, array $data, User $actor): OrderQuote
    {
        Gate::forUser($actor)->authorize('update', $request);
        $data = Validator::make($data, [
            'katalog_id' => ['required', 'integer', 'exists:katalog,katalog_id'],
            'bahan_id' => ['required', 'integer', 'exists:katalog_bahan,bahan_id'],
            'jumlah_pesanan' => ['required', 'integer', 'min:1', 'max:1000000'],
            'ukuran' => ['required', 'array', 'min:1', 'max:30'],
            'ukuran.*' => ['required', 'integer', 'min:1', 'max:1000000'],
            'deskripsi_kebutuhan' => ['required', 'string', 'max:5000'],
            'total_harga' => ['required', 'integer', 'min:1', 'max:1000000000000'],
            'deadline_produksi' => ['required', 'date', 'after_or_equal:today'],
            'requires_custom_process' => ['required', 'boolean'],
            'revision_reason' => ['required', 'string', 'max:2000'],
        ])->validate();

        return DB::transaction(function () use ($request, $data, $actor): OrderQuote {
            $locked = RequestPesanan::query()->lockForUpdate()->findOrFail($request->getKey());
            $order = $locked->order()->lockForUpdate()->first();
            if (in_array($locked->status, ['dibatalkan', 'selesai', 'dikonversi'], true)
                || ($order && (! $order->quote_id || $order->status !== 'draft' || $order->transactions()->withTrashed()->exists()))) {
                throw ValidationException::withMessages(['quote' => 'Permintaan ditutup atau sudah memiliki pembayaran. Penawaran tidak dapat direvisi.']);
            }
            $product = katalog::query()->findOrFail($data['katalog_id']);
            $material = katalog_bahan::query()->findOrFail($data['bahan_id']);
            if ($material->status_ketersediaan === 'tidak_tersedia') {
                throw ValidationException::withMessages(['bahan_id' => 'Bahan tidak tersedia.']);
            }
            if ($data['jumlah_pesanan'] < max(1, (int) $product->minimum_order)) {
                throw ValidationException::withMessages(['jumlah_pesanan' => 'Jumlah belum memenuhi minimum order katalog.']);
            }
            if (array_sum($data['ukuran']) !== (int) $data['jumlah_pesanan']) {
                throw ValidationException::withMessages(['ukuran' => 'Total rincian ukuran harus sama dengan jumlah pesanan.']);
            }
            foreach (array_keys($data['ukuran']) as $size) {
                if (blank((string) $size) || mb_strlen((string) $size) > 30) {
                    throw ValidationException::withMessages(['ukuran' => 'Nama ukuran wajib diisi dan maksimal 30 karakter.']);
                }
            }
            $before = $locked->activeQuote?->toArray();
            $locked->activeQuote?->update(['status' => 'superseded']);
            $snapshot = Arr::except($data, ['revision_reason']);
            $snapshot['product_name'] = $product->nama_katalog;
            $snapshot['material_name'] = $material->nama_bahan;
            $snapshot['file_desain'] = $locked->file_desain;
            $quote = $locked->quotes()->create([
                'version' => ((int) $locked->quotes()->max('version')) + 1,
                'status' => 'ready',
                'snapshot' => $snapshot,
                'total_harga' => $data['total_harga'],
                'expires_at' => null,
                'created_by' => $actor->getKey(),
                'revision_reason' => $data['revision_reason'],
            ]);
            $locked->update(['active_quote_id' => $quote->getKey(), 'status' => 'siap_dikirim']);
            $this->audit($locked, $actor, 'quote_issued', $data['revision_reason'], $before, $quote->toArray(), $order);

            return $quote;
        }, 3);
    }

    public function recordDelivery(RequestPesanan $request, int $quoteId, string $phoneNumber, ?string $note, User $actor): void
    {
        Gate::forUser($actor)->authorize('update', $request);
        $phone = preg_replace('/\D/', '', $phoneNumber);
        $phone = str_starts_with($phone, '0') ? '62'.substr($phone, 1) : $phone;
        Validator::make(['phone' => $phone, 'note' => $note], [
            'phone' => ['required', 'regex:/^628[0-9]{7,12}$/'],
            'note' => ['nullable', 'string', 'max:2000'],
        ])->validate();

        DB::transaction(function () use ($request, $quoteId, $phone, $note, $actor): void {
            $locked = RequestPesanan::query()->lockForUpdate()->findOrFail($request->getKey());
            $quote = $locked->activeQuote()->lockForUpdate()->first();
            if (! $quote || $quote->getKey() !== $quoteId
                || ! in_array($locked->status, ['siap_dikirim', 'menunggu_persetujuan'], true)
                || ! in_array($quote->status, ['ready', 'pending'], true)
                || ($quote->expires_at && $quote->expires_at->lte(now()))) {
                throw ValidationException::withMessages(['quote' => 'Penawaran sudah berubah, kedaluwarsa, atau tidak dapat dicatat pengirimannya.']);
            }

            $firstDelivery = $quote->status === 'ready';
            $sentAt = now();
            $quote->deliveries()->create(['phone_number' => $phone, 'sent_at' => $sentAt, 'note' => $note]);
            if ($firstDelivery) {
                $quote->update([
                    'status' => 'pending',
                    'expires_at' => $sentAt->copy()->addDays(max(1, (int) config('orders.quote_validity_days', 7))),
                ]);
                $locked->update(['status' => 'menunggu_persetujuan']);
            }
            $this->audit($locked, $actor, 'quote_delivery_recorded', $note ?? 'Pengiriman WhatsApp dicatat secara manual.',
                null, ['version' => $quote->version, 'phone_number' => $phone, 'sent_at' => $sentAt->toDateTimeString()], $locked->order);
        }, 3);
    }

    public function approve(RequestPesanan $request, int $quoteId, string $reference, User $actor): Order
    {
        Gate::forUser($actor)->authorize('approve-order-quote');
        Validator::make(['reference' => $reference], ['reference' => ['required', 'string', 'max:2000']])->validate();

        return DB::transaction(function () use ($request, $quoteId, $reference, $actor): Order {
            $locked = RequestPesanan::query()->lockForUpdate()->findOrFail($request->getKey());
            $quote = $locked->activeQuote()->lockForUpdate()->first();
            if (! $quote || $quote->getKey() !== $quoteId || $quote->status !== 'pending'
                || ! $quote->expires_at || $quote->expires_at->lte(now()) || ! $quote->deliveries()->exists()
                || $locked->status !== 'menunggu_persetujuan') {
                throw ValidationException::withMessages(['quote' => 'Penawaran kedaluwarsa, sudah berubah, atau tidak dapat disetujui.']);
            }
            $before = $quote->toArray();
            $quote->update([
                'status' => 'approved', 'approved_by' => $actor->getKey(),
                'approved_at' => now(), 'approval_reference' => $reference,
            ]);
            $data = Arr::only($quote->snapshot, [
                'katalog_id', 'bahan_id', 'jumlah_pesanan', 'deskripsi_kebutuhan',
                'total_harga', 'deadline_produksi', 'requires_custom_process', 'file_desain',
            ]);
            $data['ukuran_detail'] = collect($quote->snapshot['ukuran'])->map(fn ($count, $size): string => "{$size}: {$count}")->implode(', ');
            $data['quote_id'] = $quote->getKey();
            $data['agreement_snapshot'] = $quote->snapshot;
            $order = $locked->order()->lockForUpdate()->first();
            if ($order) {
                if (! $order->quote_id || $order->status !== 'draft' || $order->transactions()->withTrashed()->exists()) {
                    throw ValidationException::withMessages(['quote' => 'Order sudah tidak dapat direvisi.']);
                }
                $order->update($data);
            } else {
                $order = $locked->order()->create($data + [
                    'nomor_order' => 'DRAFT-'.Str::upper(Str::random(16)),
                    'status' => 'draft', 'created_by' => $actor->getKey(),
                ]);
                $order->update(['nomor_order' => 'ORD-'.now()->format('Y').'-'.str_pad((string) $order->getKey(), 6, '0', STR_PAD_LEFT)]);
            }
            $locked->update(['status' => 'menunggu_dp']);
            $this->audit($locked, $actor, 'quote_approved', $reference, $before, $quote->toArray(), $order);

            return $order;
        }, 3);
    }

    public function convertWhenPaid(Order $order, User $actor): void
    {
        if (! $order->quote_id) {
            return;
        }
        Gate::forUser($actor)->authorize('verify-order-payment');
        DB::transaction(function () use ($order, $actor): void {
            RequestPesanan::query()->whereKey($order->request_id)->lockForUpdate()->firstOrFail();
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            $this->convertLockedOrder($locked, $actor);
        }, 3);
    }

    private function convertLockedOrder(Order $order, User $actor): void
    {
        if (! $order->quote_id || $order->status !== 'draft' || $order->paidAmount() < $order->minimumDeposit()) {
            return;
        }
        $request = $order->requestPesanan;
        if ($request->active_quote_id !== $order->quote_id || $order->quote?->status !== 'approved' || $request->status !== 'menunggu_dp') {
            throw ValidationException::withMessages(['order' => 'Penawaran aktif belum disetujui atau permintaan sudah ditutup.']);
        }
        $order->update(['status' => 'menunggu_pembayaran']);
        $request->update(['status' => 'dikonversi']);
        DB::table('order_progress_events')->insert([
            'order_id' => $order->getKey(), 'actor_id' => $actor->getKey(),
            'stage' => 'confirmed', 'action' => 'completed',
            'previous_status' => 'draft', 'new_status' => 'menunggu_pembayaran',
            'reason' => 'DP terverifikasi telah mencapai minimal 30%.', 'occurred_at' => now(),
        ]);
        $this->audit($request, $actor, 'order_converted', 'DP terverifikasi mencapai minimal 30%.',
            ['status' => 'menunggu_dp'], ['status' => 'dikonversi', 'paid' => $order->paidAmount()], $order);
    }

    public function cancel(RequestPesanan $request, string $reason, string $refundDecision, int $refundAmount, string $refundNote, User $actor): void
    {
        Gate::forUser($actor)->authorize('cancel-quoted-order');
        Validator::make(compact('reason', 'refundDecision', 'refundAmount', 'refundNote'), [
            'reason' => ['required', 'string', 'max:2000'],
            'refundDecision' => ['required', 'in:not_applicable,pending,refund,no_refund'],
            'refundAmount' => ['required', 'integer', 'min:0'],
            'refundNote' => ['required', 'string', 'max:2000'],
        ])->validate();
        DB::transaction(function () use ($request, $reason, $refundDecision, $refundAmount, $refundNote, $actor): void {
            $locked = RequestPesanan::query()->lockForUpdate()->findOrFail($request->getKey());
            $order = $locked->order()->lockForUpdate()->first();
            if ($locked->status === 'dibatalkan' || ($order && in_array($order->status, ['dibatalkan', 'selesai'], true))) {
                throw ValidationException::withMessages(['reason' => 'Permintaan/order sudah ditutup.']);
            }
            $paid = $order?->paidAmount() ?? 0;
            if (($paid > 0 && $refundDecision === 'not_applicable') || ($paid === 0 && $refundDecision !== 'not_applicable')
                || $refundAmount > $paid || ($refundDecision !== 'refund' && $refundAmount !== 0)
                || ($refundDecision === 'refund' && $refundAmount < 1)) {
                throw ValidationException::withMessages(['refundAmount' => 'Keputusan refund dan nominal harus sesuai pembayaran yang diterima.']);
            }
            $before = ['request' => $locked->toArray(), 'order' => $order?->toArray()];
            if ($order) {
                $previous = $order->status;
                $order->update(['status' => 'dibatalkan', 'refund_decision' => $refundDecision, 'refund_amount' => $refundAmount, 'refund_note' => $refundNote]);
                DB::table('order_progress_events')->insert([
                    'order_id' => $order->getKey(), 'actor_id' => $actor->getKey(), 'stage' => 'cancelled',
                    'action' => 'completed', 'reason' => $reason, 'previous_status' => $previous,
                    'new_status' => 'dibatalkan', 'occurred_at' => now(),
                ]);
            }
            $locked->activeQuote?->update(['status' => 'cancelled']);
            if ($locked->status !== 'dikonversi') {
                $locked->update(['active_quote_id' => null, 'status' => 'dibatalkan']);
            }
            $this->audit($locked, $actor, 'cancelled', $reason, $before,
                ['refund_decision' => $refundDecision, 'refund_amount' => $refundAmount, 'refund_note' => $refundNote], $order);
        }, 3);
    }

    public function decideRefund(Order $order, string $decision, int $amount, string $note, User $actor): void
    {
        Gate::forUser($actor)->authorize('cancel-quoted-order');
        Validator::make(compact('decision', 'amount', 'note'), [
            'decision' => ['required', 'in:refund,no_refund'],
            'amount' => ['required', 'integer', 'min:0'],
            'note' => ['required', 'string', 'max:2000'],
        ])->validate();
        DB::transaction(function () use ($order, $decision, $amount, $note, $actor): void {
            $request = RequestPesanan::query()->whereKey($order->request_id)->lockForUpdate()->firstOrFail();
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            if (! $locked->quote_id || $locked->status !== 'dibatalkan' || $locked->refund_decision !== 'pending'
                || $amount > $locked->paidAmount() || ($decision === 'refund' && $amount < 1) || ($decision === 'no_refund' && $amount !== 0)) {
                throw ValidationException::withMessages(['refund' => 'Keputusan refund tidak sesuai status pembatalan atau pembayaran.']);
            }
            $before = $locked->only(['refund_decision', 'refund_amount', 'refund_note']);
            $locked->update(['refund_decision' => $decision, 'refund_amount' => $amount, 'refund_note' => $note]);
            $this->audit($request, $actor, 'refund_decided', $note, $before, $locked->only(['refund_decision', 'refund_amount', 'refund_note']), $locked);
        }, 3);
    }

    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    public function audit(RequestPesanan $request, User $actor, string $action, string $reason, ?array $before, ?array $after, ?Order $order = null): void
    {
        OrderWorkflowAudit::query()->create([
            'request_id' => $request->getKey(), 'order_id' => $order?->getKey(),
            'actor_id' => $actor->getKey(), 'action' => $action, 'reason' => $reason,
            'before' => $before, 'after' => $after,
        ]);
    }
}
