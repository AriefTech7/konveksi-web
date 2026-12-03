<?php

namespace App\Filament\Resources\RequestPesanans\Tables;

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
            ->columns([
                TextColumn::make('customer.nama_customer')->label('Customer')->searchable(),
                TextColumn::make('customer.nomor_whatsapp')->label('WhatsApp')->searchable(),
                TextColumn::make('katalog.nama_katalog')->label('Produk')->searchable(),
                TextColumn::make('bahan.nama_bahan')->label('Bahan'),
                TextColumn::make('jumlah_pesanan')->label('Jumlah')->sortable(),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state): string => RequestPesanan::STATUSES[$state] ?? $state),
                TextColumn::make('deadline_kebutuhan')->label('Deadline')->date()->sortable(),
                TextColumn::make('created_at')->label('Dibuat')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(RequestPesanan::STATUSES),
                Filter::make('deadline_mendekat')->label('Deadline 7 hari')
                    ->query(fn (Builder $query): Builder => $query->dueSoon()),
                Filter::make('tanggal_masuk')->label('Tanggal Masuk')->form([
                    DatePicker::make('dari')->label('Dari'),
                    DatePicker::make('sampai')->label('Sampai'),
                ])->query(fn (Builder $query, array $data): Builder => $query
                    ->when($data['dari'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date))
                    ->when($data['sampai'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date))),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('downloadDesign')->label('Unduh Desain')
                    ->visible(fn (RequestPesanan $record): bool => filled($record->file_desain))
                    ->url(fn (RequestPesanan $record): string => route('orders.design.download', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}
