
<header class="navbar">
        <div class="navbar-container">

            <a href="{{ url('/home') }}" class="navbar-logo">
                <img class="logo-icon" src="{{ asset('images/favicon-v5.svg') }}" alt="" aria-hidden="true">
                <div class="logo-text">
                    <span class="brand-name">Comos Project</span>
                    <span class="brand-tagline">Konveksi Baju dan Seragam</span>
                </div>
            </a>

            <nav class="navbar-menu" id="public-navigation" aria-label="Navigasi utama">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="{{ url('/home') }}" class="nav-link {{ request()->is('home') || request()->is('/') ? 'active' : '' }}">HOME</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="{{ url('/home#katalog')}}" class="nav-link {{ request()->is('home#katalog') ? 'active' : '' }}">
                            PRODUK
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/bahan') }}" class="nav-link {{ request()->is('bahan*') ? 'active' : '' }}">JENIS BAHAN</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/portofolio') }}" class="nav-link {{ request()->is('portofolio*') ? 'active' : '' }}">PORTOFOLIO</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="{{ url('/info') }}" class="nav-link {{ request()->is('info*') ? 'active' : '' }}">
                            INFO
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('home') }}#lacak-pesanan" class="nav-link {{ request()->is('lacak-pesanan*') ? 'active' : '' }}">LACAK PESANAN</a>
                    </li>
                    <li class="nav-item nav-request-mobile">
                        <a href="{{ route('order-requests.create') }}" class="nav-link {{ request()->routeIs('order-requests.create') ? 'active' : '' }}"
                           @if (request()->routeIs('order-requests.create')) aria-current="page" @endif>BUAT PERMINTAAN</a>
                    </li>
                </ul>
            </nav>
            <div class="navbar-action">
                <a href="{{ route('order-requests.create') }}" class="btn-request"
                   @if (request()->routeIs('order-requests.create')) aria-current="page" @endif>
                    <span>Buat Permintaan</span>
                </a>
            </div>
            <button
                class="navbar-toggle"
                type="button"
                aria-controls="public-navigation"
                aria-expanded="false"
                aria-label="Buka menu navigasi"
            >
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </header>
