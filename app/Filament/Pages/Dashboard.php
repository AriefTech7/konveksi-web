<?php

namespace App\Filament\Pages;

use App\Filament\Resources\RequestPesanans\RequestPesananResource;
use App\Filament\Widgets\FinanceActivityOverview;
use App\Filament\Widgets\LatestOrders;
use App\Filament\Widgets\NeedsAttention;
use App\Filament\Widgets\OrderOverview;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $breadcrumb = 'Dashboard';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('requests')
                ->label('Lihat Permintaan')
                ->icon('heroicon-o-arrow-right')
                ->url(RequestPesananResource::getUrl('index')),
        ];
    }

    public function getTitle(): string
    {
        return 'Ringkasan Usaha';
    }

    public function getPageClasses(): array
    {
        return ['fi-dashboard-overview'];
    }

    public function getWidgets(): array
    {
        return [
            OrderOverview::class,
            FinanceActivityOverview::class,
            NeedsAttention::class,
            LatestOrders::class,
        ];
    }

    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
            'xl' => 4,
        ];
    }
}
