<?php

namespace App\Filament\Resources\RequestPesanans\Schemas;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\katalog;
use App\Models\katalog_bahan;
use App\Models\Order;
use App\Models\OrderWorkflowAudit;
use App\Models\RequestPesanan;
use App\Services\OrderQuotationService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;

class QuotationActions
{
    /** @param array<Action> $secondaryActions
     * @return array<Action|ActionGroup>
     */
    public static function make(array $secondaryActions = []): array
    {
        $actions = [
            Action::make('issueQuote')
                ->label(fn (RequestPesanan $record): string => $record->active_quote_id ? 'Perbarui Penawaran' : 'Buat Penawaran')
                ->icon('heroicon-o-document-text')
                ->labeledFrom('md')
                ->tooltip(fn (RequestPesanan $record): string => $record->active_quote_id ? 'Perbarui Penawaran' : 'Buat Penawaran')
                ->authorize(fn (RequestPesanan $record): bool => auth()->user()?->can('update', $record) ?? false)
                ->visible(fn (RequestPesanan $record): bool => self::canIssueQuote($record)
                    && (! $record->active_quote_id || ($record->activeQuote?->expires_at?->lte(now()) ?? false)))
                ->fillForm(function (RequestPesanan $record): array {
                    $snapshot = $record->activeQuote?->snapshot ?? [];

                    return [
                        'katalog_id' => $snapshot['katalog_id'] ?? $record->katalog_id,
                        'bahan_id' => $snapshot['bahan_id'] ?? $record->bahan_id,
                        'jumlah_pesanan' => $snapshot['jumlah_pesanan'] ?? $record->jumlah_pesanan,
                        'ukuran' => $snapshot['ukuran'] ?? [],
                        'deskripsi_kebutuhan' => $snapshot['deskripsi_kebutuhan'] ?? $record->deskripsi_kebutuhan,
                        'total_harga' => $snapshot['total_harga'] ?? null,
                        'deadline_produksi' => $snapshot['deadline_produksi'] ?? $record->deadline_kebutuhan?->toDateString(),
                        'requires_custom_process' => $snapshot['requires_custom_process'] ?? false,
                        'revision_reason' => $record->active_quote_id ? '' : 'Penawaran awal',
                    ];
                })
                ->schema([
                    Select::make('katalog_id')->label('Produk Final')->options(fn (): array => katalog::query()->pluck('nama_katalog', 'katalog_id')->all())->searchable()->required(),
                    Select::make('bahan_id')->label('Bahan Final')->options(fn (): array => katalog_bahan::query()->where('status_ketersediaan', '!=', 'tidak_tersedia')->pluck('nama_bahan', 'bahan_id')->all())->searchable()->required(),
                    TextInput::make('jumlah_pesanan')->label('Jumlah Final')->integer()->minValue(1)->maxValue(1000000)->required(),
                    KeyValue::make('ukuran')->label('Rincian Ukuran')->keyLabel('Ukuran')->valueLabel('Jumlah')->helperText('Jumlah seluruh ukuran harus sama dengan jumlah pesanan final.')->required(),
                    Textarea::make('deskripsi_kebutuhan')->label('Spesifikasi Final')->required()->maxLength(5000),
                    TextInput::make('total_harga')->label('Total Harga Final (Rp)')->integer()->minValue(1)->maxValue(1000000000000)->required()
                        ->helperText('Minimum DP 30%, dibulatkan ke atas. Konversi hanya setelah pembayaran terverifikasi.'),
                    DatePicker::make('deadline_produksi')->label('Deadline/Estimasi Produksi')->minDate(today())->required(),
                    Toggle::make('requires_custom_process')->label('Perlu Sablon/Bordir/Custom')->default(false),
                    Textarea::make('revision_reason')->label('Alasan Pembuatan/Revisi')->required()->maxLength(2000),
                ])
                ->action(function (RequestPesanan $record, array $data, OrderQuotationService $service): void {
                    $service->issue($record, $data, auth()->user());
                    Notification::make()->title('Penawaran tersimpan')->success()->send();
                }),
            Action::make('approveQuote')
                ->label('Catat Persetujuan Pelanggan')
                ->icon('heroicon-o-hand-thumb-up')
                ->labeledFrom('md')
                ->tooltip('Catat Persetujuan Pelanggan')
                ->authorize(fn (): bool => auth()->user()?->can('approve-order-quote') ?? false)
                ->visible(fn (RequestPesanan $record): bool => $record->status === 'menunggu_persetujuan'
                    && ($record->activeQuote?->expires_at?->gt(now()) ?? false)
                    && $record->activeQuote->deliveries()->exists())
                ->fillForm(fn (RequestPesanan $record): array => ['quote_id' => $record->active_quote_id])
                ->schema([
                    Hidden::make('quote_id')->required()->rules(['integer']),
                    TextEntry::make('agreement')->label('Penawaran yang disetujui')
                        ->state(fn (RequestPesanan $record): string => 'Versi '.($record->activeQuote?->version ?? '-').' · Rp '.number_format($record->activeQuote?->total_harga ?? 0, 0, ',', '.')),
                    Textarea::make('approval_reference')->label('Bukti/Referensi Persetujuan WhatsApp')
                        ->helperText('Catat tanggal percakapan, isi persetujuan, dan referensi bukti.')->required()->maxLength(2000),
                ])
                ->action(function (RequestPesanan $record, array $data, OrderQuotationService $service) {
                    $order = $service->approve($record, (int) $data['quote_id'], $data['approval_reference'], auth()->user());

                    return redirect(OrderResource::getUrl('edit', ['record' => $order]));
                }),
            Action::make('sendQuote')
                ->label('Buka WhatsApp')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->labeledFrom('md')
                ->tooltip('Buka WhatsApp')
                ->authorize(fn (RequestPesanan $record): bool => auth()->user()?->can('update', $record) ?? false)
                ->visible(fn (RequestPesanan $record): bool => in_array($record->status, ['siap_dikirim', 'menunggu_persetujuan'], true)
                    && ($record->activeQuote?->expires_at === null || $record->activeQuote->expires_at->gt(now())))
                ->url(function (RequestPesanan $record): string {
                    $quote = $record->activeQuote;
                    $snapshot = $quote->snapshot;
                    $phone = preg_replace('/\D/', '', $record->customer->nomor_whatsapp);
                    $phone = str_starts_with($phone, '0') ? '62'.substr($phone, 1) : $phone;
                    $deposit = (new Order(['total_harga' => $quote->total_harga]))->minimumDeposit();
                    $text = "Penawaran Konveksi Comos v{$quote->version}\n"
                        ."Produk: {$snapshot['product_name']}\nBahan: {$snapshot['material_name']}\n"
                        ."Jumlah: {$snapshot['jumlah_pesanan']} pcs\nUkuran: "
                        .collect($snapshot['ukuran'])->map(fn ($count, $size): string => "{$size}: {$count}")->implode(', ')
                        ."\nSpesifikasi: {$snapshot['deskripsi_kebutuhan']}\n"
                        .'Total final: Rp '.number_format($quote->total_harga, 0, ',', '.')
                        ."\nMinimum DP 30%: Rp ".number_format($deposit, 0, ',', '.')
                        ."\nEstimasi selesai: {$snapshot['deadline_produksi']}\n"
                        .($quote->expires_at
                            ? 'Berlaku sampai: '.$quote->expires_at->format('d M Y H:i')
                            : 'Berlaku '.max(1, (int) config('orders.quote_validity_days', 7)).' hari sejak pengiriman dicatat di sistem.')
                        ."\nMohon konfirmasi persetujuan terhadap versi penawaran ini. Produksi dimulai setelah DP dan kesiapan bahan/desain diverifikasi.";

                    return 'https://wa.me/'.$phone.'?text='.rawurlencode($text);
                })->openUrlInNewTab(),
            Action::make('recordQuoteDelivery')
                ->label('Catat Sudah Dikirim')
                ->icon('heroicon-o-check-circle')
                ->labeledFrom('md')
                ->tooltip('Catat Sudah Dikirim')
                ->authorize(fn (RequestPesanan $record): bool => auth()->user()?->can('update', $record) ?? false)
                ->visible(fn (RequestPesanan $record): bool => in_array($record->status, ['siap_dikirim', 'menunggu_persetujuan'], true)
                    && ($record->activeQuote?->expires_at === null || $record->activeQuote->expires_at->gt(now())))
                ->modalHeading('Catat pengiriman WhatsApp')
                ->modalDescription('Isi hanya setelah pesan benar-benar dikirim. Catatan ini bukan bukti pesan diterima pelanggan.')
                ->fillForm(fn (RequestPesanan $record): array => [
                    'quote_id' => $record->active_quote_id,
                    'phone_number' => $record->customer->nomor_whatsapp,
                ])
                ->schema([
                    Hidden::make('quote_id')->required()->rules(['integer']),
                    TextInput::make('phone_number')->label('Nomor WhatsApp tujuan')->required()
                        ->helperText('Periksa nomor percakapan tempat penawaran dikirim.'),
                    Textarea::make('note')->label('Catatan (opsional)')->maxLength(2000),
                ])
                ->action(function (RequestPesanan $record, array $data, OrderQuotationService $service): void {
                    $service->recordDelivery($record, (int) $data['quote_id'], $data['phone_number'], $data['note'] ?? null, auth()->user());
                    Notification::make()->title('Pengiriman penawaran dicatat secara manual')->success()->send();
                }),
            Action::make('openDraft')
                ->label(fn (RequestPesanan $record): string => $record->status === 'menunggu_dp' ? 'Lihat Pembayaran' : 'Buka Order')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->labeledFrom('md')
                ->tooltip(fn (RequestPesanan $record): string => $record->status === 'menunggu_dp' ? 'Lihat Pembayaran' : 'Buka Order')
                ->visible(fn (RequestPesanan $record): bool => ! in_array($record->status, ['siap_dikirim', 'menunggu_persetujuan'], true) && $record->order()->exists())
                ->url(fn (RequestPesanan $record): string => OrderResource::getUrl('edit', ['record' => $record->order()->value('order_id')])),
            Action::make('quoteHistory')
                ->label('Penawaran & Riwayat')
                ->visible(fn (RequestPesanan $record): bool => $record->quotes()->exists())
                ->modalHeading('Penawaran, Persetujuan, dan Riwayat')
                ->modalContent(fn (RequestPesanan $record) => view('filament.resources.quote-history', [
                    'quotes' => $record->quotes()->with('deliveries')->get(),
                    'audits' => OrderWorkflowAudit::query()->where('request_id', $record->getKey())->with('actor')->latest('id')->get(),
                ]))
                ->modalSubmitAction(false)->modalCancelActionLabel('Tutup'),
            Action::make('cancelQuotation')
                ->label('Batalkan Permintaan/Order')->color('danger')
                ->authorize(fn (): bool => auth()->user()?->can('cancel-quoted-order') ?? false)
                ->visible(fn (RequestPesanan $record): bool => $record->active_quote_id !== null
                    && $record->status !== 'dibatalkan'
                    && ! $record->order()->whereIn('status', ['dibatalkan', 'selesai'])->exists())
                ->schema([
                    Textarea::make('reason')->label('Alasan Pembatalan')->required()->maxLength(2000),
                    Select::make('refund_decision')->label('Keputusan Refund')->options([
                        'not_applicable' => 'Belum ada pembayaran',
                        'pending' => 'Menunggu keputusan refund',
                        'refund' => 'Disepakati refund',
                        'no_refund' => 'Disepakati tanpa refund',
                    ])->required(),
                    TextInput::make('refund_amount')->label('Nominal Refund yang Disepakati')->integer()->minValue(0)->default(0)->required(),
                    Textarea::make('refund_note')->label('Catatan/Referensi Kesepakatan Refund')->required()->maxLength(2000)
                        ->helperText('Ini mencatat keputusan, bukan otomatis mengirim uang atau membuat pengeluaran.'),
                ])
                ->action(function (RequestPesanan $record, array $data, OrderQuotationService $service): void {
                    $service->cancel($record, $data['reason'], $data['refund_decision'], (int) $data['refund_amount'], $data['refund_note'], auth()->user());
                    Notification::make()->title('Pembatalan dan keputusan refund dicatat.')->success()->send();
                }),
        ];

        foreach ($actions as $action) {
            $action->authorize(fn (): bool => auth()->user()?->isAdmin() ?? false);
        }

        $revision = clone $actions[0];
        $revision->name('reviseQuote')->label('Revisi Penawaran')
            ->visible(fn (RequestPesanan $record): bool => self::canIssueQuote($record)
                && $record->active_quote_id !== null
                && ($record->activeQuote?->expires_at === null || $record->activeQuote->expires_at->gt(now())));

        $openWhatsappAgain = clone $actions[2];
        $openWhatsappAgain->name('openWhatsappAgain')->label('Buka WhatsApp Lagi')
            ->visible(fn (RequestPesanan $record): bool => $record->status === 'menunggu_persetujuan'
                && ($record->activeQuote?->expires_at?->gt(now()) ?? false));

        $recordQuoteResend = clone $actions[3];
        $recordQuoteResend->name('recordQuoteResend')->label('Catat Pengiriman Ulang')
            ->visible(fn (RequestPesanan $record): bool => $record->status === 'menunggu_persetujuan'
                && ($record->activeQuote?->expires_at?->gt(now()) ?? false));

        $actions[2]->visible(fn (RequestPesanan $record): bool => $record->status === 'siap_dikirim');
        $actions[3]->visible(fn (RequestPesanan $record): bool => $record->status === 'siap_dikirim');

        return [
            $actions[0], $actions[2], $actions[3], $actions[1], $actions[4],
            ActionGroup::make([$revision, $openWhatsappAgain, $recordQuoteResend, $actions[5], ...$secondaryActions, $actions[6]])
                ->label('Opsi')->icon('heroicon-o-ellipsis-horizontal')->button()->color('gray'),
        ];
    }

    private static function canIssueQuote(RequestPesanan $record): bool
    {
        return ! in_array($record->status, ['dikonversi', 'dibatalkan', 'selesai'], true)
            && ! $record->order()->whereNull('quote_id')->exists()
            && ! $record->order()->whereHas('transactions', fn ($query) => $query->withTrashed())->exists();
    }
}
