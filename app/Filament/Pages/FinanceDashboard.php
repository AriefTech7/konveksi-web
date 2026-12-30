<?php

namespace App\Filament\Pages;

use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Filament\Widgets\FinanceCashflowChart;
use App\Filament\Widgets\FinanceOverview;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class FinanceDashboard extends Dashboard
{
    use HasFiltersForm;

    protected static string $routePath = '/keuangan';

    protected static string|UnitEnum|null $navigationGroup = 'Keuangan';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Ringkasan Keuangan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('openLedger')
                ->label('Buka Buku Transaksi')
                ->icon('heroicon-o-clipboard-document-list')
                ->url(TransaksiKeuanganResource::getUrl('index')),
        ];
    }

    public function getTitle(): string
    {
        return 'Ringkasan Keuangan';
    }

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Filter Periode')
                ->icon('heroicon-o-funnel')
                ->compact()
                ->columns([
                    'default' => 1,
                    'md' => 3,
                ])
                ->columnSpanFull()
                ->schema([
                    DatePicker::make('startDate')
                        ->label('Dari')
                        ->default(now()->startOfMonth()->toDateString())
                        ->native(false)
                        ->displayFormat('d M Y')
                        ->required(),

                    DatePicker::make('endDate')
                        ->label('Sampai')
                        ->default(today()->toDateString())
                        ->native(false)
                        ->displayFormat('d M Y')
                        ->required(),

                    Select::make('granularity')
                        ->label('Pengelompokan Grafik')
                        ->options([
                            'daily' => 'Harian',
                            'monthly' => 'Bulanan',
                        ])
                        ->default('daily')
                        ->native(false)
                        ->required(),
                ]),
        ]);
    }

    public function getWidgets(): array
    {
        return [
            FinanceOverview::class,
            FinanceCashflowChart::class,
        ];
    }
}
