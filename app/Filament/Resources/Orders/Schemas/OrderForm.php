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
                                Section::make('Permintaan Awal')
                                    ->schema([
                                        TextInput::make('nomor_order')->label('Nomor Order')->disabled()->dehydrated(false),
                                        TextInput::make('request_id')->label('ID Request')->disabled()->dehydrated(false),
                                        TextEntry::make('requestPesanan.customer.nama_customer')->label('Pelanggan'),
                                        TextEntry::make('requestPesanan.customer.nomor_whatsapp')->label('WhatsApp'),
                                        TextEntry::make('requestPesanan.jumlah_pesanan')->label('Jumlah Awal'),
                                        TextEntry::make('requestPesanan.ukuran_detail')->label('Ukuran Awal')->placeholder('Belum diisi'),
                                        TextEntry::make('requestPesanan.deskripsi_kebutuhan')->label('Catatan Pemesan')->columnSpanFull()->placeholder('Belum diisi'),
                                    ])
                                    ->columns(2),
                                Section::make('Pembayaran')
                                    ->schema([
                                        TextEntry::make('agreement_total')->label('Harga Kesepakatan')->state(fn (?Order $record): int => (int) $record?->total_harga)->money('IDR'),
                                        TextEntry::make('paid_total')->label('Sudah Dibayar')->state(fn (?Order $record): int => $record?->paidAmount() ?? 0)->money('IDR'),
                                        TextEntry::make('minimum_deposit')->label('Minimum DP 30%')->state(fn (?Order $record): int => $record?->minimumDeposit() ?? 0)->money('IDR'),
                                        TextEntry::make('remaining_total')->label('Sisa Tagihan')->state(fn (?Order $record): int => max(0, (int) $record?->total_harga - ($record?->paidAmount() ?? 0)))->money('IDR'),
                                        TextEntry::make('deposit_status')->label('Status DP')
                                            ->state(fn (?Order $record): string => $record && $record->total_harga > 0 && $record->paidAmount() >= $record->minimumDeposit()
                                                ? 'DP terpenuhi' : 'DP belum cukup. Produksi belum dapat dilanjutkan.')
                                            ->columnSpanFull(),
                                    ])->columns(2)
                                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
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
                                    ->visible(fn (?Order $record): bool => $record !== null && (auth()->user()?->isAdmin() ?? false)),
                            ]),
                        Section::make('Detail Final Order')
                            ->description(fn (?Order $record): ?string => $record?->quote_id
                                ? 'Sesuai penawaran yang disetujui pelanggan. Revisi hanya sebelum pembayaran pertama.'
                                : null)
                            ->disabled(fn (?Order $record): bool => filled($record?->quote_id))
                            ->schema([
                                Select::make('katalog_id')->label('Produk')->options(fn (): array => katalog::query()->orderBy('nama_katalog')->pluck('nama_katalog', 'katalog_id')->all())->searchable()->required(),
                                Select::make('bahan_id')->label('Bahan')->options(fn (): array => katalog_bahan::query()->orderBy('nama_bahan')->pluck('nama_bahan', 'bahan_id')->all())->searchable()->nullable(),
                                TextInput::make('jumlah_pesanan')->label('Jumlah')->integer()->minValue(1)->required(),
                                TextInput::make('total_harga')
                                    ->label('Total Harga Kesepakatan (Rp)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->nullable()
                                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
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
