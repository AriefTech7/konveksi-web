<?php

namespace App\Filament\Resources\TransaksiKeuangans\RelationManagers;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\KeyValueEntry;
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
            ->recordAction('detail')
            ->defaultSort('id', 'desc')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('terjadi_pada')->label('Waktu')->dateTime()->sortable(),
                TextColumn::make('aksi')->label('Jenis Perubahan')->badge(),
                TextColumn::make('actor.name')->label('Oleh')->placeholder('Sistem'),
            ])
            ->filters([])
            ->headerActions([])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                Action::make('detail')
                    ->label('Detail')
                    ->modalHeading('Detail Perubahan')
                    ->modalWidth('3xl')
                    ->schema([
                        KeyValueEntry::make('sebelum')->label('Sebelum')->placeholder('—'),
                        KeyValueEntry::make('sesudah')->label('Sesudah')->placeholder('—'),
                    ])
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
            ])
            ->toolbarActions([]);
    }
}
