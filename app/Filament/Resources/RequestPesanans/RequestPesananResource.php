<?php

namespace App\Filament\Resources\RequestPesanans;

use App\Filament\Resources\RequestPesanans\Pages\ListRequestPesanans;
use App\Filament\Resources\RequestPesanans\Schemas\RequestPesananForm;
use App\Filament\Resources\RequestPesanans\Tables\RequestPesanansTable;
use App\Models\RequestPesanan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use UnitEnum;

class RequestPesananResource extends Resource
{
    protected static ?string $model = RequestPesanan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Permintaan Pesanan';

    protected static ?string $pluralModelLabel = 'Permintaan Pesanan';

    protected static ?string $recordTitleAttribute = 'request_id';

    public static function getNavigationBadge(): ?string
    {
        $newRequestsCount = RequestPesanan::query()->where('status', 'baru')->count();

        return $newRequestsCount > 0 ? (string) $newRequestsCount : null;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([
            'customer', 'katalog', 'bahan', 'order',
            'activeQuote' => fn (BelongsTo $query): BelongsTo => $query->withExists('deliveries'),
        ]);
    }

    public static function form(Schema $schema): Schema
    {
        return RequestPesananForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RequestPesanansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRequestPesanans::route('/'),
        ];
    }
}
