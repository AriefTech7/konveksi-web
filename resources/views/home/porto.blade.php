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
                    Jelajahi berbagai hasil pengerjaan seragam kerja, kemeja PDL/PDH, kaos komunitas, hingga jaket custom yang telah selesai diproduksi di workshop kami.
                </p>
            </div>

            <div class="portfolio-search-box">
                <form action="{{ url('/portofolio') }}" method="GET" class="portfolio-search-form">
                    <i class="fas fa-search search-icon"></i>
                    <input
                        type="text"
                        name="q"
                        aria-label="Cari portofolio"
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
                    Pilih kategori di bawah untuk melihat detail potongan, bahan, serta hasil bordir dan sablon dari tiap proyek yang telah kami selesaikan.
                </p>
            </div>
        </div>

        <input type="radio" name="porto_filter" id="porto-cat-all" class="porto-radio" checked>
        @foreach ($kategoris ?? [] as $kat)
            <input type="radio" name="porto_filter" id="porto-cat-{{ $kat->kategori_id }}" class="porto-radio">
        @endforeach

        <div class="gallery-filter-bar">
            <div class="filter-tabs">
                <a href="{{ request()->fullUrlWithQuery(['kategori_id' => null, 'page' => null]) . '#gallery-porto'}}"
                   class="filter-tab {{ !request('kategori_id') ? 'active' : '' }}">
                    Semua Produk <span class="tab-count">{{ $totalPortfolios }}</span>
                </a>

                @foreach ($kategoris ?? [] as $kat)
                    <a href="{{ request()->fullUrlWithQuery(['kategori_id' => $kat->kategori_id, 'page' => null]) . '#gallery-porto'}}"
                       class="filter-tab {{ (string) request('kategori_id') === (string) $kat->kategori_id ? 'active' : '' }}">
                        {{ $kat->nama_kategori }}
                    </a>
                @endforeach
            </div>
            @if (request('kategori_id') || request('q'))
                <a href="{{ url('/portofolio') }}" class="btn-clear-filter">
                    <i class="fas fa-times"></i> Reset Filter
                </a>
            @endif
        </div>

        <div class="gallery-grid" id="portfolioGrid">
            @forelse ($portfolios as $item)
                <div class="gallery-card">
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
                    <p>Belum ada dokumentasi portofolio yang sesuai dengan filter atau pencarian Anda.</p>
                </div>
            @endforelse
        </div>
        @if ($portfolios->hasPages())
            <div class="gallery-pagination-wrapper">
                <div class="pagination-info">
                    Menampilkan <strong>{{ $portfolios->firstItem() }}–{{ $portfolios->lastItem() }}</strong>
                    dari <strong>{{ $portfolios->total() }}</strong> portofolio
                </div>
                <nav class="custom-pagination" aria-label="Navigasi halaman portofolio">
                    @if ($portfolios->onFirstPage())
                        <span class="page-btn disabled" aria-disabled="true">&lsaquo;</span>
                    @else
                        <a class="page-btn" href="{{ $portfolios->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">&lsaquo;</a>
                    @endif

                    @foreach ($portfolios->getUrlRange(1, $portfolios->lastPage()) as $page => $url)
                        @if ($page == $portfolios->currentPage())
                            <span class="page-btn active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="page-btn" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($portfolios->hasMorePages())
                        <a class="page-btn" href="{{ $portfolios->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">&rsaquo;</a>
                    @else
                        <span class="page-btn disabled" aria-disabled="true">&rsaquo;</span>
                    @endif
                </nav>
            </div>
        @endif
        <div class="gallery-bottom-cta">
            <div class="bottom-cta-text">
                <span class="bottom-cta-eyebrow">CUSTOM APPAREL &amp; SERAGAM</span>
                <h3>Punya Konsep Desain Sendiri untuk Tim atau Instansimu?</h3>
                <p>Diskusikan model pakaian, rekomendasi bahan, hingga estimasi biaya produksi langsung bersama tim kami tanpa dipungut biaya.</p>
            </div>
            @if ($whatsappUrl)
                <a href="{{ $whatsappUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-bottom-cta">
                    <i class="fab fa-whatsapp"></i> Konsultasi Desain Gratis
                </a>
            @endif
        </div>
    </div>
</section>
@endsection
