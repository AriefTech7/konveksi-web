<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\RequestPesanans\RequestPesananResource;
use App\Models\KategoriKeuangan;
use App\Services\FinanceTransactionService;
use App\Services\OrderProgressService;
use App\Services\OrderQuotationService;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('quotationHistory')
                ->label('Riwayat Penawaran')
                ->visible(fn (): bool => auth()->user()?->isAdmin() && filled($this->getRecord()->quote_id))
                ->url(fn (): string => RequestPesananResource::getUrl('index', [
                    'tableAction' => 'quoteHistory', 'tableActionRecord' => $this->getRecord()->request_id,
                ])),
            Action::make('cancelQuotedOrder')
                ->label('Batalkan Order')->color('danger')
                ->authorize(fn (): bool => auth()->user()?->can('cancel-quoted-order') ?? false)
                ->visible(fn (): bool => filled($this->getRecord()->quote_id) && in_array($this->getRecord()->status, ['draft', 'menunggu_pembayaran', 'produksi'], true))
                ->url(fn (): string => RequestPesananResource::getUrl('index', [
                    'tableAction' => 'cancelQuotation', 'tableActionRecord' => $this->getRecord()->request_id,
                ])),
            Action::make('decideRefund')
                ->label('Catat Keputusan Refund')
                ->authorize(fn (): bool => auth()->user()?->can('cancel-quoted-order') ?? false)
                ->visible(fn (): bool => $this->getRecord()->status === 'dibatalkan' && $this->getRecord()->refund_decision === 'pending')
                ->schema([
                    Select::make('decision')->label('Keputusan')->options(['refund' => 'Disepakati refund', 'no_refund' => 'Disepakati tanpa refund'])->required(),
                    TextInput::make('amount')->label('Nominal yang Disepakati')->integer()->minValue(0)->required(),
                    Textarea::make('note')->label('Bukti/Referensi Kesepakatan')->required()->maxLength(2000)
                        ->helperText('Pencatatan keputusan tidak otomatis membuat pengeluaran atau mentransfer uang.'),
                ])
                ->action(function (array $data, OrderQuotationService $service): void {
                    $service->decideRefund($this->getRecord(), $data['decision'], (int) $data['amount'], $data['note'], auth()->user());
                    $this->record->refresh();
                }),
            Action::make('recordPayment')
                ->label('Catat Pembayaran')
                ->modalDescription('Catat hanya dana yang sudah diperiksa dan benar-benar diterima. DP 30% otomatis mengonfirmasi order.')
                ->icon('heroicon-o-banknotes')
                ->authorize(fn (): bool => auth()->user()?->isAdmin() ?? false)
                ->visible(fn (): bool => $this->canRecordPayment())
                ->schema([
                    Hidden::make('payment_key')->default(fn (): string => (string) Str::uuid()),
                    TextInput::make('nominal')->label('Nominal (Rp)')->numeric()->minValue(1)->required(),
                    DatePicker::make('tanggal_transaksi')->label('Tanggal Pembayaran')->default(today())->required(),
                    Select::make('kategori_keuangan_id')
                        ->label('Kategori')
                        ->options(fn (): array => KategoriKeuangan::query()->where('jenis', 'pemasukan')->where('aktif', true)->orderBy('nama')->pluck('nama', 'id')->all())
                        ->required(),
                    Select::make('metode_pembayaran')
                        ->label('Metode')
                        ->options(['transfer' => 'Transfer', 'tunai' => 'Tunai', 'lainnya' => 'Lainnya'])
                        ->required(),
                    TextInput::make('referensi')->label('Referensi/Bukti Pembayaran')->maxLength(255)
                        ->required(fn (): bool => filled($this->getRecord()->quote_id)),
                    Textarea::make('deskripsi')->label('Catatan')->rows(3)->nullable(),
                ])
                ->action(function (array $data): void {
                    app(FinanceTransactionService::class)->recordOrderPayment(
                        $this->getRecord(),
                        $data,
                        auth()->user(),
                    );
                    Notification::make()->title('Pembayaran berhasil dicatat')->success()->send();
                    $this->record->refresh();
                }),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
            Action::make('confirmOrder')
                ->label('Konfirmasi Order')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (): bool => auth()->user()?->isAdmin() && $this->record->status === 'draft' && ! $this->record->quote_id)
                ->action(function (): void {
                    if ((int) ($this->data['total_harga'] ?? 0) < 1) {
                        throw ValidationException::withMessages([
                            'data.total_harga' => 'Masukkan nilai kesepakatan sebelum mengonfirmasi Order.',
                        ]);
                    }

                    $this->save();
                    app(OrderProgressService::class)->confirm($this->getRecord(), auth()->user());
                    $this->record->refresh();
                    $this->refreshFormData(['status']);
                }),
            $this->getCancelFormAction(),
        ];
    }

    private function canRecordPayment(): bool
    {
        $order = $this->getRecord();

        if (! auth()->user()?->isAdmin()) {
            return false;
        }

        if ($order->quote_id && (! auth()->user()?->can('verify-order-payment') || $order->quote?->status !== 'approved'
            || $order->requestPesanan->active_quote_id !== $order->quote_id)) {
            return false;
        }
        if (! $order->total_harga || $order->status === 'dibatalkan' || ($order->status === 'draft' && ! $order->quote_id)) {
            return false;
        }

        return $order->transactions()->where('jenis', 'pemasukan')->sum('nominal') < $order->total_harga;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! in_array($this->getRecord()->status, ['draft', 'menunggu_pembayaran'], true)) {
            unset($data['requires_custom_process']);
        }

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $previousDeadline = $record->deadline_produksi?->toDateString();
        $saved = parent::handleRecordUpdate($record, $data);

        app(OrderProgressService::class)->recordDeadlineChange(
            $saved,
            auth()->user(),
            $previousDeadline,
            $saved->deadline_produksi?->toDateString(),
        );

        return $saved;
    }
}
