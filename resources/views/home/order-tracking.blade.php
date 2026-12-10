@extends('layouts.app')

@section('title', 'Lacak Pesanan · Comos Project')

@section('content')
    @php
        $steps = collect($snapshot['steps'])->keyBy('key');
        $productionKeys = ['cutting', 'sewing', ...($order->requires_custom_process ? ['custom'] : []), 'finishing', 'quality'];
        $groups = [
            ['label' => 'Dikonfirmasi', 'done' => $steps['confirmed']['done'], 'date' => $steps['confirmed']['completed_at']],
            ['label' => $steps['payment']['done'] ? 'DP diterima' : 'Menunggu DP', 'done' => $steps['payment']['done'], 'date' => $steps['payment']['completed_at']],
            ['label' => 'Persiapan', 'done' => $steps['preparation']['done'], 'date' => $steps['preparation']['completed_at']],
            ['label' => 'Produksi', 'done' => collect($productionKeys)->every(fn ($key) => $steps[$key]['done']), 'date' => $steps['quality']['completed_at']],
            ['label' => 'Siap diserahkan', 'done' => $steps['ready']['done'], 'date' => $steps['ready']['completed_at']],
            ['label' => 'Selesai', 'done' => $steps['completed']['done'], 'date' => $steps['completed']['completed_at']],
        ];
    @endphp

    <main class="tracking-page">
        <a href="{{ route('home') }}" class="tracking-back">← Kembali ke beranda</a>
        <div class="tracking-card">
            <div class="tracking-card-header">
                <div>
                    <span class="tracking-eyebrow">TRACKING PESANAN</span>
                    <h1>{{ $order->nomor_order }}</h1>
                    <p>Pesanan {{ $order->requestPesanan->customer->nama_customer }}</p>
                </div>
                <span class="tracking-status {{ $snapshot['cancelled'] ? 'is-cancelled' : '' }}">{{ $snapshot['active'] }}</span>
            </div>

            <div class="tracking-summary">
                <div><span>Produk</span><strong>{{ $order->agreement_snapshot['product_name'] ?? $order->katalog->nama_katalog }}</strong></div>
                <div><span>Jumlah</span><strong>{{ $order->jumlah_pesanan }} pcs</strong></div>
                <div>
                    <span>Estimasi selesai</span>
                    <strong>{{ $order->deadline_produksi?->locale('id')->translatedFormat('d F Y') ?? 'Belum ditetapkan' }}</strong>
                </div>
                <div>
                    <span>Sisa waktu</span>
                    <strong>
                        @if ($remainingDays === null)
                            Menunggu estimasi
                        @elseif ($remainingDays < 0)
                            Melewati estimasi {{ abs($remainingDays) }} hari
                        @elseif ($remainingDays === 0)
                            Hari ini
                        @else
                            {{ $remainingDays }} hari lagi
                        @endif
                    </strong>
                </div>
            </div>

            @if ($snapshot['cancelled'])
                <p class="tracking-alert" role="status">Pesanan ini dibatalkan. Hubungi tim kami untuk informasi lebih lanjut.</p>
            @endif

            <div class="tracking-progress-heading">
                <div>
                    <h2>Perjalanan pesanan</h2>
                    <p>{{ $snapshot['completed_count'] }} dari {{ $snapshot['total'] }} tahap selesai · Saat ini: {{ $snapshot['active'] }}</p>
                </div>
                @if ($snapshot['last_change'])
                    <small>Diperbarui {{ $snapshot['last_change']->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H.i') }} WIB</small>
                @else
                    <small>Tanggal perubahan belum tercatat</small>
                @endif
            </div>

            <ol class="tracking-stepper" aria-label="Status pesanan">
                @foreach ($groups as $group)
                    @php
                        $previousDone = $loop->first || $groups[$loop->index - 1]['done'];
                        $isActive = ! $snapshot['cancelled']
                            && ! $group['done']
                            && $previousDone
                            && ($loop->index !== 2 || $order->status === 'produksi');
                    @endphp
                    <li class="tracking-step {{ $group['done'] ? 'is-done' : ($isActive ? 'is-active' : '') }}">
                        <span class="tracking-dot" aria-hidden="true">{{ $group['done'] ? '✓' : $loop->iteration }}</span>
                        <div class="tracking-step-info">
                            <strong>{{ $group['label'] }}</strong>
                            <small>
                                @if ($group['date'])
                                    {{ $group['date']->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H.i') }} WIB
                                @elseif ($group['done'])
                                    Tanggal belum tercatat
                                @elseif ($isActive)
                                    Sedang berlangsung
                                @else
                                    Belum dimulai
                                @endif
                            </small>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="tracking-detail">
                <h2>Rincian pengerjaan</h2>
                <ul>
                    @foreach ($snapshot['steps'] as $step)
                        @if (in_array($step['key'], ['preparation', 'cutting', 'sewing', 'custom', 'finishing', 'quality', 'ready']))
                            <li>
                                <span class="tracking-check {{ $step['done'] ? 'is-done' : '' }}" aria-hidden="true">{{ $step['done'] ? '✓' : '○' }}</span>
                                <span>{{ $step['label'] }}</span>
                                <small>
                                    @if ($step['completed_at'])
                                        {{ $step['completed_at']->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H.i') }} WIB
                                    @elseif ($step['done'])
                                        Tanggal belum tercatat
                                    @else
                                        Belum selesai
                                    @endif
                                </small>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
            <p class="tracking-note">Tanggal selesai merupakan perkiraan dan dapat lebih cepat atau lebih lambat jika ada kendala produksi.</p>
        </div>
    </main>
@endsection
