<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('nomor_order')->label('Nomor Order')->searchable()->sortable(),
                TextColumn::make('requestPesanan.customer.nama_customer')->label('Customer')->searchable(),
                TextColumn::make('katalog.nama_katalog')->label('Produk')->visibleFrom('md'),
                TextColumn::make('jumlah_pesanan')->label('Jumlah')->sortable()->visibleFrom('md'),
                TextColumn::make('total_harga')->label('Total')->money('IDR')->sortable()->visibleFrom('md'),
                TextColumn::make('deadline_produksi')->label('Deadline')->date()->sortable(),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state): string => Order::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'selesai' => 'success',
                        'dibatalkan' => 'danger',
                        'menunggu_pembayaran' => 'warning',
                        default => 'info',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->options(Order::STATUSES),
                Filter::make('deadline_mendekat')->label('Deadline 7 hari')
                    ->query(fn (Builder $query): Builder => $query->dueSoon()),
            ])
            ->recordActions([
                Action::make('viewDesign')
                    ->label('Lihat Desain')
                    ->icon('heroicon-o-eye')
                    ->visible(fn (Order $record): bool => filled($record->file_desain))
                    ->url(fn (Order $record): string => route('orders.design.view', $record))
                    ->openUrlInNewTab(),
                Action::make('downloadDesign')
                    ->label('Unduh Desain')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn (Order $record): bool => filled($record->file_desain))
                    ->url(fn (Order $record): string => route('orders.design.download-order', $record)),
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }
}
