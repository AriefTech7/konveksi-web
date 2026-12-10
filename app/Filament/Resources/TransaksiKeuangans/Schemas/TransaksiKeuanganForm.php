<?php

namespace App\Filament\Resources\TransaksiKeuangans\Schemas;

use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\TransaksiKeuangan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class TransaksiKeuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Transaksi')
                    ->schema([
                        Hidden::make('payment_key')->default(fn (): string => (string) Str::uuid()),
                        Select::make('jenis')
                            ->label('Jenis')
                            ->options(['pemasukan' => 'Pemasukan', 'pengeluaran' => 'Pengeluaran'])
                            ->live()
                            ->afterStateUpdated(function (Set $set): void {
                                $set('kategori_keuangan_id', null);
                                $set('order_id', null);
                            })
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
                        Select::make('order_id')
                            ->label('Nomor Order')
                            ->relationship(
                                name: 'order',
                                titleAttribute: 'nomor_order',
                                modifyQueryUsing: fn (Builder $query): Builder => $query
                                    ->when(! (auth()->user()?->can('verify-order-payment') ?? false), fn (Builder $query): Builder => $query->whereNull('quote_id'))
                                    ->where('status', '!=', 'dibatalkan')
                                    ->where(fn (Builder $query): Builder => $query->where('status', '!=', 'draft')
                                        ->orWhereHas('quote', fn (Builder $quote): Builder => $quote->where('status', 'approved')))
                                    ->where('total_harga', '>', 0),
                            )
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->visible(fn (Get $get): bool => $get('jenis') === 'pemasukan')
                            ->disabled(fn (?TransaksiKeuangan $record): bool => filled($record?->order_id))
                            ->helperText('Draft penawaran yang disetujui juga bisa menerima DP. Pencatatan berarti pembayaran sudah diverifikasi.'),
                        TextInput::make('referensi')->label('Referensi/Bukti Pembayaran')->maxLength(255)
                            ->required(fn (Get $get): bool => filled(Order::query()->find($get('order_id'))?->quote_id)),
                        Textarea::make('correction_reason')->label('Alasan Koreksi')
                            ->visible(fn (?TransaksiKeuangan $record): bool => filled($record?->order?->quote_id))
                            ->required()->maxLength(2000),
                        Textarea::make('deskripsi')->label('Deskripsi/Catatan')->helperText('Opsional. Jelaskan singkat tujuan transaksi.')->rows(3)->nullable()->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
