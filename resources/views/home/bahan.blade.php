@extends('layouts.app')
@section('content')
<section class="fabric-hero-section">
    <div class="fabric-hero-container">
        <div class="fabric-hero-grid">
            <div class="fabric-hero-content">
                <span class="fabric-eyebrow">COMOS PROJECT &bull; PANDUAN KAIN PRODUKSI</span>
                <h1 class="fabric-hero-title">
                    Pilih Jenis Bahan Sesuai <span>Kebutuhan Produksi</span> Anda
                </h1>
                <p class="fabric-hero-subtitle">
                    Kami membantu menentukan material kain terbaik—mulai dari ketebalan serat, sirkulasi udara, hingga ketahanan warna—meskipun Anda memesan secara online dari luar kota.
                </p>

                <div class="fabric-hero-actions">
                    @if ($whatsappUrl)
                        <a href="{{ $whatsappUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-fabric-primary">
                            <i class="fab fa-whatsapp"></i>
                            <span>Konsultasi Bahan via WhatsApp</span>
                        </a>
                    @endif
                    <a href="#katalog-bahan" class="btn-fabric-outline">
                        <span>Lihat Katalog Bahan</span>
                        <i class="fas fa-arrow-down"></i>
                    </a>
                </div>
            </div>

            <div class="fabric-showcase-stack">
                <div class="fabric-highlight-card accent-orange">
                    <div class="fabric-card-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="fabric-card-detail">
                        <div class="fabric-card-top">
                            <h3>Seri Drill &amp; Seragam Kerja</h3>
                        </div>
                        <p>Tenunan serat diagonal yang kokoh, tidak mudah kusut, dan tahan gesekan untuk kemeja PDL, PDH, maupun seragam lapangan.</p>
                    </div>
                </div>

                <div class="fabric-highlight-card accent-yellow">
                    <div class="fabric-card-icon">
                        <i class="fas fa-wind"></i>
                    </div>
                    <div class="fabric-card-detail">
                        <div class="fabric-card-top">
                            <h3>Seri Cotton &amp; Pique</h3>
                        </div>
                        <p>Berbahan serat kapas alami yang lembut di kulit, sejuk, dan menyerap keringat optimal untuk kaos event maupun polo shirt.</p>
                    </div>
                </div>

                <div class="fabric-highlight-card accent-brown">
                    <div class="fabric-card-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="fabric-card-detail">
                        <div class="fabric-card-top">
                            <h3>Seri Fleece &amp; Taslan</h3>
                        </div>
                        <p>Gramasi tebal bertekstur hangat serta opsi lapisan tahan angin yang ideal untuk pembuatan jaket, hoodie, dan almamater.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="fabric-catalog-section" id="katalog-bahan">
    <div class="fabric-catalog-container">
        <div class="fabric-catalog-header">
            <span class="fabric-catalog-eyebrow">KATALOG MATERIAL KAIN</span>
            <h2 class="fabric-catalog-title">Daftar Jenis Bahan Produksi</h2>
            <p class="fabric-catalog-subtitle">
                Kenali karakter serat, tingkat kualitas, dan ketersediaan stok tiap jenis kain sebelum menentukan pilihan untuk pesananmu.
            </p>
        </div>

        <input type="checkbox" id="toggle-load-more" class="load-more-checkbox">

        @php
            $bahans = $bahans ?? \App\Models\katalog_bahan::latest('bahan_id')->get();
        @endphp

        <div class="fabric-grid">
            @forelse ($bahans as $bahan)
                @php
                    $isTersedia = is_bool($bahan->status_ketersediaan) || is_numeric($bahan->status_ketersediaan)
                        ? (bool) $bahan->status_ketersediaan
                        : strtolower((string) $bahan->status_ketersediaan) === 'tersedia';
                @endphp

                <div class="fabric-card {{ $loop->iteration > 6 ? 'extra-fabric-card' : '' }}">
                    <div class="fabric-img-wrapper">
                        @if ($bahan->gambar_bahan)
                            <img
                                src="{{ asset('storage/' . $bahan->gambar_bahan) }}"
                                alt="{{ $bahan->nama_bahan }}"
                                loading="lazy"
                            >
                        @else
                            <img
                                src="{{ asset('images/default-fabric.png') }}"
                                alt="{{ $bahan->nama_bahan }}"
                            >
                        @endif

                        @if (!empty($bahan->kualitas_bahan))
                            <span class="fabric-tier-tag">{{ $bahan->kualitas_bahan }}</span>
                        @endif
                    </div>

                    <div class="fabric-card-body">
                        <h3 class="fabric-card-title">{{ $bahan->nama_bahan }}</h3>
                        <p class="fabric-card-desc">{{ $bahan->deskripsi }}</p>

                        <div class="fabric-specs-list">
                            <div class="spec-row">
                                <span class="spec-label">Kualitas</span>
                                <span class="spec-colon">:</span>
                                <span class="spec-value">{{ $bahan->kualitas_bahan ?? '-' }}</span>
                            </div>
                            <div class="spec-row">
                                <span class="spec-label">Ketersediaan</span>
                                <span class="spec-colon">:</span>
                                <span class="spec-value">
                                    @if ($isTersedia)
                                        <span class="stock-badge available">
                                            <span class="stock-dot"></span> Tersedia
                                        </span>
                                    @else
                                        <span class="stock-badge unavailable">
                                            <span class="stock-dot"></span> Pre-Order / Kosong
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="fabric-card-actions" style="grid-template-columns: 1fr;">
                            <label for="modal-bahan-{{ $bahan->bahan_id }}" class="btn-fabric-pdf" style="cursor: pointer;">
                                <i class="fas fa-eye"></i>
                                <span>Detail Bahan</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail Bahan (Muncul tanpa reload & tanpa ubah URL) -->
                <input type="checkbox" id="modal-bahan-{{ $bahan->bahan_id }}" class="fabric-modal-toggle">
                <div class="fabric-modal-overlay">
                    <label for="modal-bahan-{{ $bahan->bahan_id }}" class="fabric-modal-backdrop"></label>

                    <div class="fabric-modal-box">
                        <label for="modal-bahan-{{ $bahan->bahan_id }}" class="fabric-modal-close" title="Tutup">
                            <i class="fas fa-times"></i>
                        </label>

                        <div class="fabric-modal-header">
                            @if ($bahan->gambar_bahan)
                                <img src="{{ asset('storage/' . $bahan->gambar_bahan) }}" alt="{{ $bahan->nama_bahan }}">
                            @else
                                <img src="{{ asset('images/default-fabric.png') }}" alt="{{ $bahan->nama_bahan }}">
                            @endif

                            <div class="fabric-modal-badges">
                                @if (!empty($bahan->kualitas_bahan))
                                    <span class="modal-quality-tag">{{ $bahan->kualitas_bahan }}</span>
                                @endif
                                @if ($isTersedia)
                                    <span class="stock-badge available">
                                        <span class="stock-dot"></span> Tersedia
                                    </span>
                                @else
                                    <span class="stock-badge unavailable">
                                        <span class="stock-dot"></span> Pre-Order / Kosong
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="fabric-modal-content">
                            <span class="modal-eyebrow">SPESIFIKASI LENGKAP MATERIAL</span>
                            <h3 class="modal-title">{{ $bahan->nama_bahan }}</h3>

                            <div class="modal-desc-scroll">
                                {!! nl2br(e($bahan->deskripsi)) !!}
                            </div>

                            <div class="fabric-modal-footer">
                                <label for="modal-bahan-{{ $bahan->bahan_id }}" class="btn-modal-secondary">
                                    Tutup
                                </label>
                                <a href="{{ url('/pemesanan') }}" class="btn-modal-primary">
                                    <i class="fas fa-shopping-bag"></i>
                                    <span>Pesan Sekarang</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="fabric-empty">
                    <i class="fas fa-layer-group"></i>
                    <p>Data jenis bahan belum tersedia di katalog.</p>
                </div>
            @endforelse
        </div>

        @if ($bahans->count() > 6)
            <div class="fabric-load-more-wrapper">
                <label for="toggle-load-more" class="btn-load-more">
                    <span>Load More</span>
                    <i class="fas fa-chevron-down"></i>
                </label>
            </div>
        @endif
    </div>
</section>
</section>
@endsection
