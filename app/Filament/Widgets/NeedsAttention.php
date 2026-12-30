<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\RequestPesanans\RequestPesananResource;
use App\Models\Order;
use App\Models\RequestPesanan;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class NeedsAttention extends Widget
{
    protected string $view = 'filament.widgets.needs-attention';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $overdue = Order::query()->with('requestPesanan.customer')
            ->whereIn('status', ['menunggu_pembayaran', 'produksi'])
            ->whereDate('deadline_produksi', '<', today())->orderBy('deadline_produksi')->orderBy('order_id');
        $due = Order::query()->with('requestPesanan.customer')
            ->whereIn('status', ['menunggu_pembayaran', 'produksi'])
            ->dueSoon()->orderBy('deadline_produksi')->orderBy('order_id');
        $expired = RequestPesanan::query()->with(['customer', 'activeQuote'])
            ->where('status', 'menunggu_persetujuan')
            ->whereHas('activeQuote', fn (Builder $query): Builder => $query->where('status', 'pending')->where('expires_at', '<=', now()))
            ->oldest()->orderBy('request_id');
        $pending = RequestPesanan::query()->with(['customer', 'activeQuote'])
            ->where('status', 'menunggu_persetujuan')
            ->whereHas('activeQuote', fn (Builder $query): Builder => $query->where('status', 'pending')->where('expires_at', '>', now()))
            ->oldest()->orderBy('request_id');
        $ready = RequestPesanan::query()->with(['customer', 'activeQuote'])
            ->where('status', 'siap_dikirim')->oldest()->orderBy('request_id');
        $new = RequestPesanan::query()->with('customer')->where('status', 'baru')->oldest()->orderBy('request_id');
        $deposit = RequestPesanan::query()->with(['customer', 'order'])
            ->where('status', 'menunggu_dp')->whereHas('order', fn (Builder $query): Builder => $query->where('status', 'draft'))
            ->oldest()->orderBy('request_id');
        $groups = [
            $this->group('Lewat Tenggat', $overdue, OrderResource::getUrl('index', ['filters' => ['terlambat' => ['isActive' => true]]]), 'overdue'),
            $this->group('Permintaan Baru', $new, RequestPesananResource::getUrl('index', ['filters' => ['status' => ['value' => 'baru']]]), 'new'),
            $this->group('Deadline Produksi 7 Hari', $due, OrderResource::getUrl('index', ['filters' => ['deadline_mendekat' => ['isActive' => true]]]), 'due'),
        ];

        if (auth()->user()?->isAdmin()) {
            array_splice($groups, 1, 0, [
                $this->group('Penawaran Kedaluwarsa', $expired, RequestPesananResource::getUrl('index', ['filters' => ['penawaran_kedaluwarsa' => ['isActive' => true]]]), 'expired'),
                $this->group('Penawaran Siap Dikirim', $ready, RequestPesananResource::getUrl('index', ['filters' => ['penawaran_siap_dikirim' => ['isActive' => true]]]), 'ready'),
            ]);
            array_splice($groups, 4, 0, [
                $this->group('Menunggu Persetujuan', $pending, RequestPesananResource::getUrl('index', ['filters' => ['penawaran_menunggu' => ['isActive' => true]]]), 'pending'),
                $this->group('Menunggu DP 30%', $deposit, RequestPesananResource::getUrl('index', ['filters' => ['status' => ['value' => 'menunggu_dp']]]), 'deposit'),
            ]);
        }

        return ['groups' => array_filter($groups, fn (array $group): bool => $group['count'] > 0)];
    }

    /** @return array{title: string, count: int, url: string, items: Collection} */
    private function group(string $title, Builder $query, string $url, string $kind): array
    {
        return [
            'title' => $title,
            'count' => (clone $query)->count(),
            'url' => $url,
            'items' => $query->limit(3)->get()->map(function (Order|RequestPesanan $record) use ($kind): array {
                if ($record instanceof Order) {
                    return [
                        'label' => $record->nomor_order,
                        'detail' => ($record->requestPesanan?->customer?->nama_customer ?? 'Pelanggan').' · '.$record->deadline_produksi->translatedFormat('d M Y'),
                        'url' => OrderResource::getUrl('edit', ['record' => $record]),
                        'action' => $kind === 'overdue' ? 'Periksa keterlambatan' : 'Buka order',
                    ];
                }
                $action = match ($kind) {
                    'expired' => 'issueQuote',
                    'ready' => 'recordQuoteDelivery',
                    'pending' => auth()->user()?->can('approve-order-quote') ? 'approveQuote' : 'quoteHistory',
                    default => 'edit',
                };
                $detail = match ($kind) {
                    'expired' => 'Penawaran v'.$record->activeQuote->version.' perlu diperbarui',
                    'ready' => 'Penawaran v'.$record->activeQuote->version.' belum dicatat dikirim',
                    'pending' => 'Penawaran v'.$record->activeQuote->version.' · berlaku sampai '.$record->activeQuote->expires_at->format('d M'),
                    'deposit' => 'Kekurangan DP: Rp '.number_format(max(0, $record->order->minimumDeposit() - $record->order->paidAmount()), 0, ',', '.'),
                    default => 'Permintaan #'.$record->getKey().' · '.$record->created_at->diffForHumans(),
                };

                return [
                    'label' => $record->customer?->nama_customer ?? 'Pelanggan',
                    'detail' => $detail,
                    'url' => $kind === 'deposit'
                        ? OrderResource::getUrl('edit', ['record' => $record->order])
                        : RequestPesananResource::getUrl('index', ['tableAction' => $action, 'tableActionRecord' => $record->getKey()]),
                    'action' => match ($kind) {
                        'expired' => 'Perbarui penawaran',
                        'ready' => 'Catat pengiriman',
                        'pending' => auth()->user()?->can('approve-order-quote') ? 'Catat persetujuan' : 'Lihat penawaran',
                        'deposit' => auth()->user()?->can('verify-order-payment') ? 'Verifikasi pembayaran' : 'Lihat pembayaran',
                        default => 'Tindak lanjuti',
                    },
                ];
            }),
        ];
    }
}
