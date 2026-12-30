@extends('layouts.app')

@section('title', 'Buat Permintaan Pesanan · Comos Project')

@section('content')
    <main class="order-section order-page" id="form-pemesanan">
        <div class="order-container">
            <div class="order-header">
                <span class="order-eyebrow">FORMULIR PERMINTAAN CUSTOM</span>
                <h1 class="order-title">Kirim Detail <span>Permintaan Seragam Custom</span></h1>
                <p class="order-subtitle">
                    Isi spesifikasi untuk ditinjau tim kami. Setelah permintaan dikirim, tim akan menghubungi nomor WhatsApp
                    yang Anda cantumkan untuk membahas penawaran. Permintaan ini belum menjadi order.
                </p>
            </div>

            <div class="order-form-card">
                @if (session('order_submitted'))
                    <div id="konfirmasi-permintaan" class="order-feedback order-feedback-success order-confirmation" role="status">
                        <h2>Permintaan diterima, belum menjadi order</h2>
                        @if (session('order_reference'))
                            <p>Referensi permintaan: <strong>{{ session('order_reference') }}</strong></p>
                            <p>Simpan referensi ini dan sebutkan saat menghubungi tim kami. Tim akan meninjau detail permintaan dan menghubungi nomor WhatsApp yang Anda cantumkan.</p>
                            @if ($orderWhatsappUrl)
                                <a href="{{ $orderWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="order-confirmation-link">Tanyakan permintaan ini via WhatsApp <span aria-hidden="true">↗</span></a>
                                <p>Pesan hanya disiapkan; Anda tetap perlu mengirimnya di WhatsApp.</p>
                            @endif
                        @endif
                    </div>
                    <a href="{{ route('order-requests.create') }}" class="order-again-link">Buat permintaan lain</a>
                @else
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
                            <h2 class="form-block-title">
                                <span class="step-number">01</span> Informasi Pemesan
                            </h2>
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
                            <h2 class="form-block-title">
                                <span class="step-number">02</span> Detail Spesifikasi Baju
                            </h2>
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
                                            <option value="{{ $bahan->bahan_id }}" @selected(old('bahan_id', $selectedBahanId) == $bahan->bahan_id)>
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
                                <label for="deskripsi_kebutuhan">Deskripsi Kebutuhan &amp; Detail Bordir/Sablon <span class="opt">(Opsional)</span></label>
                                <textarea id="deskripsi_kebutuhan" name="deskripsi_kebutuhan" rows="4"
                                    placeholder="Jelaskan warna kain, posisi bordir/sablon (dada kiri, punggung, lengan), variasi list, kancing, atau catatan khusus lainnya...">{{ old('deskripsi_kebutuhan') }}</textarea>
                            </div>
                            <div class="form-field">
                                <label for="file_desain">File Desain / Referensi Gambar <span class="opt">(Opsional)</span></label>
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
                                <span>Kirim Permintaan Pesanan</span>
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </main>
@endsection
