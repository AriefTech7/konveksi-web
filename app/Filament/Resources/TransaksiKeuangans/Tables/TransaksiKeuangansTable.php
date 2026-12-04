<?php

namespace App\Filament\Resources\TransaksiKeuangans\Tables;

use App\Models\TransaksiKeuangan;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TransaksiKeuangansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_transaksi')->label('Tanggal')->date()->sortable(),
                TextColumn::make('jenis')->label('Jenis')->badge(),
                TextColumn::make('kategori.nama')->label('Kategori'),
                TextColumn::make('deskripsi')->label('Deskripsi')->limit(40),
                TextColumn::make('order.nomor_order')->label('Order')->placeholder('—'),
                TextColumn::make('nominal')->label('Nominal')->money('IDR')->sortable(),
                TextColumn::make('metode_pembayaran')->label('Metode')->placeholder('—'),
                TextColumn::make('creator.name')->label('Dicatat oleh'),
            ])
            ->filters([
                SelectFilter::make('jenis')->options(['pemasukan' => 'Pemasukan', 'pengeluaran' => 'Pengeluaran']),
                SelectFilter::make('kategori_keuangan_id')->label('Kategori')
                    ->relationship('kategori', 'nama'),
                SelectFilter::make('order_id')->label('Order')
                    ->relationship('order', 'nomor_order'),
                Filter::make('periode')->label('Periode')->schema([
                    DatePicker::make('dari')->label('Dari'),
                    DatePicker::make('sampai')->label('Sampai'),
                ])->query(fn (Builder $query, array $data): Builder => $query
                    ->when($data['dari'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('tanggal_transaksi', '>=', $date))
                    ->when($data['sampai'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('tanggal_transaksi', '<=', $date))),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->label('Hapus')->visible(fn (TransaksiKeuangan $record): bool => ! $record->trashed()),
                RestoreAction::make()->visible(fn (TransaksiKeuangan $record): bool => $record->trashed()),
            ])
            ->toolbarActions([]);
    }
}
