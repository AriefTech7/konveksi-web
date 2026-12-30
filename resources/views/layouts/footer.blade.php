<footer class="footer-omsaebu">
    <div class="footer-container">
        <div class="footer-col brand-col">
            <div class="footer-logo">
                <h2>Comos Project</h2>
                <span>Konveksi Baju dan Seragam</span>
            </div>

            <ul class="contact-list">
                @if ($whatsappPhoneNumber)
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:+{{ $whatsappPhoneNumber }}">+{{ $whatsappPhoneNumber }}</a>
                    </li>
                @endif
                <li>
                    <i class="fas fa-envelope"></i>
                    <span>cosmosproject@gmail.com</span>
                </li>
                <li>
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Jl. Meranti Pandak, Rumbai, Kota Pekanbaru, Riau</span>
                </li>
            </ul>

            <div class="social-links">
                <a href="https://instagram.com/comosproject" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>TENTANG KAMI</h3>
            <ul>
                <li><a href="{{ route('info') }}">Cara Pemesanan</a></li>
                <li><a href="{{ route('portofolio') }}">Portofolio</a></li>
                <li><a href="{{ route('home') }}">Beranda</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>PRODUK</h3>
            <ul>
                <li><a href="{{ route('home') }}#katalog">Kemeja</a></li>
                <li><a href="{{ route('home') }}#katalog">Kaos</a></li>
                <li><a href="{{ route('home') }}#katalog">Polo Shirt</a></li>
                <li><a href="{{ route('home') }}#katalog">Jaket</a></li>
                <li><a href="{{ route('home') }}#katalog">Jas / Almamater</a></li>
                <li><a href="{{ route('home') }}#katalog">Rompi / Vest</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>INFO PENTING</h3>
            <ul>
                <li><a href="{{ route('home') }}#lacak-pesanan">Lacak Pesanan</a></li>
                <li><a href="{{ route('bahan') }}">Lihat Jenis Bahan</a></li>
                <li><a href="{{ route('order-requests.create') }}">Buat Permintaan</a></li>
            </ul>
        </div>

        <div class="footer-col map-col">
            <div class="map-wrapper">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3755.869537457791!2d101.44742637467368!3d0.5457141636333966!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ac6433ddbd57%3A0xcac4d448d10936a9!2sComos%20Project%20Screen%20Printing!5e1!3m2!1sid!2sid!4v1795521022799!5m2!1sid!2sid" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>
    </div>
</footer>
