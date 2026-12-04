<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\FinanceDashboard;
use App\Models\TransaksiKeuangan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceActivityOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected function getStats(): array
    {
        $transactionCount = TransaksiKeuangan::query()
            ->whereDate('tanggal_transaksi', '>=', now()->startOfMonth()->toDateString())
            ->whereDate('tanggal_transaksi', '<=', today()->toDateString())
            ->count();

        return [
            Stat::make('Transaksi Bulan Ini', $transactionCount)
                ->description('Lihat ringkasan keuangan terperinci')
                ->descriptionIcon('heroicon-m-arrow-top-right-on-square')
                ->color('primary')
                ->url(FinanceDashboard::getUrl()),
        ];
    }
}
