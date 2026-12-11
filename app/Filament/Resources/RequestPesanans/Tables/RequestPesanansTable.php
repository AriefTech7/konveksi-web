<?php

namespace App\Filament\Resources\RequestPesanans\Tables;

use App\Filament\Resources\RequestPesanans\Schemas\QuotationActions;
use App\Models\RequestPesanan;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RequestPesanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('reference')->label('Referensi')
                    ->state(fn (RequestPesanan $record): string => $record->reference())
                    ->copyable()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        if (preg_match('/^(?:REQ-)?0*([1-9][0-9]*)$/i', trim($search), $matches) !== 1) {
                            return $query->whereKey(0);
                        }

                        return $query->whereKey((int) $matches[1]);
                    }),
                TextColumn::make('customer.nama_customer')->label('Pelanggan')->searchable(),
                TextColumn::make('customer.nomor_whatsapp')->label('WhatsApp')->searchable()->visibleFrom('md'),
                TextColumn::make('katalog.nama_katalog')->label('Produk')->searchable()->visibleFrom('md'),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state): string => RequestPesanan::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'selesai', 'dikonversi' => 'success',
                        'dibatalkan' => 'danger',
                        'baru' => 'warning',
                        default => 'info',
                    }),
                TextColumn::make('delivery_status')->label('Pengiriman')
                    ->state(fn (RequestPesanan $record): string => match ($record->status) {
                        'siap_dikirim' => 'Belum dicatat dikirim',
                        'menunggu_persetujuan' => $record->activeQuote?->deliveries_exists ? 'Pengiriman dicatat' : 'Riwayat belum tersedia',
                        default => '—',
                    }),
                TextColumn::make('created_at')->label('Tanggal Masuk')->dateTime()->sortable()->visibleFrom('md'),
            ])
            ->filters([
                SelectFilter::make('status')->options(RequestPesanan::STATUSES),
                Filter::make('penawaran_siap_dikirim')->label('Penawaran siap dikirim')
                    ->query(fn (Builder $query): Builder => $query->where('status', 'siap_dikirim')),
                Filter::make('penawaran_menunggu')->label('Penawaran menunggu persetujuan')
                    ->query(fn (Builder $query): Builder => $query->where('status', 'menunggu_persetujuan')
                        ->whereHas('activeQuote', fn (Builder $quote): Builder => $quote->where('status', 'pending')->where('expires_at', '>', now()))),
                Filter::make('penawaran_kedaluwarsa')->label('Penawaran kedaluwarsa')
                    ->query(fn (Builder $query): Builder => $query->where('status', 'menunggu_persetujuan')
                        ->whereHas('activeQuote', fn (Builder $quote): Builder => $quote->where('status', 'pending')->where('expires_at', '<=', now()))),
                Filter::make('deadline_mendekat')->label('Deadline 7 hari')
                    ->query(fn (Builder $query): Builder => $query->dueSoon()),
                Filter::make('tanggal_masuk')->label('Tanggal Masuk')->form([
                    DatePicker::make('dari')->label('Dari'),
                    DatePicker::make('sampai')->label('Sampai'),
                ])->query(fn (Builder $query, array $data): Builder => $query
                    ->when($data['dari'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date))
                    ->when($data['sampai'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date))),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                Action::make('viewRequest')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('Lihat Detail')
                    ->authorize(fn (RequestPesanan $record): bool => auth()->user()?->can('view', $record) ?? false)
                    ->modalHeading(fn (RequestPesanan $record): string => 'Detail Permintaan '.$record->reference())
                    ->schema([
                        Section::make('Pelanggan')->schema([
                            TextEntry::make('reference')->label('Referensi')->state(fn (RequestPesanan $record): string => $record->reference())->copyable(),
                            TextEntry::make('customer.nama_customer')->label('Nama Pelanggan'),
                            TextEntry::make('customer.nomor_whatsapp')->label('WhatsApp'),
                            TextEntry::make('customer.alamat')->label('Alamat')->placeholder('Belum diisi'),
                        ])->columns(2),
                        Section::make('Spesifikasi Permintaan')->schema([
                            TextEntry::make('katalog.nama_katalog')->label('Produk'),
                            TextEntry::make('bahan.nama_bahan')->label('Bahan')->placeholder('Belum dipilih'),
                            TextEntry::make('jumlah_pesanan')->label('Jumlah'),
                            TextEntry::make('ukuran_detail')->label('Rincian Ukuran')->placeholder('Belum diisi'),
                            TextEntry::make('deskripsi_kebutuhan')->label('Deskripsi')->placeholder('Belum diisi')->columnSpanFull(),
                            TextEntry::make('deadline_kebutuhan')->label('Deadline Kebutuhan')->date()->placeholder('Belum ditentukan'),
                            TextEntry::make('file_desain')->label('File Desain')
                                ->state(fn (RequestPesanan $record): string => filled($record->file_desain) ? 'Tersedia (Opsi → Unduh Desain)' : 'Belum diunggah'),
                        ])->columns(2),
                        Section::make('Tindak Lanjut')->schema([
                            TextEntry::make('status')->label('Status')->formatStateUsing(fn (string $state): string => RequestPesanan::STATUSES[$state] ?? $state),
                            TextEntry::make('catatan_admin')->label('Catatan Admin')->placeholder('Belum diisi'),
                        ])->columns(2),
                    ])
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
                ...QuotationActions::make([
                    EditAction::make()
                        ->label('Catat Tindak Lanjut')
                        ->modal()
                        ->modalHeading('Catat Tindak Lanjut Permintaan')
                        ->authorize(fn (RequestPesanan $record): bool => ! $record->active_quote_id
                            && $record->status !== 'dikonversi'
                            && (auth()->user()?->can('update', $record) ?? false))
                        ->visible(fn (RequestPesanan $record): bool => ! $record->active_quote_id && $record->status !== 'dikonversi')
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
                    Action::make('downloadDesign')->label('Unduh Desain')
                        ->visible(fn (RequestPesanan $record): bool => filled($record->file_desain))
                        ->url(fn (RequestPesanan $record): string => route('orders.design.download', $record))
                        ->openUrlInNewTab(),
                ]),
            ]);
    }
}
