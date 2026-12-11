<?php

namespace App\Filament\Resources\TransaksiKeuangans\Tables;

use App\Models\TransaksiKeuangan;
use App\Services\FinanceTransactionService;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TransaksiKeuangansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('tanggal_transaksi')->label('Tanggal')->date()->sortable(),
                TextColumn::make('jenis')->label('Jenis')->badge(),
                TextColumn::make('kategori.nama')->label('Kategori')->visibleFrom('md'),
                TextColumn::make('deskripsi')->label('Deskripsi')->limit(40)->visibleFrom('md'),
                TextColumn::make('order.nomor_order')
                    ->label('Nomor Order')
                    ->placeholder('—'),
                TextColumn::make('nominal')->label('Nominal')->money('IDR')->sortable(),
                TextColumn::make('metode_pembayaran')->label('Metode')->placeholder('—')->visibleFrom('md'),
                TextColumn::make('creator.name')->label('Dicatat oleh')->visibleFrom('md'),
            ])
            ->filters([
                SelectFilter::make('jenis')->options(['pemasukan' => 'Pemasukan', 'pengeluaran' => 'Pengeluaran']),
                SelectFilter::make('kategori_keuangan_id')->label('Kategori')
                    ->relationship('kategori', 'nama'),
                SelectFilter::make('order_id')->label('Nomor Order')
                    ->relationship('order', 'nomor_order')
                    ->searchable(),
                Filter::make('periode')->label('Periode')->schema([
                    DatePicker::make('dari')->label('Dari'),
                    DatePicker::make('sampai')->label('Sampai'),
                ])->query(fn (Builder $query, array $data): Builder => $query
                    ->when($data['dari'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('tanggal_transaksi', '>=', $date))
                    ->when($data['sampai'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('tanggal_transaksi', '<=', $date))),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                EditAction::make()
                    ->visible(fn (TransaksiKeuangan $record): bool => ! $record->order?->quote_id || (auth()->user()?->can('verify-order-payment') ?? false)),
                DeleteAction::make()->label('Hapus')
                    ->visible(fn (TransaksiKeuangan $record): bool => ! $record->trashed()
                        && (! $record->order?->quote_id || (auth()->user()?->can('verify-order-payment') ?? false)))
                    ->schema([Textarea::make('reason')->label('Alasan Pembatalan Pembayaran')->required(fn (TransaksiKeuangan $record): bool => filled($record->order?->quote_id))->maxLength(2000)])
                    ->using(function (TransaksiKeuangan $record, array $data, FinanceTransactionService $service): bool {
                        $service->void($record, $data['reason'] ?? 'Hapus transaksi', auth()->user());

                        return true;
                    }),
                RestoreAction::make()->visible(fn (TransaksiKeuangan $record): bool => $record->trashed()
                    && (! $record->order?->quote_id || (auth()->user()?->can('verify-order-payment') ?? false)))
                    ->schema([Textarea::make('reason')->label('Alasan Pemulihan Pembayaran')->required(fn (TransaksiKeuangan $record): bool => filled($record->order?->quote_id))->maxLength(2000)])
                    ->using(function (TransaksiKeuangan $record, array $data, FinanceTransactionService $service): bool {
                        $service->restore($record, $data['reason'] ?? 'Pulihkan transaksi', auth()->user());

                        return true;
                    }),
            ])
            ->toolbarActions([]);
    }
}
