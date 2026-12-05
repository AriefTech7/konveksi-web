<?php

namespace App\Filament\Resources\KategoriKeuangans;

use App\Filament\Resources\KategoriKeuangans\Pages\ListKategoriKeuangans;
use App\Filament\Resources\KategoriKeuangans\Schemas\KategoriKeuanganForm;
use App\Filament\Resources\KategoriKeuangans\Tables\KategoriKeuangansTable;
use App\Models\KategoriKeuangan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KategoriKeuanganResource extends Resource
{
    protected static ?string $model = KategoriKeuangan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Keuangan';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Kategori Keuangan';

    protected static ?string $modelLabel = 'Kategori Keuangan';

    protected static ?string $pluralModelLabel = 'Kategori Keuangan';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('viewAny', KategoriKeuangan::class) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return KategoriKeuanganForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KategoriKeuangansTable::configure($table);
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
            'index' => ListKategoriKeuangans::route('/'),

        ];
    }
}
