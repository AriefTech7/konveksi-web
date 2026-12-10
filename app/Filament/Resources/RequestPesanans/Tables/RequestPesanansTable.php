<?php

namespace App\Filament\Resources\RequestPesanans\Tables;

use App\Filament\Resources\RequestPesanans\Schemas\QuotationActions;
use App\Models\RequestPesanan;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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
                TextColumn::make('customer.nama_customer')->label('Pelanggan')->searchable(),
                TextColumn::make('customer.nomor_whatsapp')->label('WhatsApp')->searchable()->visibleFrom('md'),
                TextColumn::make('customer.alamat')->label('Alamat')->limit(40)->visibleFrom('md'),
                TextColumn::make('katalog.nama_katalog')->label('Produk')->searchable(),
                TextColumn::make('bahan.nama_bahan')->label('Bahan')->visibleFrom('md'),
                TextColumn::make('jumlah_pesanan')->label('Jumlah')->sortable()->visibleFrom('md'),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state): string => RequestPesanan::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'selesai', 'dikonversi' => 'success',
                        'dibatalkan' => 'danger',
                        'baru' => 'warning',
                        default => 'info',
                    }),
                TextColumn::make('deadline_kebutuhan')->label('Deadline')->date()->sortable()->visibleFrom('md'),
            ])
            ->filters([
                SelectFilter::make('status')->options(RequestPesanan::STATUSES),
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
            ->recordActions(QuotationActions::make([
                EditAction::make()
                    ->label('Ubah Permintaan')
                    ->modal()
                    ->modalHeading('Ubah Permintaan Pesanan')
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
            ]));
    }
}
