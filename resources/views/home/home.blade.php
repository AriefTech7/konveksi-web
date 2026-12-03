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
                    <a href="{{ $whatsappUrl }}" target="_blank" class="btn-bento-primary">
                        <i class="fab fa-whatsapp"></i>
                        Pesan Sekarang
                    </a>
                @endif
                <a href="#daftar-harga" class="btn-bento-outline">
                    Lihat Daftar Harga
                </a>
            </div>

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
    <section id="faq" aria-labelledby="faq-title">
        <h2 id="faq-title">Pertanyaan yang Sering Diajukan</h2>
        @foreach ($faqs as $faq)
            <details>
                <summary>{{ $faq->pertanyaan }}</summary>
                <div>{!! str($faq->jawaban)->sanitizeHtml() !!}</div>
            </details>
        @endforeach
    </section>
@endsection
