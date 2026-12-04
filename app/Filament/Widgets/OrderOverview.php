<?php

namespace App\Filament\Widgets;

use App\Models\RequestPesanan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 2,
    ];

    protected function getStats(): array
    {
        return [
            Stat::make('Pesanan Baru', RequestPesanan::query()->where('status', 'baru')->count())
                ->description('Menunggu ditinjau')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color('info'),
            Stat::make('Dalam Proses', RequestPesanan::query()->where('status', 'diproses')->count())
                ->description('Sedang dikerjakan')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('primary'),
            Stat::make('Deadline 7 Hari', RequestPesanan::dueSoon()->count())
                ->description('Perlu dipantau')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
