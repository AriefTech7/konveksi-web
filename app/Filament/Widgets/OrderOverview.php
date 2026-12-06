<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 1,
        'xl' => 3,
    ];

    protected function getStats(): array
    {
        return [
            Stat::make('Total Order', Order::query()->count())
                ->description('Order yang sudah dibuat')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('info')
                ->url(OrderResource::getUrl('index')),
            Stat::make('Dalam Produksi', Order::query()->where('status', 'produksi')->count())
                ->description('Sedang dikerjakan')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('primary')
                ->url(OrderResource::getUrl('index', [
                    'filters' => ['status' => ['value' => 'produksi']],
                ])),
            Stat::make('Deadline Produksi 7 Hari', Order::dueSoon()->count())
                ->description('Perlu dipantau')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->url(OrderResource::getUrl('index', [
                    'filters' => ['deadline_mendekat' => ['isActive' => true]],
                ])),
        ];
    }
}
