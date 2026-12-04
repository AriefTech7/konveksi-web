<?php

namespace App\Filament\Resources\Kategoris\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KategoriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Kategori')
                    ->description('Berikan nama dan deskripsi kategori produk.')
                    ->schema([
                        TextInput::make('nama_kategori')
                            ->label('Nama Kategori')
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('deskripsi_kategori')
                            ->label('Deskripsi Kategori')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Gambar Kategori')
                    ->description('Unggah gambar yang mewakili kategori ini.')
                    ->schema([
                        FileUpload::make('gambar_kategori')
                            ->label('Gambar Kategori')
                            ->image()
                            ->disk('public')
                            ->directory('kategori')
                            ->visibility('public')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
