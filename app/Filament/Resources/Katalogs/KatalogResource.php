<?php

namespace App\Filament\Resources\Katalogs;

use App\Filament\Resources\Katalogs\Pages\ListKatalogs;
use App\Filament\Resources\Katalogs\Schemas\KatalogForm;
use App\Filament\Resources\Katalogs\Tables\KatalogsTable;
use App\Models\katalog as Katalog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KatalogResource extends Resource
{
    protected static ?string $model = Katalog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static string|UnitEnum|null $navigationGroup = 'Products & Materials';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'Product Catalog';

    protected static ?string $pluralModelLabel = 'Product Catalogs';

    protected static ?string $navigationLabel = 'Product Catalog';

    protected static ?string $recordTitleAttribute = 'nama_katalog';

    public static function form(Schema $schema): Schema
    {
        return KatalogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KatalogsTable::configure($table);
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
            'index' => ListKatalogs::route('/'),

        ];
    }
}
