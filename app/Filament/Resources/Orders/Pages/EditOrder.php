<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\KategoriKeuangan;
use App\Services\FinanceTransactionService;
use App\Services\OrderProgressService;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('recordPayment')
                ->label('Catat Pembayaran')
                ->icon('heroicon-o-banknotes')
                ->visible(fn (): bool => $this->canRecordPayment())
                ->schema([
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
                    TextInput::make('referensi')->label('Referensi')->maxLength(255)->nullable(),
                    Textarea::make('deskripsi')->label('Catatan')->rows(3)->nullable(),
                ])
                ->action(function (array $data): void {
                    app(FinanceTransactionService::class)->recordOrderPayment(
                        $this->getRecord(),
                        $data,
                        auth()->user(),
                    );
                    Notification::make()->title('Pembayaran berhasil dicatat')->success()->send();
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
                ->visible(fn (): bool => $this->record->status === 'draft')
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

        if (! $order->total_harga || in_array($order->status, ['draft', 'dibatalkan'], true)) {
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
