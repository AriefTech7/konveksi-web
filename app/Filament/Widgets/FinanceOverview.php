<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Models\TransaksiKeuangan;
use App\Support\FinancePeriod;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    // protected ?string $heading = 'Arus Kas';

    // protected ?string $description = 'Ringkasan pencatatan operasional, bukan laporan akuntansi penuh.';

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        [$start, $end] = FinancePeriod::range($this->pageFilters ?? []);
        $totals = TransaksiKeuangan::query()
            ->whereDate('tanggal_transaksi', '>=', $start->toDateString())
            ->whereDate('tanggal_transaksi', '<=', $end->toDateString())
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN jenis = ? THEN nominal ELSE 0 END), 0) as pemasukan, COALESCE(SUM(CASE WHEN jenis = ? THEN nominal ELSE 0 END), 0) as pengeluaran',
                ['pemasukan', 'pengeluaran'],
            )
            ->first();
        $income = (int) $totals->pemasukan;
        $expense = (int) $totals->pengeluaran;
        $url = TransaksiKeuanganResource::getUrl('index').'?'.http_build_query([
            'tableFilters' => [
                'periode' => [
                    'dari' => $start->toDateString(),
                    'sampai' => $end->toDateString(),
                ],
            ],
        ]);

        return [
            Stat::make('Pemasukan', 'Rp '.number_format($income, 0, ',', '.'))
                ->description('Pembayaran dan pemasukan lain')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->url($url),
            Stat::make('Pengeluaran', 'Rp '.number_format($expense, 0, ',', '.'))
                ->description('Biaya operasional tercatat')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger')
                ->url($url),
            Stat::make('Arus Kas Bersih', 'Rp '.number_format($income - $expense, 0, ',', '.'))
                ->description('Pemasukan dikurangi pengeluaran')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary')
                ->url($url),
        ];
    }
}
