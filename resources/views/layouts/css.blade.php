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

    html,
    body {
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

    .btn-request {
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

    .btn-request:hover {
        background-color: var(--brand-brown);
    }

    .btn-request:focus-visible {
        outline: 2px solid var(--brand-brown);
        outline-offset: 3px;
    }

    .nav-request-mobile {
        display: none;
    }

    .navbar-toggle {
        display: none;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        padding: 0;
        border: 1px solid #E7E5E4;
        border-radius: 8px;
        background: #ffffff;
        color: var(--brand-brown);
        cursor: pointer;
    }

    .navbar-toggle:focus-visible,
    .nav-link:focus-visible {
        outline: 2px solid var(--primary-orange);
        outline-offset: 3px;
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
        .navbar-container {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto auto;
            gap: 12px 8px;
            height: auto;
            min-height: 84px;
            box-sizing: border-box;
            padding: 16px;
        }

        .navbar-logo {
            min-width: 0;
        }

        .navbar-logo>img {
            display: none;
        }

        .brand-name {
            font-size: 18px;
            line-height: 1.15;
        }

        .navbar-action .btn-request {
            font-size: 11px;
            padding: 12px;
            white-space: nowrap;
        }

        .navbar-toggle {
            display: inline-flex;
        }

        .navbar-menu {
            display: none;
            grid-column: 1 / -1;
            grid-row: 2;
            max-height: calc(100dvh - 100px);
            overflow-y: auto;
            border-top: 1px solid #EFECE6;
            padding-top: 12px;
        }

        .navbar[data-menu-open="true"] .navbar-menu {
            display: block;
        }

        .nav-list {
            flex-direction: column;
            align-items: stretch;
            gap: 4px;
            margin: 0;
            padding: 0;
        }

        .nav-link {
            display: flex;
            min-height: 44px;
            box-sizing: border-box;
            padding: 12px;
            font-size: 13px;
        }
    }

    @media (max-width: 540px) {
        .navbar-container {
            grid-template-columns: minmax(0, 1fr) auto;
        }

        .navbar-action {
            display: none;
        }

        .nav-request-mobile {
            display: list-item;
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

    .contact-list a,
    .contact-list a:visited {
        color: inherit;
        text-decoration: none;
    }

    .contact-list a:hover {
        color: var(--primary-orange);
    }

    .contact-list a:focus-visible {
        outline: 2px solid var(--primary-orange);
        outline-offset: 3px;
        border-radius: 2px;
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
        padding: 50px 24px 76px;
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
        padding: 50px 24px 84px;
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
        padding: 25px 24px 88px;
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
        padding: 50px 24px 50px;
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

    /* Order Form Section Start */
    .order-section {
        background-color: var(--bg-body);
        padding: 25px 24px 88px;
    }

    .order-page {
        padding-top: 48px;
    }

    .order-page .order-container {
        max-width: 960px;
    }

    .order-teaser .order-header {
        margin-bottom: 24px;
    }

    .order-container {
        max-width: 1280px;
        margin: 0 auto;
    }

    .order-header {
        max-width: 720px;
        margin-bottom: 36px;
    }

    .order-eyebrow {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--brand-brown);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .order-title {
        font-size: 34px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 12px 0;
        line-height: 1.2;
        letter-spacing: -0.5px;
    }

    .order-title span {
        color: var(--primary-orange);
    }

    .order-subtitle {
        font-size: 14.5px;
        color: #6B625B;
        margin: 0;
        line-height: 1.65;
    }

    .cta-guidance {
        margin: 12px 0 0;
        color: #635a52;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Card Formulir Full Width */
    .order-form-card {
        width: 100%;
        box-sizing: border-box;
        background-color: #ffffff;
        border: 1.5px solid #EAE6DF;
        border-radius: 14px;
        padding: 40px 44px;
    }

    .form-block-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 17px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 22px 0;
    }

    .step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background-color: #FFF2E6;
        color: var(--primary-orange);
        font-size: 12px;
        font-weight: 800;
    }

    .form-divider {
        border: none;
        border-top: 1px solid #EFECE6;
        margin: 30px 0;
    }

    .form-row-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-row-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .form-field {
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
    }

    .order-feedback {
        padding: 14px 18px;
        margin: 0 0 24px;
        border-radius: 10px;
        font-size: 13.5px;
    }

    .order-feedback-success {
        background-color: #ECFDF5;
        color: #166534;
        border: 1px solid #86EFAC;
    }

    .order-confirmation h2 {
        font-size: 18px;
        margin: 0 0 10px;
    }

    .order-confirmation {
        scroll-margin-top: 90px;
    }

    .order-confirmation p {
        margin: 8px 0;
        line-height: 1.6;
    }

    .order-confirmation-link {
        display: inline-flex;
        gap: 8px;
        align-items: center;
        margin-top: 12px;
        padding: 10px 14px;
        border-radius: 8px;
        background-color: #166534;
        color: #ffffff;
        font-weight: 700;
        text-decoration: none;
    }

    .order-confirmation-link:hover {
        background-color: #14532d;
    }

    .order-again-link {
        color: var(--brand-brown);
        font-weight: 700;
        text-underline-offset: 3px;
    }

    .order-feedback-error {
        background-color: #FEF2F2;
        color: #991B1B;
        border: 1px solid #FCA5A5;
    }

    .order-feedback-error p {
        margin: 0 0 8px;
    }

    .order-feedback-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .form-field label {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 8px;
    }

    .form-field label .req {
        color: var(--primary-orange);
    }

    .form-field label .opt {
        font-weight: 500;
        color: #8C827A;
        font-size: 12px;
    }

    .form-field input[type="text"],
    .form-field input[type="tel"],
    .form-field input[type="number"],
    .form-field input[type="date"],
    .form-field select,
    .form-field textarea {
        width: 100%;
        box-sizing: border-box;
        background-color: var(--bg-body);
        border: 1.5px solid #E5E0D8;
        border-radius: 10px;
        padding: 13px 15px;
        font-family: inherit;
        font-size: 13.5px;
        color: var(--text-main);
        outline: none;
        transition: all 0.2s ease;
    }

    .form-field input::placeholder,
    .form-field textarea::placeholder {
        color: #9C9289;
    }

    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus {
        background-color: #ffffff;
        border-color: var(--primary-orange);
        box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.12);
    }

    /* Area Upload File */
    .file-upload-box {
        background-color: var(--bg-body);
        border: 1.5px dashed #D6CFC5;
        border-radius: 10px;
        padding: 18px;
        transition: border-color 0.2s ease;
    }

    .file-upload-box:hover {
        border-color: var(--primary-orange);
    }

    .file-upload-box input[type="file"] {
        font-family: inherit;
        font-size: 13px;
        color: var(--text-main);
        width: 100%;
        margin-bottom: 8px;
    }

    .file-upload-hint {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12px;
        color: #78716C;
        line-height: 1.45;
    }

    .file-upload-hint i {
        color: var(--primary-orange);
        margin-top: 2px;
    }

    .form-submit-bar {
        margin-top: 12px;
        display: flex;
        justify-content: flex-end;
    }

    .btn-submit-order {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--primary-orange);
        color: #ffffff;
        border: none;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 700;
        padding: 15px 32px;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 6px 18px rgba(255, 102, 0, 0.25);
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .order-teaser-link {
        width: fit-content;
        text-decoration: none;
    }

    .btn-submit-order:hover {
        background-color: var(--brand-brown);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .order-form-card {
            padding: 24px 20px;
        }

        .form-row-2,
        .form-row-3 {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .order-title {
            font-size: 26px;
        }

        .btn-submit-order {
            width: 100%;
            justify-content: center;
        }

        .order-page {
            padding: 32px 16px 64px;
        }

        .order-teaser {
            padding: 48px 20px;
        }
    }

    /* Order Form Section End */
    .tracking-intro {
        padding: 64px 24px;
        background: #fff5e9;
    }

    .tracking-intro-inner {
        max-width: 1280px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 32px;
    }

    .tracking-intro h2 {
        font-size: clamp(24px, 3vw, 36px);
        margin: 8px 0;
    }

    .tracking-intro p {
        max-width: 670px;
        color: #635a52;
        line-height: 1.7;
    }

    .tracking-eyebrow {
        color: var(--brand-brown);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .13em;
    }

    .tracking-contact {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 20px;
        border-radius: 12px;
        background: var(--primary-orange);
        color: white;
        text-decoration: none;
        font-weight: 700;
        white-space: nowrap;
    }

    .tracking-contact:hover {
        background: var(--brand-brown);
    }

    .tracking-page {
        width: min(1100px, calc(100% - 32px));
        margin: 48px auto 96px;
    }

    .tracking-back {
        display: inline-block;
        color: var(--brand-brown);
        font-weight: 600;
        margin-bottom: 24px;
        text-decoration: none;
    }

    .tracking-card {
        background: #fff;
        border: 1px solid #ede7df;
        border-radius: 24px;
        padding: clamp(20px, 4vw, 44px);
        box-shadow: 0 18px 55px rgba(55, 34, 18, .06);
    }

    .tracking-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
    }

    .tracking-card-header h1 {
        font-size: clamp(23px, 3vw, 36px);
        margin: 8px 0;
        overflow-wrap: anywhere;
    }

    .tracking-card-header p {
        margin: 0;
        color: #625951;
    }

    .tracking-status {
        border-radius: 30px;
        padding: 10px 18px;
        color: #794000;
        background: #fff1d5;
        font-weight: 700;
    }

    .tracking-status.is-cancelled,
    .tracking-alert {
        color: #912a2a;
        background: #fff0f0;
    }

    .tracking-alert {
        padding: 14px 18px;
        border-radius: 12px;
        margin-top: 28px;
    }

    .tracking-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin: 36px 0;
    }

    .tracking-summary>div {
        border: 1px solid #eee6db;
        border-radius: 14px;
        padding: 18px;
        min-width: 0;
    }

    .tracking-summary span,
    .tracking-summary strong {
        display: block;
        overflow-wrap: anywhere;
    }

    .tracking-summary span {
        color: #685e56;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .tracking-summary strong {
        font-size: 14px;
    }

    .tracking-progress-heading {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 16px;
    }

    .tracking-progress-heading h2,
    .tracking-detail h2 {
        margin: 0 0 6px;
        font-size: 20px;
    }

    .tracking-progress-heading p {
        margin: 0;
        color: #685e56;
    }

    .tracking-progress-heading small {
        color: #685e56;
    }

    .tracking-stepper {
        list-style: none;
        padding: 0;
        margin: 30px 0 36px;
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 8px;
    }

    .tracking-step {
        position: relative;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .tracking-step:not(:last-child)::before {
        content: '';
        position: absolute;
        top: 18px;
        left: 38px;
        width: calc(100% - 30px);
        border-top: 2px solid #e9e1d7;
    }

    .tracking-step.is-done:not(:last-child)::before {
        border-color: var(--primary-orange);
    }

    .tracking-dot {
        display: grid;
        place-items: center;
        height: 36px;
        width: 36px;
        border-radius: 50%;
        background: #f1ece6;
        color: #675e56;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .tracking-step.is-done .tracking-dot {
        background: var(--primary-orange);
        color: white;
    }

    .tracking-step.is-active .tracking-dot {
        background: #fff1dd;
        border: 2px solid var(--primary-orange);
        color: var(--brand-brown);
    }

    .tracking-step-info {
        min-width: 0;
    }

    .tracking-step-info strong,
    .tracking-step-info small {
        display: block;
        overflow-wrap: anywhere;
    }

    .tracking-step-info strong {
        font-size: 12px;
    }

    .tracking-step-info small {
        color: #685e56;
        font-size: 11px;
        line-height: 1.5;
        margin-top: 4px;
    }

    .tracking-detail {
        border-top: 1px solid #eee6db;
        padding-top: 26px;
    }

    .tracking-detail ul {
        list-style: none;
        padding: 0;
        display: grid;
        gap: 8px;
    }

    .tracking-detail li {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #eee6db;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .tracking-detail li small {
        margin-left: auto;
        color: #685e56;
        text-align: right;
    }

    .tracking-check {
        color: #8b8177;
        font-size: 20px;
    }

    .tracking-check.is-done {
        color: #166534;
    }

    .tracking-note {
        margin: 26px 0 0;
        padding: 16px;
        background: #fff8ee;
        border-radius: 12px;
        color: #5f5142;
        font-size: 13px;
        line-height: 1.6;
    }

    @media (max-width: 850px) {
        .tracking-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .tracking-stepper {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            row-gap: 24px;
        }

        .tracking-step:nth-child(3)::before {
            display: none;
        }
    }

    @media (max-width: 560px) {

        .tracking-intro-inner,
        .tracking-card-header,
        .tracking-progress-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .tracking-intro {
            padding: 44px 20px;
        }

        .tracking-summary {
            grid-template-columns: 1fr 1fr;
        }

        .tracking-stepper {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .tracking-step {
            flex-direction: row;
            align-items: center;
        }

        .tracking-step:not(:last-child)::before {
            top: 36px;
            left: 17px;
            width: 0;
            height: calc(100% + 18px);
            border-top: 0;
            border-left: 2px solid #e9e1d7;
        }

        .tracking-step:nth-child(3)::before {
            display: block;
        }

        .tracking-detail li {
            flex-wrap: wrap;
        }

        .tracking-detail li small {
            flex-basis: 100%;
            margin-left: 30px;
            text-align: left;
        }
    }
</style>
