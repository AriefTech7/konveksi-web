@extends('layouts.app')
@section('content')
    <section class="hero-centered">
        <div class="centered-container">
            <span class="centered-tag">COMOS PROJECT &bull; PEKANBARU</span>
            <h1 class="centered-title">Lorem, ipsum. &amp; Lorem ipsum dolor sit.</h1>
            <p class="centered-subtitle">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Mollitia, dolore quas. Illum veritatis, rerum,
                quaerat ipsa labore ipsam mollitia maxime laboriosam officiis eaque consectetur, et ex deleniti quod iure.
                Reiciendis?.
            </p>

            <div class="centered-cta">
                @if ($whatsappUrl)
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="btn-bento-primary">
                        <i class="fab fa-whatsapp"></i>
                        Konsultasi via WhatsApp
                    </a>
                @endif
                <a href="#daftar-harga" class="btn-bento-outline">
                    Lihat Daftar Harga
                </a>
            </div>
            @if ($whatsappUrl)
                <p class="cta-guidance">Konsultasi lewat chat tidak otomatis membuat permintaan pesanan.</p>
            @endif

            <div class="centered-cards">
                <div class="showcase-box">
                    <span class="box-badge">Lorem.</span>
                    <h4>Lorem, ipsum. &amp; Lorem.</h4>
                    <p>Lorem, ipsum dolor. &amp; Lorem ipsum dolor sit amet consectetur..</p>
                </div>
                <div class="showcase-box active-box">
                    <span class="box-badge badge-yellow">Lorem, ipsum.</span>
                    <h4>Lorem. &amp; Lorem, ipsum.</h4>
                    <p>Lorem ipsum dolor sit. &amp; Lorem ipsum dolor sit amet. Lorem.</p>
                </div>
                <div class="showcase-box">
                    <span class="box-badge">Lorem, ipsum. &amp; Lorem.</span>
                    <h4>Lorem. &amp; Lorem, ipsum.</h4>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="tracking-intro" id="lacak-pesanan">
        <div class="tracking-intro-inner">
            <div>
                <span class="tracking-eyebrow">PROGRES PESANAN</span>
                <h2>Lacak pengerjaan pesananmu</h2>
                <p>Setelah pesanan dikonfirmasi, minta tautan tracking pribadi dari tim kami. Siapkan nama pemesan dan nomor order atau referensi permintaan agar kami dapat menemukan pesanan Anda. Tautan tersebut menampilkan tahap produksi dan perkiraan selesai untuk satu pesanan.</p>
            </div>
            @if ($trackingWhatsappUrl)
                <a class="tracking-contact" href="{{ $trackingWhatsappUrl }}" target="_blank" rel="noopener noreferrer">Minta tautan tracking <span aria-hidden="true">↗</span></a>
            @endif
        </div>
    </section>
    <section class="catalog-section" id="katalog">
        <div class="catalog-container">
            <div class="catalog-header">
                <span class="catalog-eyebrow">CUSTOM PRODUK</span>
                <h2 class="catalog-title">Lorem ipsum dolor sit amet..</h2>
                <p class="catalog-subtitle">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellat, eius.
                </p>
            </div>
            <div class="catalog-grid">
                @forelse ($produks->take(10) as $item)
                    <a target="_blank" class="catalog-card">
                        <div class="catalog-img-box">
                            @if ($item->gambar_kategori)
                                <img src="{{ asset('storage/' . $item->gambar_kategori) }}" alt="{{ $item->nama_kategori }}"
                                    loading="lazy">
                            @else
                                <img src="{{ asset('images/default-product.png') }}" alt="{{ $item->nama_kategori }}">
                            @endif
                        </div>

                        <div class="catalog-info">
                            <h3>{{ $item->nama_kategori }}</h3>
                            <p>{{ $item->deskripsi_kategori ?? 'Custom Model & Bahan' }}</p>
                        </div>
                    </a>
                @empty
                    <div class="catalog-empty">
                        <i class="fas fa-tshirt"></i>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <section class="portfolio-section" id="portofolio">
        <div class="portfolio-container">
            <div class="portfolio-header">
                <div class="portfolio-header-left">
                    <span class="portfolio-eyebrow">PORTFOLIO PRODUKSI</span>
                    <h2 class="portfolio-title">Cek detail jahitan, bordir, dan sablon kami.</h2>
                    <p class="portfolio-subtitle">
                        Lihat hasil pengerjaan asli mulai dari pemilihan bahan hingga finishing sebelum kamu memutuskan
                        pesan.
                    </p>
                </div>
                <div class="portfolio-header-right">
                    <a href="{{ url('/portofolio') }}" class="btn-portfolio-primary">
                        <span>Buka Portofolio</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="portfolio-highlights">
                    <div class="highlight-card">
                        <div class="highlight-icon">
                            <i class="fas fa-cut"></i>
                        </div>
                        <div class="highlight-body">
                            <h3>Jahitan Rapi &amp; Presisi</h3>
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Necessitatibus exercitationem
                                ducimus perferendis?</p>
                        </div>
                    </div>

                    <div class="highlight-card">
                        <div class="highlight-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="highlight-body">
                            <h3>Bordir Komputer Padat</h3>
                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consequatur, rem?</p>
                        </div>
                    </div>

                    <div class="highlight-card">
                        <div class="highlight-icon">
                            <i class="fas fa-paint-brush"></i>
                        </div>
                        <div class="highlight-body">
                            <h3>Sablon Tajam &amp; Awet</h3>
                            <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. In atque corporis ea?</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="order-section order-teaser">
        <div class="order-container">
            <div class="order-header">
                <span class="order-eyebrow">PERMINTAAN SERAGAM CUSTOM</span>
                <h2 class="order-title">Sudah punya detail <span>pesanan?</span></h2>
                <p class="order-subtitle">Kirim spesifikasi Anda untuk ditinjau tim kami. Kami akan menghubungi Anda melalui WhatsApp untuk membahas penawaran.</p>
            </div>
            <a href="{{ route('order-requests.create') }}" class="btn-submit-order order-teaser-link">
                Buat Permintaan <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </section>
    <section class="faq-section" id="faq">
        <div class="faq-container">
            <div class="faq-header">
                <span class="faq-eyebrow">FAQ &bull; PERTANYAAN UMUM</span>
                <h2 class="faq-title">Hal yang Sering Ditanyakan</h2>
            </div>
            <div class="faq-list">
                @foreach ($faqs as $faq)
                    <details class="faq-item">
                        <summary class="faq-question">
                            <span>{{ $faq->pertanyaan }}</span>
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </summary>
                        <div class="faq-answer">
                            <p>
                                {!! str($faq->jawaban)->sanitizeHtml() !!}
                            </p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endsection
