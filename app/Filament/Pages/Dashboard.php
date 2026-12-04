<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\FinanceActivityOverview;
use App\Filament\Widgets\OrderOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getTitle(): string
    {
        return 'Ringkasan Usaha';
    }

    public function getSubheading(): ?string
    {
        return 'Pantau pesanan, arus kas, dan aktivitas usaha dalam satu tempat.';
    }

    public function getWidgets(): array
    {
        return [
            OrderOverview::class,
            FinanceActivityOverview::class,
        ];
    }

    public function getColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 3,
        ];
    }
}
