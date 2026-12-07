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
    <section class="tracking-intro" id="lacak-pesanan">
        <div class="tracking-intro-inner">
            <div>
                <span class="tracking-eyebrow">PROGRES PESANAN</span>
                <h2>Lacak pengerjaan pesananmu</h2>
                <p>Setelah pesanan dikonfirmasi, minta tautan tracking pribadi dari tim kami. Tautan tersebut menampilkan tahap produksi dan perkiraan selesai untuk satu pesanan.</p>
            </div>
            @if ($whatsappUrl)
                <a class="tracking-contact" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Minta tautan tracking <span aria-hidden="true">↗</span></a>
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
    <section class="order-section" id="form-pemesanan">
        <div class="order-container">
            <div class="order-header">
                <span class="order-eyebrow">FORMULIR PEMESANAN CUSTOM</span>
                <h1 class="order-title">Mulai Konsultasi &amp; Pesan <span>Seragam Custom</span></h1>
                <p class="order-subtitle">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Deserunt nobis eius officia, earum quis porro.
                    Dolore quaerat expedita quas architecto possimus voluptatibus necessitatibus quasi aspernatur?
                </p>
            </div>

            <div class="order-form-card">
                @if (session('order_submitted'))
                    <p class="order-feedback order-feedback-success" role="status">Permintaan pesanan berhasil dikirim.</p>
                @endif
                @if ($errors->any())
                    <div class="order-feedback order-feedback-error" role="alert">
                        <p>Periksa kembali data berikut:</p>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form class="order-form" action="{{ route('order-requests.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="form-group-block">
                        <h3 class="form-block-title">
                            <span class="step-number">01</span> Informasi Pemesan
                        </h3>

                        <div class="form-row-2">
                            <div class="form-field">
                                <label for="nama_customer">Nama Customer / Instansi <span class="req">*</span></label>
                                <input type="text" id="nama_customer" name="nama_customer"
                                    value="{{ old('nama_customer') }}" required
                                    placeholder="Contoh: Budi Santoso / Himpunan TI PCR">
                            </div>
                            <div class="form-field">
                                <label for="nomor_whatsapp">Nomor WhatsApp Aktif <span class="req">*</span></label>
                                <input type="tel" id="nomor_whatsapp" name="nomor_whatsapp"
                                    value="{{ old('nomor_whatsapp') }}" required
                                    placeholder="Contoh: 081234567890">
                            </div>
                        </div>

                        <div class="form-field">
                                <label for="alamat">Alamat Lengkap Pengiriman / Domisili <span class="opt">(Opsional)</span></label>
                                <textarea id="alamat" name="alamat" rows="2"
                                placeholder="Masukkan alamat lengkap (Jalan, Kelurahan, Kecamatan, Kota)">{{ old('alamat') }}</textarea>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <div class="form-group-block">
                        <h3 class="form-block-title">
                            <span class="step-number">02</span> Detail Spesifikasi Baju
                        </h3>

                        <div class="form-row-2">
                            <div class="form-field">
                                <label for="katalog_id">Nama / Jenis Baju <span class="req">*</span></label>
                                <select id="katalog_id" name="katalog_id" required>
                                    <option value="">Pilih produk</option>
                                    @foreach ($katalog as $produk)
                                        <option value="{{ $produk->katalog_id }}" @selected(old('katalog_id') == $produk->katalog_id)>
                                            {{ $produk->nama_katalog }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-field">
                                <label for="bahan_id">Pilihan Bahan Baju (Opsional)</label>
                                <select id="bahan_id" name="bahan_id">
                                    <option value="">Belum menentukan bahan</option>
                                    @foreach ($katalogBahan as $bahan)
                                        <option value="{{ $bahan->bahan_id }}" @selected(old('bahan_id') == $bahan->bahan_id)>
                                            {{ $bahan->nama_bahan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row-3">
                            <div class="form-field">
                                <label for="jumlah_pesanan">Jumlah Pesanan (Pcs) <span class="req">*</span></label>
                                <input type="number" id="jumlah_pesanan" name="jumlah_pesanan" min="1"
                                    max="1000000" value="{{ old('jumlah_pesanan') }}" required placeholder="Contoh: 24">
                            </div>
                            <div class="form-field">
                                <label for="ukuran_detail">Rincian Ukuran <span class="opt">(Opsional)</span></label>
                                <input type="text" id="ukuran_detail" name="ukuran_detail"
                                    value="{{ old('ukuran_detail') }}" placeholder="Contoh: S(4), M(10), L(8), XL(2)">
                            </div>
                            <div class="form-field">
                                <label for="deadline_kebutuhan">Deadline Kebutuhan <span class="opt">(Opsional)</span></label>
                                <input type="date" id="deadline_kebutuhan" name="deadline_kebutuhan"
                                    value="{{ old('deadline_kebutuhan') }}">
                            </div>
                        </div>
                        <div class="form-field">
                            <label for="deskripsi_kebutuhan">Deskripsi Kebutuhan &amp; Detail Bordir/Sablon <span
                                    class="opt">(Opsional)</span></label>
                            <textarea id="deskripsi_kebutuhan" name="deskripsi_kebutuhan" rows="4"
                                placeholder="Jelaskan warna kain, posisi bordir/sablon (dada kiri, punggung, lengan), variasi list, kancing, atau catatan khusus lainnya...">{{ old('deskripsi_kebutuhan') }}</textarea>
                        </div>

                        <div class="form-field">
                            <label for="file_desain">
                                File Desain / Referensi Gambar <span class="opt">(Opsional)</span>
                            </label>
                            <div class="file-upload-box">
                                <input type="file" id="file_desain" name="file_desain"
                                    accept=".jpg,.jpeg,.png,.pdf,.webp">
                                <div class="file-upload-hint">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Unggah file mockup, logo, atau referensi model (JPG/JPEG, PNG, PDF, WEBP — maks.
                                        10MB). Kosongkan jika belum ada desain.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-submit-bar">
                        <button type="submit" class="btn-submit-order">
                            <span>Kirim Data Pemesanan</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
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
