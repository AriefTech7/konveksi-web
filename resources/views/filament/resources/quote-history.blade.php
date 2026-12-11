<div class="space-y-6">
    @foreach ($quotes as $quote)
        <section class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
            <h3 class="font-semibold">Penawaran v{{ $quote->version }} · {{ $quote->statusLabel() }}</h3>
            <dl class="mt-3 space-y-2 text-sm break-words">
                <div><dt class="font-medium">Dibuat</dt><dd>{{ $quote->created_at->format('d M Y H:i') }}</dd></div>
                <div><dt class="font-medium">Produk / Bahan</dt><dd>{{ $quote->snapshot['product_name'] }} / {{ $quote->snapshot['material_name'] }}</dd></div>
                <div><dt class="font-medium">Jumlah / Ukuran</dt><dd>{{ $quote->snapshot['jumlah_pesanan'] }} pcs · {{ collect($quote->snapshot['ukuran'])->map(fn ($count, $size) => $size.': '.$count)->implode(', ') }}</dd></div>
                <div><dt class="font-medium">Spesifikasi</dt><dd class="whitespace-pre-wrap">{{ $quote->snapshot['deskripsi_kebutuhan'] }}</dd></div>
                <div><dt class="font-medium">Total / Minimum DP 30%</dt><dd>Rp {{ number_format($quote->total_harga, 0, ',', '.') }} / Rp {{ number_format(intdiv($quote->total_harga, 10) * 3 + intdiv(($quote->total_harga % 10) * 3 + 9, 10), 0, ',', '.') }}</dd></div>
                <div><dt class="font-medium">Deadline / Berlaku sampai</dt><dd>{{ $quote->snapshot['deadline_produksi'] }} / {{ $quote->expires_at?->format('d M Y H:i') ?? 'Belum dimulai' }}</dd></div>
                <div><dt class="font-medium">Alasan versi</dt><dd>{{ $quote->revision_reason }}</dd></div>
                <div>
                    <dt class="font-medium">Riwayat pengiriman WhatsApp (catatan manual)</dt>
                    <dd>
                        @forelse ($quote->deliveries as $delivery)
                            <p>{{ $loop->first ? 'Pengiriman dicatat' : 'Pengiriman ulang dicatat' }}: {{ $delivery->sent_at->format('d M Y H:i') }} → {{ $delivery->phone_number }}@if ($delivery->note) · {{ $delivery->note }}@endif</p>
                        @empty
                            {{ $quote->status === 'ready' ? 'Belum dicatat dikirim' : 'Riwayat pengiriman belum tersedia' }}
                        @endforelse
                    </dd>
                </div>
                <div><dt class="font-medium">Persetujuan</dt><dd>{{ $quote->approved_at?->format('d M Y H:i') ?? 'Belum disetujui' }} · {{ $quote->approval_reference }}</dd></div>
            </dl>
        </section>
    @endforeach
    <h3 class="font-semibold">Riwayat Perubahan</h3>
    @foreach ($audits as $audit)
        <section class="rounded-lg border border-gray-200 p-4 text-sm dark:border-gray-700">
            <h4 class="font-medium">{{ $audit->actor?->name ?? 'Pengguna tidak tersedia' }} · {{ $audit->actionLabel() }}</h4>
            <p class="mt-1 text-gray-500 dark:text-gray-400">{{ $audit->created_at->format('d M Y H:i') }}</p>
            <p class="mt-2 whitespace-pre-wrap break-words">{{ $audit->reason }}</p>
            <div class="mt-3 hidden grid-cols-3 gap-1 text-gray-500 sm:grid dark:text-gray-400" aria-hidden="true">
                <span>Perubahan</span><span>Sebelum</span><span>Sesudah</span>
            </div>
            <dl class="mt-3 space-y-3">
                @foreach ($audit->displayChanges() as $change)
                    <div class="grid grid-cols-1 gap-1 break-words sm:grid-cols-3">
                        <dt class="font-medium">{{ $change['label'] }}</dt>
                        <dd class="text-gray-500 dark:text-gray-400"><span class="sm:sr-only">Sebelum: </span>{{ $change['before'] }}</dd>
                        <dd><span class="sm:sr-only">Sesudah: </span>{{ $change['after'] }}</dd>
                    </div>
                @endforeach
            </dl>
            @if (auth()->user()?->isSuperAdmin())
                <details class="mt-3">
                    <summary class="cursor-pointer text-gray-500 dark:text-gray-400">Data teknis</summary>
                    <p class="mt-2 font-medium">Sebelum</p>
                    <pre class="max-w-full overflow-x-auto whitespace-pre-wrap break-words">{{ json_encode($audit->before, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    <p class="mt-2 font-medium">Sesudah</p>
                    <pre class="max-w-full overflow-x-auto whitespace-pre-wrap break-words">{{ json_encode($audit->after, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </details>
            @endif
        </section>
    @endforeach
</div>
