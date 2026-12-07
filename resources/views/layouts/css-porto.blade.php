<style>
    /* Portfolio Page Header Start */
    .portfolio-page-header {
        background-color: var(--dark-footer);
        background-image:
            radial-gradient(circle at 82% 20%, rgba(255, 102, 0, 0.18) 0%, transparent 45%),
            radial-gradient(circle at 12% 85%, rgba(135, 54, 0, 0.28) 0%, transparent 50%);
        padding: 56px 24px 80px;
        border-bottom: 4px solid var(--primary-orange);
        position: relative;
        overflow: hidden;
    }

    .portfolio-page-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .portfolio-header-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 40px;
        align-items: flex-end;
    }

    .portfolio-page-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--accent-yellow);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .portfolio-page-title {
        font-size: 38px;
        font-weight: 800;
        line-height: 1.2;
        color: var(--bg-body);
        margin: 0 0 14px 0;
        letter-spacing: -0.5px;
    }

    .portfolio-page-title span {
        color: var(--primary-orange);
    }

    .portfolio-page-subtitle {
        font-size: 14.5px;
        line-height: 1.65;
        color: var(--bg-body);
        margin: 0;
        max-width: 580px;
    }

    /* Kotak Pencarian */
    .portfolio-search-box {
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 8px 24px rgba(24, 21, 18, 0.04);
    }

    .portfolio-search-form {
        display: flex;
        align-items: center;
        background-color: var(--bg-body);
        border: 1.5px solid #E5E0D8;
        border-radius: 10px;
        padding: 5px 6px 5px 14px;
        transition: border-color 0.2s ease;
    }

    .portfolio-search-form:focus-within {
        border-color: var(--primary-orange);
        background-color: #ffffff;
    }

    .search-icon {
        color: #8C827A;
        font-size: 14px;
        margin-right: 10px;
    }

    .portfolio-search-input {
        flex: 1;
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 13.5px;
        color: var(--text-main);
        outline: none;
        padding: 8px 0;
    }

    .portfolio-search-input::placeholder {
        color: #9C9289;
    }

    .btn-search-portfolio {
        background-color: var(--primary-orange);
        color: #ffffff;
        border: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .btn-search-portfolio:hover {
        background-color: var(--brand-brown);
    }

    @media (max-width: 960px) {
        .portfolio-header-grid {
            grid-template-columns: 1fr;
            gap: 24px;
        }
        .portfolio-page-title {
            font-size: 28px;
        }
    }
    /* Portfolio Page Header End */

    /* Portfolio Gallery Section Start */
    .gallery-section {
        background-color: #ffffff;
        padding: 64px 24px 88px;
    }

    .gallery-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .gallery-header {
        margin-bottom: 32px;
    }

    .gallery-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .gallery-title {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 10px 0;
        letter-spacing: -0.4px;
    }

    .gallery-subtitle {
        font-size: 14.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.6;
        max-width: 600px;
    }

    /* Bar Filter Horizontal */
    .gallery-filter-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding-bottom: 24px;
        margin-bottom: 32px;
        border-bottom: 1px solid #EFECE6;
    }

    .filter-tabs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .filter-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: var(--bg-body);
        color: var(--text-main);
        border: 1.5px solid #EAE6DF;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        padding: 9px 16px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .filter-tab:hover {
        border-color: var(--primary-orange);
        color: var(--primary-orange);
    }

    .filter-tab.active {
        background-color: var(--primary-orange);
        border-color: var(--primary-orange);
        color: #ffffff;
    }

    .tab-count {
        font-size: 11px;
        font-weight: 700;
        background-color: rgba(0, 0, 0, 0.08);
        padding: 2px 7px;
        border-radius: 6px;
    }

    .filter-tab.active .tab-count {
        background-color: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    .filter-tier-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .tier-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #78716C;
        margin-right: 4px;
    }

    .tier-btn {
        background-color: #ffffff;
        color: #57534E;
        border: 1.5px solid #EAE6DF;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .tier-btn:hover {
        border-color: var(--accent-yellow);
        color: var(--text-main);
    }

    .tier-btn.active {
        background-color: var(--accent-yellow);
        border-color: var(--accent-yellow);
        color: var(--text-main);
        font-weight: 700;
    }

    /* Grid Galeri 4 Kolom */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .gallery-card {
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .gallery-card:hover {
        border-color: var(--accent-yellow);
        box-shadow: 0 12px 28px rgba(255, 102, 0, 0.10);
    }

    .gallery-img-wrapper {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        background-color: #F4F1EC;
        overflow: hidden;
    }

    .gallery-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .gallery-card:hover .gallery-hover-overlay {
        opacity: 1;
    }

    .gallery-card-body {
        padding: 18px 18px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .gallery-card-eyebrow {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 1.2px;
        color: var(--brand-brown);
        margin-bottom: 6px;
    }

    .gallery-card-title {
        font-size: 15.5px;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 6px 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .gallery-card-desc {
        font-size: 12.5px;
        color: #78716C;
        margin: 0;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .gallery-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 56px 20px;
        background-color: var(--bg-body);
        border: 1.5px dashed #D6D3D1;
        border-radius: 14px;
        color: #78716C;
    }

    .gallery-empty i {
        font-size: 32px;
        color: var(--primary-orange);
        margin-bottom: 10px;
    }

    /* Banner CTA Bawah Galeri */
    .gallery-bottom-cta {
        margin-top: 56px;
        background-color: var(--dark-footer);
        border-radius: 16px;
        padding: 36px 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        border-left: 5px solid var(--primary-orange);
    }

    .bottom-cta-eyebrow {
        display: block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: var(--accent-yellow);
        margin-bottom: 8px;
    }

    .bottom-cta-text h3 {
        font-size: 22px;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 6px 0;
    }

    .bottom-cta-text p {
        font-size: 13.5px;
        color: var(--text-muted);
        margin: 0;
        max-width: 580px;
    }

    .btn-bottom-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--primary-orange);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        padding: 14px 24px;
        border-radius: 10px;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .btn-bottom-cta:hover {
        background-color: var(--accent-yellow);
        color: var(--text-main);
        transform: translateY(-2px);
    }

    /* Sembunyikan radio button asli */
    .porto-radio {
        display: none;
    }

    /* State Active tab "Semua Produk" & batasi maksimal 2 baris (8 item) */
    #porto-cat-all:checked ~ .gallery-filter-bar .filter-tab[for="porto-cat-all"] {
        background-color: var(--primary-orange);
        border-color: var(--primary-orange);
        color: #ffffff;
    }

    #porto-cat-all:checked ~ .gallery-filter-bar .filter-tab[for="porto-cat-all"] .tab-count {
        background-color: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    #porto-cat-all:checked ~ .gallery-grid .gallery-card:nth-child(n + 9) {
        display: none;
    }

    /* Aturan otomatis untuk setiap kategori_id dari database */
    @foreach (\App\Models\kategori_produk::all() as $kat)
        /* Nyalakan tombol tab kategori saat diklik */
        #porto-cat-{{ $kat->kategori_id }}:checked ~ .gallery-filter-bar .filter-tab[for="porto-cat-{{ $kat->kategori_id }}"] {
            background-color: var(--primary-orange);
            border-color: var(--primary-orange);
            color: #ffffff;
        }

        /* Sembunyikan semua kartu dahulu */
        #porto-cat-{{ $kat->kategori_id }}:checked ~ .gallery-grid .gallery-card {
            display: none;
        }

        /* Tampilkan hanya kartu sesuai kategori_id terpilih */
        #porto-cat-{{ $kat->kategori_id }}:checked ~ .gallery-grid .gallery-card[data-kat="{{ $kat->kategori_id }}"] {
            display: flex;
        }

        /* Batasi maksimal 8 kartu (2 baris) pada kategori tersebut */
        #porto-cat-{{ $kat->kategori_id }}:checked ~ .gallery-grid .gallery-card[data-kat="{{ $kat->kategori_id }}"]:nth-of-type(n + 9) {
            display: none;
        }
    @endforeach

    /* Responsif Tablet & Mobile */
    @media (max-width: 1100px) {
        .gallery-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 780px) {
        .gallery-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .gallery-bottom-cta {
            padding: 28px 24px;
        }
    }

    @media (max-width: 500px) {
        .gallery-grid {
            grid-template-columns: 1fr;
        }
    }
    /* Portfolio Gallery Section End */
    /* Tombol Reset Filter */
    .btn-clear-filter {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--brand-brown);
        background-color: #FFF2E6;
        border: 1px solid #FDBA74;
        padding: 8px 14px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-clear-filter:hover {
        background-color: var(--primary-orange);
        border-color: var(--primary-orange);
        color: #ffffff;
    }

    /* Custom Pagination Styling */
    .gallery-pagination-wrapper {
        margin-top: 36px;
        padding-top: 24px;
        border-top: 1px solid #EFECE6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .pagination-info {
        font-size: 13px;
        color: #6B625B;
    }

    .pagination-info strong {
        color: var(--text-main);
    }

    .custom-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .page-btn {
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 9px;
        border: 1.5px solid #EAE6DF;
        background-color: #ffffff;
        color: var(--text-main);
        font-size: 13.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    a.page-btn:hover {
        border-color: var(--primary-orange);
        color: var(--primary-orange);
    }

    .page-btn.active {
        background-color: var(--primary-orange);
        border-color: var(--primary-orange);
        color: #ffffff;
    }

    .page-btn.disabled {
        background-color: var(--bg-body);
        color: #B8B0A8;
        cursor: not-allowed;
    }

    @media (max-width: 640px) {
        .gallery-pagination-wrapper {
            justify-content: center;
            text-align: center;
        }
    }
</style>
