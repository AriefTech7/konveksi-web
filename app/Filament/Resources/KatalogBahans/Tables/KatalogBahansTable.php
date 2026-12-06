<?php

namespace App\Filament\Resources\KatalogBahans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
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
                    ->searchable()
                    ->limit(55),
                ImageColumn::make('gambar_bahan')
                    ->disk('public')
                    ->label('Gambar')
                    ->square()
                    ->visibility('public'),
                TextColumn::make('status_ketersediaan')
                    ->label('Status Ketersediaan')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'perlu_konfirmasi' => 'Perlu Konfirmasi',
                        'tersedia' => 'Tersedia',
                        'tidak_tersedia' => 'Tidak Tersedia',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'perlu_konfirmasi' => 'warning',
                        'tersedia' => 'success',
                        'tidak_tersedia' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status_ketersediaan')
                    ->label('Status Ketersediaan')
                    ->options([
                        'perlu_konfirmasi' => 'Perlu Konfirmasi',
                        'tersedia' => 'Tersedia',
                        'tidak_tersedia' => 'Tidak Tersedia',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->modal(),
                DeleteAction::make()
                    ->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
