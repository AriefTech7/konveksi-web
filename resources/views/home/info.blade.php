@extends('layouts.app')
@section('content')
<section class="howto-hero-section">
    <div class="howto-hero-container">
        <div class="howto-hero-grid">
            <!-- Sisi Kiri: Eyebrow, Judul & 2 Tombol Aksi -->
            <div class="howto-hero-content">
                <span class="howto-eyebrow">CARA PEMESANAN &bull; COMOS PROJECT</span>
                <h1 class="howto-hero-title">
                    Pesan dari Mana Saja, Prosesnya Tetap <span>Jelas dan Terpantau</span>
                </h1>
                <p class="howto-hero-subtitle">
                    Dari konsultasi desain, pemilihan kain, hingga pengiriman paket ke alamatmu — semua dapat dilakukan secara online, termasuk untuk pemesanan dari luar kota Pekanbaru maupun luar pulau.
                </p>

                <div class="howto-hero-actions">
                    <a href="https://wa.me/6285272212488?text={{ urlencode('Halo Comos Project, saya ingin konsultasi pemesanan seragam custom.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-howto-primary">
                        <i class="fab fa-whatsapp"></i>
                        <span>Konsultasi via WhatsApp</span>
                    </a>

                    <a href="#pengiriman-luar-kota" class="btn-howto-outline">
                        <i class="fas fa-truck"></i>
                        <span>Info Luar Kota / Pulau</span>
                    </a>
                </div>
            </div>

            <!-- Sisi Kanan: 3 Kartu Jaminan Proses Online (Pengganti Foto Model Referensi) -->
            <div class="howto-process-stack">
                <div class="howto-step-card">
                    <div class="howto-step-badge">01</div>
                    <div class="howto-step-info">
                        <h3>Konsultasi &amp; Simulasi Desain Online</h3>
                        <p>Kirim referensi model via WhatsApp atau form pemesanan, tim kami bantu buatkan rincian harga serta mockup sebelum produksi.</p>
                    </div>
                </div>

                <div class="howto-step-card">
                    <div class="howto-step-badge">02</div>
                    <div class="howto-step-info">
                        <h3>Update Progres Produksi Berkala</h3>
                        <p>Pantau tahap pemotongan kain, bordir/sablon, hingga penjahitan secara transparan lewat tautan tracking pesanan pribadimu.</p>
                    </div>
                </div>

                <div class="howto-step-card">
                    <div class="howto-step-badge">03</div>
                    <div class="howto-step-info">
                        <h3>Quality Control &amp; Pengiriman Aman</h3>
                        <p>Setiap pakaian melewati pengecekan ukuran dan kerapian jahitan sebelum dikemas rapi dan dikirim ke seluruh Indonesia.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="flow-steps-section" id="alur-pemesanan">
    <div class="flow-steps-container">
        <!-- Header Section -->
        <div class="flow-steps-header">
            <span class="flow-eyebrow">ALUR PEMESANAN &bull; COMOS PROJECT</span>
            <h2 class="flow-title">Begini Prosesnya dari Awal Sampai <span>Barang Diterima</span></h2>
            <p class="flow-subtitle">
                Berlaku sama untuk pemesanan dalam kota Pekanbaru maupun pengiriman luar pulau — cukup ikuti 6 tahapan terstruktur berikut, tim kami yang mendampingi hingga paket tiba.
            </p>
        </div>

        <!-- Grid 6 Langkah (3 Kolom x 2 Baris) -->
        <div class="flow-cards-grid">
            <!-- Langkah 01 -->
            <div class="flow-step-card">
                <div class="flow-card-top">
                    <div class="flow-icon-box">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <span class="flow-step-num">01</span>
                </div>
                <h3 class="flow-card-title">Konsultasi Pemesanan</h3>
                <p class="flow-card-desc">
                    Hubungi admin via WhatsApp atau isi form pemesanan — sampaikan jenis pakaian, estimasi jumlah, pilihan kain, dan target waktu kebutuhanmu.
                </p>
            </div>

            <!-- Langkah 02 -->
            <div class="flow-step-card">
                <div class="flow-card-top">
                    <div class="flow-icon-box">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <span class="flow-step-num">02</span>
                </div>
                <h3 class="flow-card-title">Visual Desain &amp; Pilihan Warna</h3>
                <p class="flow-card-desc">
                    Tim desain kami menyiapkan preview mockup digital beserta rekomendasi kombinasi warna kain dan posisi bordir/sablon sesuai kebutuhanmu.
                </p>
            </div>

            <!-- Langkah 03 -->
            <div class="flow-step-card">
                <div class="flow-card-top">
                    <div class="flow-icon-box">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <span class="flow-step-num">03</span>
                </div>
                <h3 class="flow-card-title">Approve Desain &amp; Ukuran</h3>
                <p class="flow-card-desc">
                    Periksa ulang detail mockup, warna bahan, serta rincian ukuran tiap peserta. Produksi baru dijadwalkan setelah seluruh detail kamu setujui.
                </p>
            </div>

            <!-- Langkah 04 -->
            <div class="flow-step-card">
                <div class="flow-card-top">
                    <div class="flow-icon-box">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <span class="flow-step-num">04</span>
                </div>
                <h3 class="flow-card-title">DP (Down Payment)</h3>
                <p class="flow-card-desc">
                    Lakukan pembayaran DP untuk mengunci antrean jadwal dan pengadaan bahan. Sisa pelunasan dibayarkan saat pesanan selesai dan siap dikirim.
                </p>
            </div>

            <!-- Langkah 05 -->
            <div class="flow-step-card">
                <div class="flow-card-top">
                    <div class="flow-icon-box">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <span class="flow-step-num">05</span>
                </div>
                <h3 class="flow-card-title">Proses Produksi</h3>
                <p class="flow-card-desc">
                    Proses pemotongan, bordir/sablon, dan penjahitan berjalan di workshop. Kami kirimkan foto/video update progres serta akses tautan tracking berkala.
                </p>
            </div>

            <!-- Langkah 06 -->
            <div class="flow-step-card">
                <div class="flow-card-top">
                    <div class="flow-icon-box">
                        <i class="fas fa-truck"></i>
                    </div>
                    <span class="flow-step-num">06</span>
                </div>
                <h3 class="flow-card-title">Pengiriman &amp; Penerimaan</h3>
                <p class="flow-card-desc">
                    Setelah lolos pengecekan kualitas, paket dikemas rapi dan dikirim ke alamat tujuan lengkap dengan nomor resi yang bisa dipantau hingga diterima.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="shipping-section" id="pengiriman-luar-kota">
    <div class="shipping-container">
        <!-- Header Section -->
        <div class="shipping-header">
            <span class="shipping-eyebrow">LUAR KOTA &amp; LUAR PULAU &bull; COMOS PROJECT</span>
            <h2 class="shipping-title">Bisa Dipesan dari Mana Saja di <span>Seluruh Indonesia</span></h2>
            <p class="shipping-subtitle">
                Berlokasi di Pekanbaru namun siap melayani pengiriman ke berbagai daerah dan luar pulau. Seluruh proses konsultasi, pengecekan sample, hingga pelacakan paket berjalan transparan secara online.
            </p>
        </div>

        <!-- Blok Utama: Kiri Panel Pengiriman Gelap + Kanan Grid 2x2 Jaminan Layanan -->
        <div class="shipping-main-grid">
            <!-- Kiri: Kartu Info Ekspedisi & Pengiriman -->
            <div class="shipping-dark-panel">
                <div class="shipping-panel-top">
                    <span class="panel-eyebrow">EKSPEDISI &amp; LOGISTIK</span>
                    <h3>Pengiriman Aman ke Kota Tujuanmu</h3>
                    <p>
                        Pesanan dikirim dari workshop kami di Pekanbaru menggunakan ekspedisi reguler terpercaya (JNE, J&amp;T, SiCepat) maupun kargo udara/darat untuk partai besar.
                    </p>
                </div>

                <ul class="shipping-checklist">
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Packing berlapis &amp; tahan lembap untuk pengiriman antarpulau</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Nomor resi resmi dikirimkan segera setelah paket diberangkatkan</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Preview foto/video hasil jadi sebelum pelunasan &amp; pengiriman</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Bantuan hitung estimasi ongkir &amp; durasi tiba ke alamatmu</span>
                    </li>
                </ul>

                <div class="shipping-panel-footer">
                    <a href="https://wa.me/6285272212488?text={{ urlencode('Halo Comos Project, saya berdomisili di luar kota dan ingin tanya estimasi ongkir serta pemesanan.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-shipping-wa">
                        <i class="fab fa-whatsapp"></i>
                        <span>Tanya Ongkir &amp; Konsultasi</span>
                    </a>
                </div>
            </div>

            <!-- Kanan: 4 Kartu Keunggulan Pemesanan Jarak Jauh (Grid 2x2) -->
            <div class="shipping-benefits-grid">
                <!-- Kartu 1 -->
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h4>Jangkauan Seluruh Indonesia</h4>
                    <p>Berpengalaman menangani pengiriman seragam komunitas, kampus, hingga instansi ke berbagai provinsi di luar Riau.</p>
                </div>

                <!-- Kartu 2 -->
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h4>Cek Detail Bahan Sebelum Produksi</h4>
                    <p>Tim kami mengirimkan foto maupun video tekstur serat kain dan contoh jahitan agar kamu yakin sebelum produksi dimulai.</p>
                </div>

                <!-- Kartu 3 -->
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-camera-retro"></i>
                    </div>
                    <h4>Laporan Progres Berkala</h4>
                    <p>Pantau perkembangan potong kain, bordir/sablon, hingga jahit akhir melalui dokumentasi rutin dan tautan tracking pribadi.</p>
                </div>

                <!-- Kartu 4 -->
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4>Konsultasi 100% Online</h4>
                    <p>Diskusi desain, revisi mockup, dan panduan ukuran dapat diselesaikan via WhatsApp tanpa perlu datang langsung ke workshop.</p>
                </div>
            </div>
        </div>

        <!-- Strip Ringkasan 4 Tahap Pemesanan Jarak Jauh -->
        <div class="remote-summary-strip">
            <div class="remote-step-item">
                <span class="remote-step-tag">TAHAP 01</span>
                <strong>Konsultasi Online</strong>
                <p>Diskusikan model, bahan, jumlah, dan alamat tujuan pengiriman bersama admin.</p>
            </div>

            <div class="remote-step-item">
                <span class="remote-step-tag">TAHAP 02</span>
                <strong>Approve Desain &amp; Ukuran</strong>
                <p>Konfirmasi preview mockup digital dan rekap size chart sebelum produksi berjalan.</p>
            </div>

            <div class="remote-step-item">
                <span class="remote-step-tag">TAHAP 03</span>
                <strong>DP &amp; Pantau Produksi</strong>
                <p>Bayar DP untuk kunci jadwal, lalu terima update foto/video progres secara berkala.</p>
            </div>

            <div class="remote-step-item">
                <span class="remote-step-tag">TAHAP 04</span>
                <strong>Pelunasan &amp; Kirim Resi</strong>
                <p>Setelah quality control selesai, paket dikirim dan nomor resi langsung dibagikan.</p>
            </div>
        </div>
    </div>
</section>


@endsection
