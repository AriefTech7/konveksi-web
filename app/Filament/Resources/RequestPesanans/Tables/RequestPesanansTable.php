<?php

namespace App\Filament\Resources\RequestPesanans\Tables;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Models\RequestPesanan;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RequestPesanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('customer.nama_customer')->label('Customer')->searchable(),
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
                Action::make('convertToOrder')
                    ->label('Convert ke Order')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (RequestPesanan $record): bool => $record->order()->doesntExist())
                    ->action(function (RequestPesanan $record) {
                        $order = DB::transaction(function () use ($record): Order {
                            $request = RequestPesanan::query()->lockForUpdate()->findOrFail($record->getKey());

                            if ($request->order()->exists()) {
                                return $request->order()->firstOrFail();
                            }

                            $order = Order::query()->create([
                                'request_id' => $request->getKey(),
                                'nomor_order' => 'PENDING-'.Str::upper(Str::random(16)),
                                'status' => 'draft',
                                'katalog_id' => $request->katalog_id,
                                'bahan_id' => $request->bahan_id,
                                'jumlah_pesanan' => $request->jumlah_pesanan,
                                'ukuran_detail' => $request->ukuran_detail,
                                'deskripsi_kebutuhan' => $request->deskripsi_kebutuhan,
                                'file_desain' => $request->file_desain,
                                'created_by' => auth()->id(),
                            ]);

                            $order->update([
                                'nomor_order' => 'ORD-'.now()->format('Y').'-'.str_pad((string) $order->getKey(), 6, '0', STR_PAD_LEFT),
                            ]);
                            $request->update(['status' => 'dikonversi']);

                            return $order;
                        });

                        Notification::make()->title('Request berhasil dikonversi menjadi draft order')->success()->send();

                        return redirect(OrderResource::getUrl('edit', ['record' => $order]));
                    }),
                EditAction::make()
                    ->label('Edit')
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
            ]);
    }
}
