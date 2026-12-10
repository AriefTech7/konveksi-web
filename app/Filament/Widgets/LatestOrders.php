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
            ->heading('Order Terbaru')
            ->query(Order::query()->with('requestPesanan.customer')->where('status', '!=', 'draft'))
            ->stackedOnMobile()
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
            ->emptyStateDescription('Draft internal tersedia di daftar Order.')
            ->defaultPaginationPageOption(5)
            ->paginationPageOptions([5, 10, 25]);
    }
}
