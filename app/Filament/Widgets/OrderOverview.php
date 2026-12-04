<?php

namespace App\Filament\Widgets;

use App\Models\RequestPesanan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrderOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pesanan Baru', RequestPesanan::query()->where('status', 'baru')->count()),
            Stat::make('Dalam Proses', RequestPesanan::query()->where('status', 'diproses')->count()),
            Stat::make('Deadline 7 Hari', RequestPesanan::dueSoon()->count()),
        ];
    }
}
