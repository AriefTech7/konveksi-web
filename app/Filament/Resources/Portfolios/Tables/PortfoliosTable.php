<?php

namespace App\Filament\Resources\Portfolios\Tables;

use Filament\Actions\Action;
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

class PortfoliosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('nama_portofolio')
                    ->label('Nama Portofolio')
                    ->searchable(),
                TextColumn::make('deskripsi_portofolio')
                    ->visibleFrom('md')
                    ->label('Deskripsi Portofolio')
                    ->limit(60),
                TextColumn::make('kategori.nama_kategori')
                    ->label('Kategori Portofolio'),
                ImageColumn::make('gambar_portofolio')
                    ->alt('Portofolio Cosmos')
                    ->label('Gambar Portofolio')
                    ->visibility('public')
                    ->disk('public'),
            ])
            ->filters([
                //
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                ViewAction::make()
                    ->label('Detail')
                    ->schema([
                        TextEntry::make('nama_portofolio')->label('Nama Portofolio'),
                        TextEntry::make('kategori.nama_kategori')->label('Kategori Portofolio'),
                        TextEntry::make('deskripsi_portofolio')->label('Deskripsi Portofolio'),
                        ImageEntry::make('gambar_portofolio')->label('Gambar Portofolio')->disk('public'),
                    ]),
                EditAction::make()
                    ->label('Ubah')
                    ->modal()
                    ->modalHeading('Ubah Portofolio')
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
                    ->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
