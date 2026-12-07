
<header class="navbar">
        <div class="navbar-container">

            <a href="#" class="navbar-logo">
                <img src="" alt="">
                <div class="logo-text">
                    <span class="brand-name">Comos Project</span>
                    <span class="brand-tagline">Konveksi Baju dan Seragam</span>
                </div>
            </a>

            <nav class="navbar-menu">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="{{ url('/home') }}" class="nav-link {{ request()->is('home') || request()->is('/') ? 'active' : '' }}">HOME</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="{{ url('/home#katalog')}}" class="nav-link">
                            PRODUK
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">JENIS BAHAN</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/portofolio') }}" class="nav-link {{ request()->is('portofolio*') ? 'active' : '' }}">PORTOFOLIO</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('home') }}#lacak-pesanan" class="nav-link {{ request()->is('lacak-pesanan*') ? 'active' : '' }}">LACAK PESANAN</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link">
                            INFO
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="navbar-action">
                <a href="#" class="btn-join">
                    <span>Join With Us</span>
                </a>
            </div>
        </div>
    </header>
