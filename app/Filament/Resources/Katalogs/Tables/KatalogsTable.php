<?php

namespace App\Filament\Resources\Katalogs\Tables;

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

class KatalogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('nama_katalog')
                    ->label('Nama Katalog')
                    ->searchable(),
                TextColumn::make('kategori.nama_kategori')
                    ->label('Kategori Produk')
                    ->searchable(),
                TextColumn::make('harga')
                    ->label('Harga')
                    ->searchable(),
                TextColumn::make('deskripsi')
                    ->visibleFrom('md')
                    ->label('Deskripsi')
                    ->searchable()
                    ->limit(50),
                ImageColumn::make('gambar_katalog')
                    ->disk('public')
                    ->label('Gambar')
                    ->visibility('public'),
                TextColumn::make('minimum_order')
                    ->visibleFrom('md')
                    ->label('Minimum Order')
                    ->searchable(),
                TextColumn::make('estimasi_produk')
                    ->visibleFrom('md')
                    ->label('Estimasi Produk')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                ViewAction::make()
                    ->label('Detail')
                    ->schema([
                        TextEntry::make('nama_katalog')->label('Nama Katalog'),
                        TextEntry::make('kategori.nama_kategori')->label('Kategori Produk'),
                        TextEntry::make('harga')->label('Harga')->money('IDR'),
                        TextEntry::make('deskripsi')->label('Deskripsi'),
                        TextEntry::make('minimum_order')->label('Minimum Order'),
                        TextEntry::make('estimasi_produk')->label('Estimasi Produk'),
                        ImageEntry::make('gambar_katalog')->label('Gambar')->disk('public'),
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
