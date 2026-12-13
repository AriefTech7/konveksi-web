<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make('Order Aktif', Order::query()->whereIn('status', ['menunggu_pembayaran', 'produksi'])->count())
                ->description('Terkonfirmasi, belum selesai')
                ->url(OrderResource::getUrl('index', [
                    'filters' => ['aktif' => ['isActive' => true]],
                ])),
            Stat::make('Draft Internal', Order::query()->where('status', 'draft')->count())
                ->description('Belum menjadi order terkonfirmasi')
                ->url(OrderResource::getUrl('index', [
                    'filters' => ['status' => ['value' => 'draft']],
                ])),
            Stat::make('Dalam Produksi', Order::query()->where('status', 'produksi')->count())
                ->description('Pekerjaan produksi berjalan')
                ->url(OrderResource::getUrl('index', [
                    'filters' => ['status' => ['value' => 'produksi']],
                ])),
        ];
    }
}
