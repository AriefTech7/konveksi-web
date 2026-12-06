<style>
    :root {
        --primary-orange: #FF6600;
        --accent-yellow: #FFCE44;
        --brand-brown: #873600;
        --dark-footer: #181512;
        --bg-body: #FAF8F5;
        --text-main: #1F1B18;
        --text-muted: #A8A29E;
    }
    
    body::-webkit-scrollbar {
        display: none;
    }
    html, body {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--bg-body);
        color: var(--text-main);
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        margin: 0;
    }

    /* Navbar Start */
    .navbar {
        background-color: #ffffff;
        width: 100%;
        border-bottom: 1px solid #EFECE6;
        box-shadow: 0 2px 10px rgba(24, 21, 18, 0.04);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .navbar-container {
        max-width: 1280px;
        height: 84px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .navbar-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: var(--text-main);
    }

    .logo-icon {
        width: 38px;
        height: 28px;
    }

    .logo-text {
        display: flex;
        flex-direction: column;
    }

    .brand-name {
        font-size: 20px;
        font-weight: 700;
        letter-spacing: 0.5px;
        line-height: 1;
        color: var(--brand-brown);
    }

    .brand-tagline {
        font-size: 6.5px;
        font-weight: 600;
        letter-spacing: 0.4px;
        color: #6B625B;
        margin-top: 3px;
    }

    .nav-list {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 28px;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        text-decoration: none;
        color: var(--text-main);
        font-size: 12.5px;
        font-weight: 600;
        letter-spacing: 0.4px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 10px 0;
        position: relative;
        transition: color 0.2s ease;
    }

    .nav-link:hover,
    .nav-link.active {
        color: var(--primary-orange);
    }

    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: var(--primary-orange);
    }

    .chevron-icon {
        transition: transform 0.2s ease;
    }

    .dropdown:hover .chevron-icon {
        transform: rotate(180deg);
    }

    .dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 180px;
        background-color: #ffffff;
        border: 1px solid #EFECE6;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(24, 21, 18, 0.08);
        list-style: none;
        padding: 8px 0;
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: all 0.2s ease;
    }

    .dropdown:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .btn-join {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--primary-orange);
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        padding: 13px 22px;
        border-radius: 6px;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .btn-join:hover {
        background-color: var(--brand-brown);
    }

    @media (max-width: 1024px) {
        .nav-list {
            gap: 16px;
        }

        .nav-link {
            font-size: 11.5px;
        }
    }

    @media (max-width: 860px) {
        .navbar-menu {
            display: none;
        }
    }
    /* Navbar End */

    /* Footer Start */
    main {
        flex: 1;
    }

    .footer-omsaebu {
        background-color: var(--dark-footer);
        color: var(--text-muted);
        padding: 65px 5% 60px;
        margin-top: auto;
        border-top: 4px solid var(--primary-orange);
    }

    .footer-container {
        max-width: 1280px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1fr 1.4fr;
        gap: 32px;
        align-items: start;
    }

    .footer-logo h2 {
        color: var(--accent-yellow);
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 2px 0;
        letter-spacing: 0.3px;
    }

    .footer-logo span {
        display: block;
        color: var(--text-muted);
        font-size: 11px;
        margin-bottom: 24px;
    }

    .contact-list {
        list-style: none;
        padding: 0;
        margin: 0 0 24px 0;
    }

    .contact-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 14px;
        color: var(--text-muted);
    }

    .contact-list li i {
        color: var(--primary-orange);
        font-size: 14px;
        margin-top: 4px;
        width: 16px;
        text-align: center;
    }

    .social-links {
        display: flex;
        gap: 10px;
    }

    .social-links a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        background-color: #2B2622;
        color: #ffffff;
        border-radius: 4px;
        text-decoration: none;
        font-size: 15px;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .social-links a:hover {
        background-color: var(--primary-orange);
        color: #ffffff;
    }

    .footer-col h3 {
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin: 0 0 22px 0;
        text-transform: uppercase;
    }

    .footer-col ul:not(.contact-list) {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-col ul:not(.contact-list) li {
        margin-bottom: 12px;
    }

    .footer-col ul:not(.contact-list) li a {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 13.5px;
        transition: color 0.2s ease;
    }

    .footer-col ul:not(.contact-list) li a:hover {
        color: var(--accent-yellow);
    }

    .map-wrapper {
        border-radius: 10px;
        overflow: hidden;
        background-color: #ffffff;
        border: 2px solid #2B2622;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    .map-wrapper iframe {
        display: block;
    }

    @media (max-width: 1024px) {
        .footer-container {
            grid-template-columns: repeat(2, 1fr);
        }
        .map-col {
            grid-column: span 2;
        }
    }

    @media (max-width: 600px) {
        .footer-container {
            grid-template-columns: 1fr;
        }
        .map-col {
            grid-column: span 1;
        }
    }
    /* Footer End */

    /* Hero Centered Start */
    .hero-centered {
        background-color: var(--bg-body);
        padding: 68px 24px 76px;
        text-align: center;
    }

    .centered-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .centered-tag {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--primary-orange);
        display: block;
        margin-bottom: 14px;
    }

    .centered-title {
        font-size: 48px;
        font-weight: 800;
        color: var(--text-main);
        line-height: 1.15;
        max-width: 760px;
        margin: 0 auto 18px;
    }

    .centered-subtitle {
        font-size: 15.5px;
        color: #57534E;
        line-height: 1.7;
        max-width: 620px;
        margin: 0 auto 32px;
    }

    .centered-cta {
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 52px;
    }

    .centered-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        text-align: left;
    }

    .showcase-box {
        background-color: #ffffff;
        border: 1px solid #EFECE6;
        border-radius: 14px;
        padding: 26px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .showcase-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(24, 21, 18, 0.06);
    }

    .showcase-box.active-box {
        background-color: var(--dark-footer);
        color: #ffffff;
        border-color: var(--dark-footer);
    }

    .showcase-box.active-box p {
        color: var(--text-muted);
    }

    .box-badge {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        padding: 4px;
        border-radius: 6px;
        margin-bottom: 14px;
    }

    .showcase-box h4 {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 8px 0;
    }

    .showcase-box p {
        font-size: 13.5px;
        line-height: 1.6;
        color: #57534E;
        margin: 0;
    }

    .btn-bento-primary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--primary-orange);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        padding: 15px 26px;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(255, 102, 0, 0.25);
        transition: all 0.2s ease;
    }

    .btn-bento-primary:hover {
        background-color: var(--brand-brown);
    }

    .btn-bento-outline {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--primary-orange);
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        padding: 15px 24px;
        border-radius: 10px;
        border: 1.5px solid #E7E5E4;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-bento-outline:hover {
        border-color: var(--brand-brown);
        color: var(--text-muted);
    }

    @media (max-width: 820px) {
        .centered-cards {
            grid-template-columns: 1fr;
        }
        .centered-title {
            font-size: 34px;
        }
    }
    /* Hero Centered End */

    /* Display Produk Start */
    .catalog-section {
        background-color: #ffffff;
        padding: 72px 24px 84px;
        border-top: 1px solid #EFECE6;
    }

    .catalog-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .catalog-header {
        margin-bottom: 36px;
    }

    .catalog-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .catalog-title {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 10px 0;
        letter-spacing: -0.4px;
    }

    .catalog-subtitle {
        font-size: 14.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.6;
    }
    .catalog-info p {
        font-size: 12px;
        color: #78716C;
        margin: 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Grid Utama: Tepat 5 kolom per baris */
    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 20px;
    }

    .catalog-card {
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        padding: 22px 16px 24px;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: all 0.22s ease;
    }

    /* Efek Sorotan Border Kuning/Oranye saat Hover (sesuai referensi) */
    .catalog-card:hover {
        border-color: var(--accent-yellow);
        box-shadow: 0 10px 26px rgba(255, 102, 0, 0.10);
        transform: translateY(-4px);
    }

    .catalog-img-box {
        width: 100%;
        height: 185px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .catalog-img-box img {
        max-width: 90%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.25s ease;
    }

    .catalog-card:hover .catalog-img-box img {
        transform: scale(1.06);
    }

    .catalog-info h3 {
        font-size: 15.5px;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 6px 0;
        transition: color 0.2s ease;
    }

    .catalog-card:hover .catalog-info h3 {
        color: var(--primary-orange);
    }

    .catalog-info p {
        font-size: 12px;
        color: #78716C;
        margin: 0;
        line-height: 1.4;
    }

    .catalog-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 48px 20px;
        background-color: var(--bg-body);
        border: 1px dashed #D6D3D1;
        border-radius: 14px;
        color: #78716C;
    }

    .catalog-empty i {
        font-size: 30px;
        color: var(--primary-orange);
        margin-bottom: 8px;
    }

    /* Responsif untuk Tablet & Mobile */
    @media (max-width: 1100px) {
        .catalog-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .catalog-title {
            font-size: 24px;
        }
        .catalog-img-box {
            height: 145px;
        }
    }
    /* Display Produk End */

    /* FAQ Section Start */
    .faq-section {
        background-color: var(--bg-body);
        padding: 76px 24px 88px;
        border-top: 1px solid #EFECE6;
    }

    .faq-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .faq-header {
        text-align: left;
        max-width: auto;
        margin: 0 auto 36px;
    }

    .faq-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .faq-title {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 10px 0;
        letter-spacing: -0.4px;
    }

    .faq-list {
        max-width: auto;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .faq-item {
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 12px;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .faq-item:hover {
        border-color: #D6CFC5;
    }

    .faq-item[open] {
        border-color: var(--primary-orange);
        box-shadow: 0 8px 24px rgba(255, 102, 0, 0.08);
    }

    .faq-question {
        list-style: none;
        padding: 20px 24px;
        font-size: 15.5px;
        font-weight: 500;
        color: var(--text-main);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        user-select: none;
        transition: color 0.2s ease;
    }

    .faq-question::-webkit-details-marker {
        display: none;
    }

    .faq-question:hover,
    .faq-item[open] .faq-question {
        color: var(--primary-orange);
    }

    .faq-icon {
        font-size: 13px;
        color: var(--brand-brown);
        background-color: #FFF2E6;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.25s ease, background-color 0.2s ease, color 0.2s ease;
    }

    .faq-item[open] .faq-icon {
        transform: rotate(180deg);
        background-color: var(--primary-orange);
        color: #ffffff;
    }

    .faq-answer {
        padding: 0 24px 22px 24px;
        border-top: 1px solid #F3F0EA;
        margin-top: -2px;
        padding-top: 16px;
        animation: faqFadeIn 0.25s ease;
    }

    .faq-answer p {
        margin: 0;
        font-size: 14px;
        line-height: 1.7;
        color: #57534E;
    }

    .faq-answer strong {
        color: var(--text-main);
        font-weight: 700;
    }

    @keyframes faqFadeIn {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .faq-cta-box {
        max-width: 860px;
        margin: 32px auto 0;
        background-color: #ffffff;
        border: 1px solid #EAE6DF;
        border-radius: 12px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .faq-cta-box p {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main);
    }

    .btn-faq-wa {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: var(--primary-orange);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        padding: 11px 20px;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .btn-faq-wa:hover {
        background-color: var(--brand-brown);
    }

    @media (max-width: 640px) {
        .faq-title {
            font-size: 24px;
        }
        .faq-question {
            padding: 16px 18px;
            font-size: 14.5px;
        }
        .faq-answer {
            padding: 14px 18px 18px;
        }
        .faq-cta-box {
            justify-content: center;
            text-align: center;
        }
    }
    /* FAQ Section End */
    /* Portfolio Section (Consistent Style) Start */
    .portfolio-section {
        background-color: var(--bg-body);
        padding: 72px 24px 80px;
        border-top: 1px solid #EFECE6;
    }

    .portfolio-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .portfolio-header {
        background: linear-gradient(135deg, #FFF7ED 0%, #FFEDD5 100%);
        border: 1.5px solid #FED7AA;
        border-left: 6px solid var(--primary-orange);
        border-radius: 18px;
        padding: 44px 48px;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 36px;
        flex-wrap: wrap;
    }

    .portfolio-header-left {
        max-width: 680px;
    }

    .portfolio-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .portfolio-title {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 10px 0;
        letter-spacing: -0.4px;
        line-height: 1.2;
    }

    .portfolio-subtitle {
        font-size: 14.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.6;
    }

    .btn-portfolio-primary {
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
        transition: all 0.22s ease;
    }

    .btn-portfolio-primary:hover {
        background-color: var(--brand-brown);
        transform: translateY(-2px);
    }

    /* 3 Kartu Sorotan Pengerjaan */
    .portfolio-highlights {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .highlight-card {
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        padding: 26px 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: all 0.22s ease;
    }

    .highlight-card:hover {
        border-color: var(--accent-yellow);
        box-shadow: 0 10px 26px rgba(255, 102, 0, 0.08);
        transform: translateY(-4px);
    }

    .highlight-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background-color: #FFF2E6;
        color: var(--primary-orange);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
        transition: background-color 0.22s ease, color 0.22s ease;
    }

    .highlight-card:hover .highlight-icon {
        background-color: var(--primary-orange);
        color: #ffffff;
    }

    .highlight-body h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 6px 0;
    }

    .highlight-body p {
        font-size: 13px;
        color: #6B625B;
        margin: 0;
        line-height: 1.55;
    }

    @media (max-width: 900px) {
        .portfolio-highlights {
            grid-template-columns: 1fr;
        }
        .portfolio-title {
            font-size: 25px;
        }
    }
    /* Portfolio Section End */
</style>

