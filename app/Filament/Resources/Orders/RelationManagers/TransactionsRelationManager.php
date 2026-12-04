<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transactions';

    protected static ?string $title = 'Riwayat Pembayaran';

    protected static bool $isLazy = false;

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return true;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nominal')->disabled(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nominal')
            ->columns([
                TextColumn::make('tanggal_transaksi')->label('Tanggal')->date()->sortable(),
                TextColumn::make('nominal')->label('Nominal')->money('IDR'),
                TextColumn::make('metode_pembayaran')->label('Metode'),
                TextColumn::make('referensi')->label('Referensi')->placeholder('—'),
                TextColumn::make('creator.name')->label('Dicatat oleh'),
            ])
            ->filters([])
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
