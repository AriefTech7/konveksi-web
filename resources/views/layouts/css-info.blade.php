<style>
    /* How-To Order Hero Section Start */
    .howto-hero-section {
        background-color: var(--dark-footer);
        background-image:
            radial-gradient(circle at 85% 18%, rgba(255, 102, 0, 0.18) 0%, transparent 45%),
            radial-gradient(circle at 10% 88%, rgba(135, 54, 0, 0.28) 0%, transparent 50%);
        padding: 72px 24px 80px;
        border-bottom: 4px solid var(--primary-orange);
        position: relative;
        overflow: hidden;
    }

    .howto-hero-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .howto-hero-grid {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        gap: 48px;
        align-items: center;
    }

    .howto-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--accent-yellow);
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .howto-hero-title {
        font-size: 38px;
        font-weight: 800;
        line-height: 1.2;
        color: #ffffff;
        margin: 0 0 16px 0;
        letter-spacing: -0.5px;
    }

    .howto-hero-title span {
        color: var(--primary-orange);
    }

    .howto-hero-subtitle {
        font-size: 14.5px;
        line-height: 1.65;
        color: #D6CFC7;
        margin: 0 0 30px 0;
        max-width: 540px;
    }

    .howto-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    .btn-howto-primary {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background-color: var(--accent-yellow);
        color: var(--text-main);
        font-size: 14px;
        font-weight: 700;
        padding: 14px 24px;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(255, 206, 68, 0.25);
        transition: all 0.2s ease;
    }

    .btn-howto-primary:hover {
        background-color: var(--primary-orange);
        color: #ffffff;
        transform: translateY(-2px);
    }

    .btn-howto-outline {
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

    .btn-howto-outline:hover {
        border-color: var(--accent-yellow);
        color: var(--accent-yellow);
        background-color: rgba(255, 206, 68, 0.08);
    }

    /* Sisi Kanan: 3 Kartu Proses Online */
    .howto-process-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .howto-step-card {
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

    .howto-step-card:hover {
        background-color: rgba(255, 255, 255, 0.08);
        border-color: var(--accent-yellow);
        transform: translateX(4px);
    }

    .howto-step-badge {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background-color: rgba(255, 102, 0, 0.2);
        border: 1px solid rgba(255, 102, 0, 0.45);
        color: var(--accent-yellow);
        font-size: 13px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .howto-step-info h3 {
        font-size: 15px;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 5px 0;
    }

    .howto-step-info p {
        font-size: 13px;
        color: #BDB5AD;
        margin: 0;
        line-height: 1.5;
    }

    @media (max-width: 960px) {
        .howto-hero-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }
        .howto-hero-title {
            font-size: 30px;
        }
    }

    @media (max-width: 540px) {
        .btn-howto-primary,
        .btn-howto-outline {
            width: 100%;
            justify-content: center;
        }
    }
    /* How-To Order Hero Section End */

    /* Flow Steps Section Start */
    .flow-steps-section {
        background-color: var(--bg-body);
        padding: 76px 24px 88px;
        border-bottom: 1px solid #EAE6DF;
    }

    .flow-steps-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .flow-steps-header {
        max-width: 720px;
        margin-bottom: 44px;
    }

    .flow-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .flow-title {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 12px 0;
        line-height: 1.22;
        letter-spacing: -0.4px;
    }

    .flow-title span {
        color: var(--primary-orange);
    }

    .flow-subtitle {
        font-size: 14.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.65;
    }

    /* Grid 3 Kolom x 2 Baris */
    .flow-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .flow-step-card {
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        padding: 28px 26px 30px;
        display: flex;
        flex-direction: column;
        transition: all 0.22s ease;
    }

    .flow-step-card:hover {
        border-color: var(--accent-yellow);
        box-shadow: 0 14px 30px rgba(255, 102, 0, 0.08);
        transform: translateY(-4px);
    }

    .flow-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .flow-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background-color: #FFF2E6;
        color: var(--primary-orange);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: all 0.22s ease;
    }

    .flow-step-card:hover .flow-icon-box {
        background-color: var(--primary-orange);
        color: #ffffff;
    }

    .flow-step-num {
        font-size: 28px;
        font-weight: 800;
        line-height: 1;
        color: #EAE4DC;
        letter-spacing: -0.5px;
        transition: color 0.22s ease;
    }

    .flow-step-card:hover .flow-step-num {
        color: var(--accent-yellow);
    }

    .flow-card-title {
        font-size: 17px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 10px 0;
        line-height: 1.35;
    }

    .flow-card-desc {
        font-size: 13.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.6;
    }

    /* Responsif Tablet & Mobile */
    @media (max-width: 980px) {
        .flow-cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 620px) {
        .flow-cards-grid {
            grid-template-columns: 1fr;
        }
        .flow-title {
            font-size: 26px;
        }
    }
    /* Flow Steps Section End */

    /* Shipping & Out-of-Town Section Start */
    .shipping-section {
        background-color: #ffffff;
        padding: 76px 24px 88px;
        border-bottom: 1px solid #EAE6DF;
        scroll-margin-top: 80px;
    }

    .shipping-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .shipping-header {
        max-width: 720px;
        margin-bottom: 42px;
    }

    .shipping-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .shipping-title {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 12px 0;
        line-height: 1.22;
        letter-spacing: -0.4px;
    }

    .shipping-title span {
        color: var(--primary-orange);
    }

    .shipping-subtitle {
        font-size: 14.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.65;
    }

    /* Grid Utama: Panel Gelap di Kiri + Grid 2x2 di Kanan */
    .shipping-main-grid {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 24px;
        align-items: stretch;
        margin-bottom: 24px;
    }

    .shipping-dark-panel {
        background-color: var(--dark-footer);
        background-image: radial-gradient(circle at 90% 10%, rgba(255, 102, 0, 0.2) 0%, transparent 50%);
        color: #ffffff;
        border-radius: 14px;
        padding: 34px 30px;
        border-top: 5px solid var(--primary-orange);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .panel-eyebrow {
        display: block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: var(--accent-yellow);
        margin-bottom: 8px;
    }

    .shipping-panel-top h3 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 12px 0;
        line-height: 1.3;
    }

    .shipping-panel-top p {
        font-size: 13.5px;
        color: #CFC8C0;
        margin: 0 0 24px 0;
        line-height: 1.6;
    }

    .shipping-checklist {
        list-style: none;
        padding: 0;
        margin: 0 0 28px 0;
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .shipping-checklist li {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        font-size: 13.5px;
        color: #F5F2EE;
        line-height: 1.45;
    }

    .shipping-checklist li i {
        color: var(--accent-yellow);
        font-size: 15px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .btn-shipping-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        box-sizing: border-box;
        background-color: var(--primary-orange);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        padding: 14px 22px;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 6px 18px rgba(255, 102, 0, 0.28);
        transition: all 0.2s ease;
    }

    .btn-shipping-wa:hover {
        background-color: var(--accent-yellow);
        color: var(--text-main);
        transform: translateY(-2px);
    }

    /* Kanan: Grid 2x2 Kartu Keunggulan */
    .shipping-benefits-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .benefit-card {
        background-color: var(--bg-body);
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        padding: 24px 22px;
        display: flex;
        flex-direction: column;
        transition: all 0.22s ease;
    }

    .benefit-card:hover {
        background-color: #ffffff;
        border-color: var(--accent-yellow);
        box-shadow: 0 12px 26px rgba(24, 21, 18, 0.06);
        transform: translateY(-3px);
    }

    .benefit-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        background-color: #FFF2E6;
        color: var(--primary-orange);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 16px;
    }

    .benefit-card h4 {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 8px 0;
        line-height: 1.35;
    }

    .benefit-card p {
        font-size: 13px;
        color: #6B625B;
        margin: 0;
        line-height: 1.55;
    }

    /* Strip 4 Tahap Ringkas di Bawah */
    .remote-summary-strip {
        background-color: var(--bg-body);
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        padding: 24px 28px;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 24px;
    }

    .remote-step-item {
        position: relative;
        padding-right: 12px;
        border-right: 1px solid #E5DFD6;
    }

    .remote-step-item:last-child {
        border-right: none;
        padding-right: 0;
    }

    .remote-step-tag {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 1px;
        color: var(--primary-orange);
        margin-bottom: 6px;
    }

    .remote-step-item strong {
        display: block;
        font-size: 14.5px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 5px;
    }

    .remote-step-item p {
        font-size: 12.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.5;
    }

    /* Responsif Tablet & Mobile */
    @media (max-width: 1024px) {
        .shipping-main-grid {
            grid-template-columns: 1fr;
        }
        .remote-summary-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .remote-step-item:nth-child(2) {
            border-right: none;
        }
    }

    @media (max-width: 640px) {
        .shipping-benefits-grid,
        .remote-summary-strip {
            grid-template-columns: 1fr;
        }
        .remote-step-item {
            border-right: none;
            border-bottom: 1px solid #E5DFD6;
            padding-right: 0;
            padding-bottom: 16px;
        }
        .remote-step-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .shipping-title {
            font-size: 26px;
        }
    }
    /* Shipping & Out-of-Town Section End */
</style>
