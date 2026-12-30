<style>
    /* Fabric Hero Section Start (Dark Brand Background) */
    .fabric-hero-section {
        background-color: var(--dark-footer);
        background-image:
            radial-gradient(circle at 82% 20%, rgba(255, 102, 0, 0.18) 0%, transparent 45%),
            radial-gradient(circle at 12% 85%, rgba(135, 54, 0, 0.28) 0%, transparent 50%);
        padding: 72px 24px 80px;
        border-bottom: 4px solid var(--primary-orange);
        position: relative;
        overflow: hidden;
    }

    .fabric-hero-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .fabric-hero-grid {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        gap: 48px;
        align-items: center;
    }

    .fabric-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--accent-yellow);
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .fabric-hero-title {
        font-size: 38px;
        font-weight: 800;
        line-height: 1.2;
        color: #ffffff;
        margin: 0 0 16px 0;
        letter-spacing: -0.5px;
    }

    .fabric-hero-title span {
        color: var(--primary-orange);
    }

    .fabric-hero-subtitle {
        font-size: 14.5px;
        line-height: 1.65;
        color: #D6CFC7;
        margin: 0 0 30px 0;
        max-width: 540px;
    }

    .fabric-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    .btn-fabric-primary {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background-color: var(--primary-orange);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        padding: 14px 24px;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(255, 102, 0, 0.32);
        transition: all 0.2s ease;
    }

    .btn-fabric-primary:hover {
        background-color: var(--accent-yellow);
        color: var(--text-main);
        transform: translateY(-2px);
    }

    .btn-fabric-outline {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background-color: rgba(255, 255, 255, 0.05);
        color: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.22);
        font-size: 14px;
        font-weight: 700;
        padding: 13px 22px;
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-fabric-outline:hover {
        border-color: var(--accent-yellow);
        color: var(--accent-yellow);
        background-color: rgba(255, 206, 68, 0.08);
    }

    /* Sisi Kanan: 3 Kartu Sorotan Kain pada Latar Gelap */
    .fabric-showcase-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .fabric-highlight-card {
        background-color: rgba(255, 255, 255, 0.05);
        border: 1.5px solid rgba(255, 255, 255, 0.10);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        backdrop-filter: blur(6px);
        transition: all 0.22s ease;
    }

    .fabric-highlight-card:hover {
        background-color: rgba(255, 255, 255, 0.08);
        border-color: var(--accent-yellow);
        transform: translateX(4px);
    }

    .fabric-card-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .fabric-highlight-card.accent-orange .fabric-card-icon {
        background-color: rgba(255, 102, 0, 0.2);
        color: var(--primary-orange);
    }

    .fabric-highlight-card.accent-yellow .fabric-card-icon {
        background-color: rgba(255, 206, 68, 0.18);
        color: var(--accent-yellow);
    }

    .fabric-highlight-card.accent-brown .fabric-card-icon {
        background-color: rgba(255, 160, 100, 0.16);
        color: #FDBA74;
    }

    .fabric-card-detail {
        flex: 1;
    }

    .fabric-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 5px;
    }

    .fabric-card-top h3 {
        font-size: 15px;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
    }

    .fabric-card-detail p {
        font-size: 13px;
        color: #BDB5AD;
        margin: 0;
        line-height: 1.5;
    }

    @media (max-width: 960px) {
        .fabric-hero-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }
        .fabric-hero-title {
            font-size: 30px;
        }
    }

    @media (max-width: 540px) {
        .btn-fabric-primary,
        .btn-fabric-outline {
            width: 100%;
            justify-content: center;
        }
    }
    /* Fabric Hero Section End */

    /* Fabric Catalog Grid Section Start */
    .fabric-catalog-section {
        background-color: #ffffff;
        padding: 72px 24px 88px;
        scroll-margin-top: 80px;
    }

    .fabric-catalog-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .fabric-catalog-header {
        max-width: 680px;
        margin-bottom: 40px;
    }

    .fabric-catalog-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .fabric-catalog-title {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 10px 0;
        letter-spacing: -0.4px;
    }

    .fabric-catalog-subtitle {
        font-size: 14.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.6;
    }

    /* Grid Maksimal 3 Kolom */
    .fabric-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 26px;
    }

    .fabric-card {
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .fabric-card:hover {
        border-color: var(--accent-yellow);
        box-shadow: 0 14px 30px rgba(255, 102, 0, 0.09);
    }

    .fabric-img-wrapper {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        background-color: #F4F1EC;
        overflow: hidden;
    }

    .fabric-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fabric-card:hover .fabric-img-wrapper img {
    }

    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 6px;
    }

    .stock-badge.available {
        background-color: #ECFDF5;
        color: #065F46;
    }

    .stock-badge.available .stock-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #10B981;
    }

    .stock-badge.unavailable {
        background-color: #FEF2F2;
        color: #991B1B;
    }

    .stock-badge.unavailable .stock-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #EF4444;
    }

    .stock-badge.confirmation {
        background-color: #FFFBEB;
        color: #92400E;
    }

    .stock-badge.confirmation .stock-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #F59E0B;
    }

    .fabric-tier-tag {
        position: absolute;
        bottom: 14px;
        left: 16px;
        background-color: rgba(24, 21, 18, 0.78);
        border: 1px solid var(--accent-yellow);
        color: var(--accent-yellow);
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 14px;
        border-radius: 8px;
        backdrop-filter: blur(4px);
    }

    .fabric-card-body {
        padding: 22px 24px 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .fabric-card-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 8px 0;
        line-height: 1.3;
    }

    .fabric-card-desc {
        font-size: 13px;
        color: #6B625B;
        line-height: 1.55;
        margin: 0 0 18px 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Spesifikasi 3 Baris */
    .fabric-specs-list {
        border-top: 1px solid #EFECE6;
        margin-bottom: 20px;
        margin-top: auto;
    }

    .spec-row {
        display: grid;
        grid-template-columns: 96px 12px 1fr;
        align-items: baseline;
        padding: 9px 0;
        border-bottom: 1px solid #F3F0EA;
        font-size: 13px;
        line-height: 1.45;
    }

    .spec-label {
        font-weight: 700;
        color: var(--text-main);
    }

    .spec-colon {
        color: #78716C;
        font-weight: 600;
    }

    .spec-value {
        color: #57534E;
    }

    /* Tombol Aksi Bawah Kartu */
    .fabric-card-actions {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .btn-fabric-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background-color: var(--bg-body);
        border: 1.5px solid #E5E0D8;
        color: var(--text-main);
        font-size: 13px;
        font-weight: 700;
        padding: 10px 14px;
        border-radius: 9px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-fabric-detail:hover {
        border-color: var(--primary-orange);
        color: var(--primary-orange);
    }

    .btn-fabric-pdf {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background-color: var(--accent-yellow);
        border: 1.5px solid var(--accent-yellow);
        color: var(--text-main);
        font-size: 13px;
        font-weight: 700;
        padding: 10px 14px;
        border-radius: 9px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-fabric-pdf:hover {
        background-color: var(--primary-orange);
        border-color: var(--primary-orange);
        color: #ffffff;
    }

    .fabric-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 56px 20px;
        background-color: var(--bg-body);
        border: 1.5px dashed #D6CFC5;
        border-radius: 14px;
        color: #78716C;
    }

    .fabric-empty i {
        font-size: 32px;
        color: var(--primary-orange);
        margin-bottom: 10px;
    }

    /* Tombol Load More */
    .fabric-load-more-wrapper {
        margin-top: 42px;
        display: flex;
        justify-content: center;
        scroll-margin-top: 140px;
    }

    .btn-load-more {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--primary-orange);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        padding: 14px 28px;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(255, 102, 0, 0.22);
        transition: all 0.2s ease;
    }

    .btn-load-more:hover {
        background-color: var(--brand-brown);
        transform: translateY(-2px);
    }

    .load-more-checkbox {
        display: none;
    }

    .fabric-card.extra-fabric-card {
        display: none;
    }

    #toggle-load-more:checked ~ .fabric-grid .fabric-card.extra-fabric-card {
        display: flex;
    }

    #toggle-load-more:checked ~ .fabric-load-more-wrapper {
        display: none;
    }

    .btn-load-more {
        cursor: pointer;
    }

    /* Responsif Tablet & Mobile */
    @media (max-width: 1024px) {
        .fabric-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .fabric-grid {
            grid-template-columns: 1fr;
        }
        .fabric-card-actions {
            grid-template-columns: 1fr;
        }
    }
    /* Fabric Catalog Grid Section End */

    /* Modal Detail Bahan Start */
    .fabric-modal-toggle {
        display: none;
    }

    .fabric-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.22s ease, visibility 0.22s ease;
    }

    .fabric-modal-toggle:checked + .fabric-modal-overlay {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .fabric-modal-backdrop {
        position: absolute;
        inset: 0;
        background-color: rgba(24, 21, 18, 0.72);
        backdrop-filter: blur(4px);
        cursor: pointer;
    }

    .fabric-modal-box {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 580px;
        max-height: 90vh;
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 24px 54px rgba(24, 21, 18, 0.28);
        transform: translateY(14px) scale(0.98);
        transition: transform 0.22s ease;
    }

    .fabric-modal-toggle:checked + .fabric-modal-overlay .fabric-modal-box {
        transform: translateY(0) scale(1);
    }

    .fabric-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 3;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: rgba(24, 21, 18, 0.78);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .fabric-modal-close:hover {
        background-color: var(--primary-orange);
    }

    .fabric-modal-header {
        position: relative;
        width: 100%;
        height: 220px;
        background-color: #F4F1EC;
        flex-shrink: 0;
    }

    .fabric-modal-header img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fabric-modal-badges {
        position: absolute;
        bottom: 14px;
        left: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .modal-quality-tag {
        background-color: rgba(24, 21, 18, 0.85);
        border: 1px solid var(--accent-yellow);
        color: var(--accent-yellow);
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 6px;
    }

    .fabric-modal-content {
        padding: 24px 28px 26px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .modal-eyebrow {
        display: block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .modal-title {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 14px 0;
        line-height: 1.25;
    }

    .modal-desc-scroll {
        font-size: 14px;
        line-height: 1.7;
        color: #57534E;
        background-color: var(--bg-body);
        border: 1px solid #EFECE6;
        border-radius: 10px;
        padding: 16px 18px;
        max-height: 210px;
        overflow-y: auto;
        margin-bottom: 20px;
    }

    .fabric-modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-modal-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: var(--bg-body);
        border: 1.5px solid #DCD6CC;
        color: var(--text-main);
        font-size: 13.5px;
        font-weight: 700;
        padding: 11px 20px;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-modal-secondary:hover {
        border-color: var(--primary-orange);
        color: var(--primary-orange);
    }

    .btn-modal-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background-color: var(--primary-orange);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        padding: 12px 22px;
        border-radius: 9px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-modal-primary:hover {
        background-color: var(--brand-brown);
    }

    @media (max-width: 540px) {
        .fabric-modal-header {
            height: 170px;
        }
        .fabric-modal-content {
            padding: 20px;
        }
        .fabric-modal-footer {
            flex-direction: column-reverse;
        }
        .btn-modal-secondary,
        .btn-modal-primary {
            width: 100%;
            box-sizing: border-box;
        }
    }
    /* Modal Detail Bahan End */
</style>
