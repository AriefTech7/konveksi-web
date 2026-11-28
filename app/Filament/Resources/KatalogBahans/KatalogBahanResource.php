<?php

namespace App\Filament\Resources\KatalogBahans;

use App\Filament\Resources\KatalogBahans\Pages\ListKatalogBahans;
use App\Filament\Resources\KatalogBahans\Schemas\KatalogBahanForm;
use App\Filament\Resources\KatalogBahans\Tables\KatalogBahansTable;
use App\Models\katalog_bahan as KatalogBahan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KatalogBahanResource extends Resource
{
    protected static ?string $model = KatalogBahan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static string|UnitEnum|null $navigationGroup = 'Products & Materials';

    protected static ?int $navigationSort = 30;

    protected static ?string $modelLabel = 'Material Catalog';

    protected static ?string $pluralModelLabel = 'Material Catalogs';

    protected static ?string $navigationLabel = 'Material Catalog';

    protected static ?string $recordTitleAttribute = 'nama_bahan';

    public static function form(Schema $schema): Schema
    {
        return KatalogBahanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KatalogBahansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKatalogBahans::route('/'),
        ];
    }
}
