<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\Order;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(['default' => 1, 'lg' => 2])
                    ->schema([
                        Grid::make(1)
                            ->extraAttributes(['style' => 'align-self: start'])
                            ->schema([
                                Section::make('Referensi Request')
                                    ->description(fn (?Order $record): string => $record
                                        ? "Request #{$record->request_id} · {$record->requestPesanan->customer->nama_customer} · WhatsApp {$record->requestPesanan->customer->nomor_whatsapp}"
                                        : 'Order dibuat melalui konversi request.')
                                    ->schema([
                                        TextInput::make('nomor_order')->label('Nomor Order')->disabled()->dehydrated(false),
                                        TextInput::make('request_id')->label('ID Request')->disabled()->dehydrated(false),
                                    ])->description(fn (?Order $record): string => $record
                                        ? "Data request awal — produk: {$record->requestPesanan->katalog->nama_katalog}; bahan: ".($record->requestPesanan->bahan?->nama_bahan ?? 'Belum dipilih')."; jumlah: {$record->requestPesanan->jumlah_pesanan}; ukuran: ".($record->requestPesanan->ukuran_detail ?? '-').'; deskripsi: '.($record->requestPesanan->deskripsi_kebutuhan ?? '-')
                                        : 'Order dibuat melalui konversi request.')
                                    ->columns(2),
                                Section::make('Pembayaran')
                                    ->description(function (?Order $record): string {
                                        if (! $record) {
                                            return 'Simpan Order terlebih dahulu untuk mencatat pembayaran.';
                                        }

                                        $paid = (int) $record->transactions()->where('jenis', 'pemasukan')->sum('nominal');

                                        return 'Harga kesepakatan: Rp '.number_format((int) $record->total_harga, 0, ',', '.')
                                            .' · Sudah dibayar: Rp '.number_format($paid, 0, ',', '.')
                                            .' · Sisa: Rp '.number_format(max(0, (int) $record->total_harga - $paid), 0, ',', '.');
                                    })
                                    ->visible(fn (): bool => auth()->check()),
                                Section::make('Riwayat Pembayaran')
                                    ->schema([
                                        RepeatableEntry::make('transactions')
                                            ->hiddenLabel()
                                            ->state(fn (?Order $record): array => $record?->transactions()
                                                ->with('creator')
                                                ->orderByDesc('tanggal_transaksi')
                                                ->orderByDesc('id')
                                                ->get()
                                                ->all() ?? [])
                                            ->schema([
                                                TextEntry::make('tanggal_transaksi')->label('Tanggal')->date(),
                                                TextEntry::make('nominal')->label('Nominal')->money('IDR'),
                                                TextEntry::make('metode_pembayaran')->label('Metode')->placeholder('—'),
                                                TextEntry::make('referensi')->label('Referensi')->placeholder('—'),
                                                TextEntry::make('creator.name')->label('Dicatat oleh')->placeholder('—'),
                                            ])
                                            ->columns(['default' => 1, 'xl' => 2]),
                                    ])
                                    ->visible(fn (?Order $record): bool => $record !== null && auth()->check()),
                            ]),
                        Section::make('Detail Final Order')
                            ->schema([
                                Select::make('katalog_id')->label('Produk')->options(fn (): array => katalog::query()->orderBy('nama_katalog')->pluck('nama_katalog', 'katalog_id')->all())->searchable()->required(),
                                Select::make('bahan_id')->label('Bahan')->options(fn (): array => katalog_bahan::query()->orderBy('nama_bahan')->pluck('nama_bahan', 'bahan_id')->all())->searchable()->nullable(),
                                TextInput::make('jumlah_pesanan')->label('Jumlah')->numeric()->minValue(1)->required(),
                                TextInput::make('total_harga')
                                    ->label('Total Harga Kesepakatan (Rp)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->nullable()
                                    ->disabled(fn (?Order $record): bool => $record?->transactions()->where('jenis', 'pemasukan')->exists() ?? false),
                                DatePicker::make('deadline_produksi')->label('Deadline Produksi')->native(false)->nullable(),
                                Textarea::make('ukuran_detail')->label('Detail Ukuran')->rows(3)->nullable(),
                                Textarea::make('deskripsi_kebutuhan')->label('Deskripsi Final')->rows(4)->nullable(),
                                Toggle::make('requires_custom_process')
                                    ->label('Perlu Sablon/Bordir/Custom')
                                    ->helperText('Aktifkan jika ada proses custom di tahap produksi.')
                                    ->disabled(fn (?Order $record): bool => in_array($record?->status, ['produksi', 'selesai', 'dibatalkan'], true)),
                                TextInput::make('file_desain')->label('File Desain')->disabled()->dehydrated(false),
                            ])->columns(2),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
