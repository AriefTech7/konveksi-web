<?php

namespace App\Filament\Resources\KategoriKeuangans\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KategoriKeuangansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('nama')->label('Kategori')->searchable()->sortable(),
                TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pemasukan' => 'success',
                        'pengeluaran' => 'danger',
                        default => 'gray',
                    }),
                IconColumn::make('aktif')->label('Aktif')->boolean(),
            ])
            ->filters([
                SelectFilter::make('jenis')->options([
                    'pemasukan' => 'Pemasukan',
                    'pengeluaran' => 'Pengeluaran',
                ]),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                EditAction::make()
                    ->label('Ubah')
                    ->modal(),
                DeleteAction::make()
                    ->label('Hapus'),
            ])
            ->toolbarActions([]);
    }
}
