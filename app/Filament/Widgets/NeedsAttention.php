<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\RequestPesanans\RequestPesananResource;
use App\Models\Order;
use App\Models\RequestPesanan;
use Filament\Widgets\Widget;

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
        return [
            'requests' => RequestPesanan::query()
                ->with('customer')
                ->where('status', 'baru')
                ->latest()
                ->limit(3)
                ->get(),
            'orders' => Order::query()
                ->with('requestPesanan.customer')
                ->dueSoon()
                ->orderBy('deadline_produksi')
                ->limit(3)
                ->get(),
            'requestsUrl' => RequestPesananResource::getUrl('index', [
                'filters' => ['status' => ['value' => 'baru']],
            ]),
            'ordersUrl' => OrderResource::getUrl('index', [
                'filters' => ['deadline_mendekat' => ['isActive' => true]],
            ]),
        ];
    }
}
