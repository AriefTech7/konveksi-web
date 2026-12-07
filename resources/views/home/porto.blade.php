@extends('layouts.app')
@section('content')
<section class="portfolio-page-header">
    <div class="portfolio-page-container">
        <div class="portfolio-header-grid">
            <div class="portfolio-header-info">
                <span class="portfolio-page-eyebrow">PORTOFOLIO UPDATE &bull; COMOS PROJECT</span>
                <h1 class="portfolio-page-title">
                    Dokumentasi Asli Hasil Produksi <span>Comos Project</span>
                </h1>
                <p class="portfolio-page-subtitle">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit eveniet, excepturi nam molestiae blanditiis iusto iste voluptas reprehenderit quos veniam?
                </p>
            </div>

            <div class="portfolio-search-box">
                <form action="{{ url('/portofolio') }}" method="GET" class="portfolio-search-form">
                    <i class="fas fa-search search-icon"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari portofolio (misal: Kemeja PDL, Kaos, Jaket)..."
                        class="portfolio-search-input"
                    >
                    <button type="submit" class="btn-search-portfolio">Cari</button>
                </form>
            </div>
        </div>
    </div>
</section>
<section class="gallery-section" id="gallery-porto">
    <div class="gallery-container">
        <div class="gallery-header">
            <div class="gallery-header-text">
                <span class="gallery-eyebrow">SEMUA HASIL PRODUKSI</span>
                <h2 class="gallery-title">Galeri Portofolio</h2>
                <p class="gallery-subtitle">
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptate nisi tempore non fugiat expedita totam..
                </p>
            </div>
        </div>

        <!-- Radio tersembunyi untuk kontrol filter tanpa reload & tanpa ubah URL -->
        <input type="radio" name="porto_filter" id="porto-cat-all" class="porto-radio" checked>
        @foreach ($kategoris ?? [] as $kat)
            <input type="radio" name="porto_filter" id="porto-cat-{{ $kat->kategori_id }}" class="porto-radio">
        @endforeach

        <div class="gallery-filter-bar">
            <div class="filter-tabs">
                <label for="porto-cat-all" class="filter-tab">
                    Semua Produk <span class="tab-count">{{ $portfolios->count() }}</span>
                </label>

                @foreach ($kategoris ?? [] as $kat)
                    <label for="porto-cat-{{ $kat->kategori_id }}" class="filter-tab">
                        {{ $kat->nama_kategori }}
                    </label>
                @endforeach
            </div>

            @if (request('q'))
                <a href="{{ url('/portofolio#gallery-porto') }}" class="btn-clear-filter">
                    <i class="fas fa-times"></i> Reset Pencarian
                </a>
            @endif
        </div>

        <div class="gallery-grid" id="portfolioGrid">
            @forelse ($portfolios as $item)
                <div class="gallery-card" data-kat="{{ $item->kategori_id }}">
                    <div class="gallery-img-wrapper">
                        @if ($item->gambar_portofolio)
                            <img
                                src="{{ asset('storage/' . $item->gambar_portofolio) }}"
                                alt="{{ $item->nama_portofolio }}"
                                loading="lazy"
                            >
                        @else
                            <img
                                src="{{ asset('images/default-product.png') }}"
                                alt="{{ $item->nama_portofolio }}"
                            >
                        @endif
                    </div>

                    <div class="gallery-card-body">
                        <span class="gallery-card-eyebrow">
                            {{ strtoupper($item->kategori->nama_kategori ?? 'CUSTOM APPAREL') }}
                        </span>
                        <h3 class="gallery-card-title" title="{{ $item->nama_portofolio }}">
                            {{ $item->nama_portofolio }}
                        </h3>
                        @if (!empty($item->deskripsi_portofolio))
                            <p class="gallery-card-desc">{{ $item->deskripsi_portofolio }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="gallery-empty">
                    <i class="fas fa-images"></i>
                    <p>Belum ada dokumentasi portofolio yang sesuai dengan pencarian Anda.</p>
                </div>
            @endforelse
        </div>

        <div class="gallery-bottom-cta">
            <div class="bottom-cta-text">
                <span class="bottom-cta-eyebrow">CUSTOM APPAREL &amp; SERAGAM</span>
                <h3>Lorem ipsum dolor, sit amet consectetur adipisicing.</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Molestiae sint quis saepe cum..</p>
            </div>
            <a href="https://wa.me/6285272212488?text={{ urlencode('Halo Comos Project, saya ingin konsultasi pembuatan seragam custom.') }}"
               target="_blank"
               class="btn-bottom-cta">
                <i class="fab fa-whatsapp"></i> Konsultasi Desain Gratis
            </a>
        </div>
    </div>
</section>
@endsection
