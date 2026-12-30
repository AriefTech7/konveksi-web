<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use App\Services\OrderProgressService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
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
                TextColumn::make('requestPesanan.customer.nama_customer')->label('Pelanggan')->searchable(),
                TextColumn::make('katalog.nama_katalog')->label('Produk')->visibleFrom('md'),
                TextColumn::make('jumlah_pesanan')->label('Jumlah')->sortable()->visibleFrom('md'),
                TextColumn::make('total_harga')->label('Total')->money('IDR')->sortable()
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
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
                Filter::make('aktif')->label('Order aktif')
                    ->query(fn (Builder $query): Builder => $query->whereIn('status', ['menunggu_pembayaran', 'produksi'])),
                Filter::make('terlambat')->label('Lewat tenggat')
                    ->query(fn (Builder $query): Builder => $query->whereIn('status', ['menunggu_pembayaran', 'produksi'])->whereDate('deadline_produksi', '<', today())),
                Filter::make('deadline_mendekat')->label('Deadline 7 hari')
                    ->query(fn (Builder $query): Builder => $query->dueSoon()),
            ])
            ->recordActionsColumnLabel('Aksi')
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
                EditAction::make()->label('Buka Order'),
                ActionGroup::make([
                    Action::make('startProduction')
                        ->label('Mulai Produksi')
                        ->requiresConfirmation()
                        ->schema([
                            Checkbox::make('production_ready')->label('Bahan tersedia dan desain/spesifikasi sudah siap produksi')
                                ->accepted()->required()->visible(fn (Order $record): bool => filled($record->quote_id)),
                        ])
                        ->visible(fn (Order $record): bool => $record->status === 'menunggu_pembayaran'
                             && filled($record->deadline_produksi)
                             && app(OrderProgressService::class)->hasDeposit($record))
                        ->action(function (Order $record, array $data, OrderProgressService $progress): void {
                            $progress->startProduction($record, auth()->user(), (bool) ($data['production_ready'] ?? false));
                            Notification::make()->title('Produksi dimulai')->success()->send();
                        }),
                    Action::make('updateProgress')
                        ->label('Perbarui Progres')
                        ->visible(fn (Order $record): bool => $record->status === 'produksi')
                        ->schema([
                            Select::make('stage')
                                ->label('Tahap yang selesai')
                                ->options(fn (Order $record, OrderProgressService $progress): array => $progress->availableStages($record))
                                ->required(),
                        ])
                        ->action(function (Order $record, array $data, OrderProgressService $progress): void {
                            $progress->complete($record, auth()->user(), $data['stage']);
                            Notification::make()->title('Progres diperbarui')->success()->send();
                        }),
                    Action::make('reopenProgress')
                        ->label('Koreksi Tahap Terakhir')
                        ->visible(fn (Order $record): bool => in_array($record->status, ['produksi', 'selesai'], true))
                        ->schema([
                            Textarea::make('reason')->label('Alasan koreksi')->required()->maxLength(500),
                        ])
                        ->action(function (Order $record, array $data, OrderProgressService $progress): void {
                            $progress->reopenLast($record, auth()->user(), $data['reason']);
                            Notification::make()->title('Tahap terakhir dibuka kembali')->success()->send();
                        }),
                    Action::make('cancelOrder')
                        ->label('Batalkan Order')
                        ->color('danger')
                        ->authorize(fn (): bool => auth()->user()?->isAdmin() ?? false)
                        ->visible(fn (Order $record): bool => ! $record->quote_id && in_array($record->status, ['menunggu_pembayaran', 'produksi'], true))
                        ->schema([
                            Textarea::make('reason')->label('Alasan pembatalan')->required()->maxLength(500),
                        ])
                        ->requiresConfirmation()
                        ->action(function (Order $record, array $data, OrderProgressService $progress): void {
                            $progress->cancel($record, auth()->user(), $data['reason']);
                            Notification::make()->title('Order dibatalkan')->success()->send();
                        }),
                    Action::make('trackingLink')
                        ->label('Salin Tautan Tracking')
                        ->visible(fn (Order $record): bool => $record->status !== 'draft')
                        ->schema([
                            TextEntry::make('tracking_url')
                                ->label('Tautan pelanggan')
                                ->state(fn (Order $record): string => $record->trackingUrl())
                                ->copyable(),
                        ])
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup'),
                    Action::make('rotateTrackingLink')
                        ->label('Cabut & Buat Tautan Baru')
                        ->color('danger')
                        ->visible(fn (Order $record): bool => $record->status !== 'draft')
                        ->requiresConfirmation()
                        ->action(function (Order $record, OrderProgressService $progress): void {
                            $progress->rotateLink($record, auth()->user());
                            Notification::make()->title('Tautan lama tidak berlaku. Salin tautan baru.')->success()->send();
                        }),
                ])->label('Tracking')->icon('heroicon-o-map-pin'),
            ])
            ->toolbarActions([]);
    }
}
