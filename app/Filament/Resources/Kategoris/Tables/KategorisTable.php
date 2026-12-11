<?php

namespace App\Filament\Resources\Kategoris\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KategorisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('nama_kategori')
                    ->label('Nama Kategori')
                    ->searchable(),
                TextColumn::make('deskripsi_kategori')
                    ->visibleFrom('md')
                    ->label('Deskripsi Kategori')
                    ->searchable(),
                ImageColumn::make('gambar_kategori')
                    ->disk('public')
                    ->label('Gambar Kategori')
                    ->visibility('public'),
            ])
            ->filters([
                //
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                ViewAction::make()
                    ->label('Detail')
                    ->schema([
                        TextEntry::make('nama_kategori')->label('Nama Kategori'),
                        TextEntry::make('deskripsi_kategori')->label('Deskripsi Kategori'),
                        ImageEntry::make('gambar_kategori')->label('Gambar Kategori')->disk('public'),
                    ]),
                EditAction::make()
                    ->label('Ubah')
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
