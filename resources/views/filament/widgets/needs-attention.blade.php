<x-filament-widgets::widget>
    <x-filament::section heading="Perlu Perhatian" description="Permintaan baru dan tenggat produksi tujuh hari ke depan.">
        <div class="cosmos-attention-grid">
            <section aria-labelledby="cosmos-new-requests">
                <div class="cosmos-attention-heading">
                    <h3 id="cosmos-new-requests">Permintaan Baru</h3>
                    <a href="{{ $requestsUrl }}">Lihat semua <span aria-hidden="true">→</span></a>
                </div>
                @forelse ($requests as $request)
                    <a class="cosmos-attention-item" href="{{ \App\Filament\Resources\RequestPesanans\RequestPesananResource::getUrl(parameters: ['tableAction' => 'edit', 'tableActionRecord' => $request->getKey()]) }}">
                        <span class="cosmos-attention-copy">
                            <strong>{{ $request->customer?->nama_customer ?? 'Pelanggan' }}</strong>
                            <small>Permintaan #{{ $request->getKey() }} · {{ $request->created_at?->diffForHumans() }}</small>
                        </span>
                        <span class="cosmos-attention-status cosmos-attention-status-new">Baru</span>
                    </a>
                @empty
                    <p class="cosmos-attention-empty">Tidak ada permintaan baru. Permintaan masuk akan tampil di sini.</p>
                @endforelse
            </section>
            <section aria-labelledby="cosmos-due-orders">
                <div class="cosmos-attention-heading">
                    <h3 id="cosmos-due-orders">Deadline Produksi</h3>
                    <a href="{{ $ordersUrl }}">Lihat semua <span aria-hidden="true">→</span></a>
                </div>
                @forelse ($orders as $order)
                    <a class="cosmos-attention-item" href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl('edit', ['record' => $order]) }}">
                        <span class="cosmos-attention-copy">
                            <strong>{{ $order->nomor_order }}</strong>
                            <small>{{ $order->requestPesanan?->customer?->nama_customer ?? 'Pelanggan' }} · {{ $order->deadline_produksi->translatedFormat('d M Y') }}</small>
                        </span>
                        <span class="cosmos-attention-status cosmos-attention-status-warning">Segera</span>
                    </a>
                @empty
                    <p class="cosmos-attention-empty">Tidak ada tenggat produksi dalam tujuh hari ke depan.</p>
                @endforelse
            </section>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
