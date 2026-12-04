<?php

namespace App\Filament\Resources\TransaksiKeuangans\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuditsRelationManager extends RelationManager
{
    protected static string $relationship = 'audits';

    protected static ?string $title = 'Riwayat Perubahan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('aksi')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('aksi')
            ->columns([
                TextColumn::make('terjadi_pada')->label('Waktu')->dateTime()->sortable(),
                TextColumn::make('aksi')->label('Aksi')->badge(),
                TextColumn::make('actor.name')->label('Oleh')->placeholder('Sistem'),
                TextColumn::make('sebelum')->label('Sebelum')->formatStateUsing(fn (?array $state): string => $state ? json_encode($state, JSON_UNESCAPED_UNICODE) : '—')->limit(60),
                TextColumn::make('sesudah')->label('Sesudah')->formatStateUsing(fn (?array $state): string => $state ? json_encode($state, JSON_UNESCAPED_UNICODE) : '—')->limit(60),
            ])
            ->filters([])
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
