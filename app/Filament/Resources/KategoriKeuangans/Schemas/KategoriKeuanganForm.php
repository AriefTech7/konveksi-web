<?php

namespace App\Filament\Resources\KategoriKeuangans\Schemas;

use App\Models\KategoriKeuangan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class KategoriKeuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')->label('Nama Kategori')->required()->maxLength(100),
                Select::make('jenis')->label('Jenis')->options([
                    'pemasukan' => 'Pemasukan',
                    'pengeluaran' => 'Pengeluaran',
                ])->required()->native(false)
                    ->disabled(fn (?KategoriKeuangan $record): bool => $record?->transaksi()->exists() ?? false),
                Toggle::make('aktif')->label('Aktif')->default(true),
            ]);
    }
}
