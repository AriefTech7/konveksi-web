<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrders extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Aktivitas Order Terbaru')
            ->description('Cari order, pantau status, dan lanjutkan pekerjaan.')
            ->query(Order::query()->with('requestPesanan.customer'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('nomor_order')->label('Order')->searchable()->sortable()->limit(24),
                TextColumn::make('requestPesanan.customer.nama_customer')->label('Pelanggan')->searchable()->limit(24),
                TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state): string => Order::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'selesai' => 'success',
                        'dibatalkan' => 'danger',
                        'menunggu_pembayaran' => 'warning',
                        default => 'info',
                    }),
                TextColumn::make('deadline_produksi')->label('Deadline')->date()->placeholder('Belum ditentukan')->sortable(),
                TextColumn::make('created_at')->label('Dibuat')->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([SelectFilter::make('status')->options(Order::STATUSES)])
            ->recordUrl(fn (Order $record): string => OrderResource::getUrl('edit', ['record' => $record]))
            ->emptyStateHeading('Belum ada order')
            ->emptyStateDescription('Order yang dibuat dari permintaan pelanggan akan tampil di sini.')
            ->defaultPaginationPageOption(5)
            ->paginationPageOptions([5, 10, 25]);
    }
}
