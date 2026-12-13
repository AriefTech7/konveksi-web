<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderProgressService
{
    public const STAGES = [
        'confirmed' => 'Pesanan dikonfirmasi',
        'payment' => 'DP diterima',
        'preparation' => 'Persiapan produksi',
        'cutting' => 'Pemotongan bahan',
        'sewing' => 'Penjahitan',
        'custom' => 'Sablon/Bordir/Custom',
        'finishing' => 'Finishing',
        'quality' => 'Pemeriksaan kualitas',
        'ready' => 'Siap diserahkan',
        'completed' => 'Pesanan selesai',
    ];

    public function confirm(Order $order, User $actor): void
    {
        Gate::forUser($actor)->authorize('update', $order);

        DB::transaction(function () use ($order, $actor): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());

            if ($locked->quote_id) {
                throw ValidationException::withMessages(['order' => 'Konfirmasi otomatis dilakukan setelah DP terverifikasi mencapai 30%.']);
            }
            if ($locked->status !== 'draft' || (int) $locked->total_harga < 1) {
                throw ValidationException::withMessages(['order' => 'Order harus berupa draft dengan nilai kesepakatan.']);
            }

            $locked->update(['status' => 'menunggu_pembayaran']);
            $this->record($locked, $actor, 'confirmed', previousStatus: 'draft', newStatus: 'menunggu_pembayaran');
        });
    }

    public function startProduction(Order $order, User $actor, bool $productionReady = false): void
    {
        Gate::forUser($actor)->authorize('update', $order);

        DB::transaction(function () use ($order, $actor, $productionReady): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());

            if ($locked->quote_id && (! $productionReady || $locked->bahan?->status_ketersediaan !== 'tersedia')) {
                throw ValidationException::withMessages(['production_ready' => 'Pastikan bahan tersedia dan desain/spesifikasi siap diproduksi.']);
            }
            if ($locked->status !== 'menunggu_pembayaran' || ! $locked->deadline_produksi || ! $this->hasDeposit($locked)) {
                throw ValidationException::withMessages(['order' => 'Produksi membutuhkan order terkonfirmasi, DP, dan deadline produksi.']);
            }

            $locked->update(['status' => 'produksi']);
            $this->record($locked, $actor, 'production_started', previousStatus: 'menunggu_pembayaran', newStatus: 'produksi');
        });
    }

    public function complete(Order $order, User $actor, string $stage): void
    {
        Gate::forUser($actor)->authorize('update', $order);

        DB::transaction(function () use ($order, $actor, $stage): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());

            if (! array_key_exists($stage, $this->availableStages($locked))) {
                throw ValidationException::withMessages(['stage' => 'Tahap tidak tersedia atau belum memenuhi syarat.']);
            }

            if ($stage === 'completed') {
                $locked->update(['status' => 'selesai']);
            }

            $this->record(
                $locked,
                $actor,
                $stage,
                previousStatus: $stage === 'completed' ? 'produksi' : null,
                newStatus: $stage === 'completed' ? 'selesai' : null,
            );
        });
    }

    public function cancel(Order $order, User $actor, string $reason): void
    {
        Gate::forUser($actor)->authorize('update', $order);
        if ($order->quote_id) {
            throw ValidationException::withMessages(['order' => 'Gunakan pembatalan penawaran dengan keputusan refund.']);
        }

        DB::transaction(function () use ($order, $actor, $reason): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());

            if (! in_array($locked->status, ['menunggu_pembayaran', 'produksi'], true) || blank($reason)) {
                throw ValidationException::withMessages(['reason' => 'Pembatalan memerlukan order aktif dan alasan.']);
            }

            $previous = $locked->status;
            $locked->update(['status' => 'dibatalkan']);
            $this->record($locked, $actor, 'cancelled', $reason, $previous, 'dibatalkan');
        });
    }

    public function reopenLast(Order $order, User $actor, string $reason): void
    {
        Gate::forUser($actor)->authorize('update', $order);

        DB::transaction(function () use ($order, $actor, $reason): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            $events = $this->events($locked);
            $completed = $this->completedStages($events);
            $lastStage = $events->reverse()
                ->first(fn ($event): bool => $event->action === 'completed'
                    && in_array($event->stage, ['preparation', 'cutting', 'sewing', 'custom', 'finishing', 'quality', 'ready', 'completed'], true)
                    && isset($completed[$event->stage]))?->stage;

            if (blank($reason) || ! in_array($locked->status, ['produksi', 'selesai'], true) || ! $lastStage) {
                throw ValidationException::withMessages(['reason' => 'Koreksi memerlukan alasan dan tahap terakhir yang dapat dibuka kembali.']);
            }

            if ($lastStage === 'completed') {
                $locked->update(['status' => 'produksi']);
            }

            $this->record(
                $locked, $actor, $lastStage, $reason, $lastStage === 'completed' ? 'selesai' : null,
                $lastStage === 'completed' ? 'produksi' : null, 'reopened',
            );
        });
    }

    public function rotateLink(Order $order, User $actor): void
    {
        Gate::forUser($actor)->authorize('update', $order);

        if ($order->status === 'draft') {
            throw ValidationException::withMessages(['order' => 'Tautan tracking hanya tersedia setelah order dikonfirmasi.']);
        }

        $order->forceFill(['tracking_key' => (string) Str::uuid()])->save();
    }

    public function recordDeadlineChange(Order $order, User $actor, ?string $previous, ?string $new): void
    {
        Gate::forUser($actor)->authorize('update', $order);

        if ($previous !== $new) {
            $this->record($order, $actor, 'deadline_updated', ($previous ?? 'Belum ditetapkan').' → '.($new ?? 'Belum ditetapkan'));
        }
    }

    /**
     * @return array<string, string>
     */
    public function availableStages(Order $order): array
    {
        if ($order->status !== 'produksi' || ! $this->hasDeposit($order)) {
            return [];
        }

        $completed = $this->completedStages($this->events($order));

        if (! isset($completed['preparation'])) {
            return ['preparation' => self::STAGES['preparation']];
        }

        $work = ['cutting', 'sewing', ...($order->requires_custom_process ? ['custom'] : [])];
        $pending = array_filter($work, fn (string $stage): bool => ! isset($completed[$stage]));

        if ($pending !== []) {
            return array_intersect_key(self::STAGES, array_flip($pending));
        }

        foreach (['finishing', 'quality', 'ready', 'completed'] as $stage) {
            if (! isset($completed[$stage])) {
                return [$stage => self::STAGES[$stage]];
            }
        }

        return [];
    }

    /**
     * @return array{steps: array<int, array{key: string, label: string, completed_at: ?Carbon, done: bool}>, work: array<int, array{key: string, label: string, completed_at: ?Carbon, done: bool}>, active: string, completed_count: int, total: int, last_change: ?Carbon, cancelled: bool}
     */
    public function snapshot(Order $order): array
    {
        $events = $this->events($order);
        $completed = $this->completedStages($events);
        $payments = $order->transactions()
            ->where('jenis', 'pemasukan')
            ->where('nominal', '>', 0)
            ->when($order->quote_id !== null, fn ($query) => $query->whereNotNull('verified_at'))
            ->when($order->quote_id !== null, fn ($query) => $query->orderBy('verified_at'), fn ($query) => $query->orderBy('created_at'))
            ->orderBy('id')
            ->get(['created_at', 'verified_at', 'nominal']);
        $deposit = null;
        $paid = 0;
        foreach ($payments as $payment) {
            $paid += $payment->nominal;
            if ($order->total_harga > 0 && $paid >= $order->minimumDeposit()) {
                $deposit = $payment;
                break;
            }
        }

        $stages = self::STAGES;

        if (! $order->requires_custom_process) {
            unset($stages['custom']);
        }

        $steps = [];

        foreach ($stages as $key => $label) {
            $date = $key === 'payment' ? ($deposit?->verified_at ?? $deposit?->created_at) : ($completed[$key] ?? null);
            $done = $key === 'payment' ? $deposit !== null : isset($completed[$key]);

            if ($key === 'confirmed' && $order->status !== 'draft' && ! $done) {
                $done = true;
            }

            if ($key === 'completed' && $order->status === 'selesai' && ! $done) {
                $done = true;
            }

            $steps[] = ['key' => $key, 'label' => $label, 'completed_at' => $date, 'done' => $done];
        }

        $work = array_values(array_filter($steps, fn (array $step): bool => in_array($step['key'], ['cutting', 'sewing', 'custom'], true)));
        $count = count(array_filter($steps, fn (array $step): bool => $step['done']));
        $active = match (true) {
            $order->status === 'dibatalkan' => 'Pesanan dibatalkan',
            $order->status === 'selesai' => 'Pesanan selesai',
            $order->status === 'draft' => 'Draft',
            $deposit === null => 'Menunggu DP',
            $order->status === 'menunggu_pembayaran' => 'DP diterima',
            default => (array_values($this->availableStages($order))[0] ?? 'Siap diserahkan'),
        };

        return [
            'steps' => $steps,
            'work' => $work,
            'active' => $active,
            'completed_count' => $count,
            'total' => count($steps),
            'last_change' => collect([
                $events->last()?->occurred_at ? Carbon::parse($events->last()->occurred_at) : null,
                $deposit?->created_at,
            ])->filter()->sort()->last(),
            'cancelled' => $order->status === 'dibatalkan',
        ];
    }

    public function hasDeposit(Order $order): bool
    {
        return $order->total_harga > 0 && $order->paidAmount() >= $order->minimumDeposit();
    }

    /**
     * @return Collection<int, object>
     */
    private function events(Order $order): Collection
    {
        return DB::table('order_progress_events')
            ->where('order_id', $order->getKey())
            ->orderBy('id')
            ->get(['stage', 'action', 'occurred_at']);
    }

    /**
     * @param  Collection<int, object>  $events
     * @return array<string, Carbon>
     */
    private function completedStages(Collection $events): array
    {
        $completed = [];

        foreach ($events as $event) {
            if ($event->action === 'reopened') {
                unset($completed[$event->stage]);
            } else {
                $completed[$event->stage] = Carbon::parse($event->occurred_at);
            }
        }

        return $completed;
    }

    private function record(
        Order $order,
        User $actor,
        string $stage,
        ?string $reason = null,
        ?string $previousStatus = null,
        ?string $newStatus = null,
        string $action = 'completed',
    ): void {
        DB::table('order_progress_events')->insert([
            'order_id' => $order->getKey(),
            'actor_id' => $actor->getKey(),
            'stage' => $stage,
            'action' => $action,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'reason' => $reason,
            'occurred_at' => now(),
        ]);
    }
}
