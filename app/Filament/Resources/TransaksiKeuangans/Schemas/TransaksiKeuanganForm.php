<?php

namespace App\Filament\Resources\TransaksiKeuangans\Schemas;

use App\Models\KategoriKeuangan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TransaksiKeuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Transaksi')
                    ->schema([
                        Select::make('jenis')
                            ->label('Jenis')
                            ->options(['pemasukan' => 'Pemasukan', 'pengeluaran' => 'Pengeluaran'])
                            ->live()
                            ->afterStateUpdated(fn (Set $set): mixed => $set('kategori_keuangan_id', null))
                            ->required(),
                        Select::make('kategori_keuangan_id')
                            ->label('Kategori')
                            ->options(fn (Get $get): array => KategoriKeuangan::query()
                                ->where('jenis', $get('jenis'))
                                ->where(fn ($query) => $query
                                    ->where('aktif', true)
                                    ->orWhereKey($get('kategori_keuangan_id')))
                                ->orderBy('nama')
                                ->pluck('nama', 'id')
                                ->all())
                            ->searchable()
                            ->required(),
                        TextInput::make('nominal')->label('Nominal (Rp)')->numeric()->minValue(1)->required(),
                        DatePicker::make('tanggal_transaksi')->label('Tanggal Transaksi')->default(today())->required(),
                        Select::make('metode_pembayaran')
                            ->label('Metode Pembayaran')
                            ->options(['transfer' => 'Transfer', 'tunai' => 'Tunai', 'lainnya' => 'Lainnya'])
                            ->nullable(),
                        TextInput::make('referensi')->label('Referensi')->maxLength(255)->nullable(),
                        Textarea::make('deskripsi')->label('Deskripsi/Catatan')->rows(3)->nullable()->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
