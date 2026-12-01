<?php

namespace App\Filament\Resources\KatalogBahans\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KatalogBahansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_bahan')
                    ->label('Nama Bahan')
                    ->searchable(),
                TextColumn::make('kualitas_bahan')
                    ->label('Kualitas Bahan')
                    ->searchable(),
                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->searchable(),
                ImageColumn::make('gambar_bahan')
                    ->disk('public')
                    ->label('Gambar')
                    ->square()
                    ->visibility('public'),
                TextColumn::make('status_ketersediaan')
                    ->label('Status Ketersediaan')
                    ->formatStateUsing(fn (string $state): string => str($state)->replace('_', ' ')->title()),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modal()
                    ->modalHeading('Ubah Katalog Bahan')
                    ->modalSubmitAction(
                        fn (Action $action) => $action
                            ->label('Simpan')
                            ->icon('heroicon-o-check')
                            ->color('success')
                    )
                    ->modalCancelAction(
                        fn (Action $action) => $action
                            ->label('Batal')
                            ->color('danger')
                    ),
                DeleteAction::make()
                    ->label('Delete'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
