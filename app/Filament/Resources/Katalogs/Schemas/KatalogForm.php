<?php

namespace App\Filament\Resources\Katalogs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class KatalogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk')
                    ->description('Isi nama, kategori, dan deskripsi produk.')
                    ->schema([
                        TextInput::make('nama_katalog')
                            ->label('Nama Katalog')
                            ->required(),
                        Select::make('kategori_id')
                            ->label('Kategori Produk')
                            ->relationship('kategori', 'nama_kategori')
                            ->preload()
                            ->required(),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(5)
                            ->columnSpanFull()
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Harga dan Produksi')
                    ->description('Tentukan harga, jumlah minimum pesanan, dan perkiraan waktu produksi.')
                    ->schema([
                        TextInput::make('harga')
                            ->label('Harga')
                            ->numeric()
                            ->prefix('Rp')
                            ->mask(RawJs::make('$money($input, \',\', \'.\', 0)'))
                            ->stripCharacters('.')
                            ->required(),
                        TextInput::make('minimum_order')
                            ->label('Pesanan Minimum')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->step(1)
                            ->suffix('pcs')
                            ->required(),
                        TextInput::make('estimasi_produk')
                            ->label('Estimasi Produksi')
                            ->numeric()
                            ->required()
                            ->suffix('hari'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Gambar Produk')
                    ->description('Unggah gambar utama yang akan ditampilkan di katalog.')
                    ->schema([
                        FileUpload::make('gambar_katalog')
                            ->label('Gambar Katalog')
                            ->image()
                            ->required()
                            ->disk('public')
                            ->directory('katalog')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
