<?php

namespace App\Filament\Widgets;

use App\Models\TransaksiKeuangan;
use App\Support\FinancePeriod;
use Carbon\CarbonImmutable;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class FinanceCashflowChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Tren Pemasukan dan Pengeluaran';

    protected ?string $maxHeight = '320px';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        [$start, $end] = FinancePeriod::range($this->pageFilters ?? []);
        $granularity = in_array($this->pageFilters['granularity'] ?? null, ['daily', 'monthly'], true)
            ? $this->pageFilters['granularity']
            : 'daily';
        $periodFormat = $granularity === 'monthly' ? 'Y-m' : 'Y-m-d';
        $totals = TransaksiKeuangan::query()
            ->whereDate('tanggal_transaksi', '>=', $start->toDateString())
            ->whereDate('tanggal_transaksi', '<=', $end->toDateString())
            ->selectRaw('tanggal_transaksi, jenis, SUM(nominal) as total')
            ->groupBy('tanggal_transaksi', 'jenis')
            ->get();
        $groups = [];

        foreach ($totals as $total) {
            $key = CarbonImmutable::parse($total->tanggal_transaksi)->format($periodFormat);
            $groups[$key][$total->jenis] = ($groups[$key][$total->jenis] ?? 0) + (int) $total->total;
        }

        $labels = [];
        $income = [];
        $expense = [];
        $cursor = $granularity === 'monthly' ? $start->startOfMonth() : $start;
        $endCursor = $granularity === 'monthly' ? $end->startOfMonth() : $end;

        while ($cursor <= $endCursor) {
            $key = $cursor->format($periodFormat);
            $labels[] = $granularity === 'monthly' ? $cursor->format('M Y') : $cursor->format('d M');
            $income[] = $groups[$key]['pemasukan'] ?? 0;
            $expense[] = $groups[$key]['pengeluaran'] ?? 0;
            $cursor = $granularity === 'monthly' ? $cursor->addMonth() : $cursor->addDay();
        }

        return [
            'datasets' => [
                ['label' => 'Pemasukan', 'data' => $income, 'borderColor' => '#16a34a'],
                ['label' => 'Pengeluaran', 'data' => $expense, 'borderColor' => '#dc2626'],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
