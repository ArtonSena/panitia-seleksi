<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="@yield('meta_description', 'Portal informasi resmi seleksi Pemerintah Kota Bogor. Temukan informasi seleksi, jadwal, dan dasar hukum pelaksanaan seleksi.')">

    <title>@yield('title', 'Panitia Seleksi Pemerintah Kota Bogor')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ==============================
           GLOBAL
        ============================== */

        :root {
            --bs-primary: #164A8A;
            --bs-primary-rgb: 22, 74, 138;
            --page-heading: #0B1F3A;
            --page-muted: #64748b;
            --page-border: #E2E8F0;
        }

        html {
            scroll-behavior: smooth;
            overscroll-behavior: none;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: var(--page-heading);
            overscroll-behavior: none;
        }

        main {
            width: 100%;
        }

        .bg-primary {
            background-color: #164A8A !important;
        }

        .btn-primary {
            background-color: #164A8A;
            border-color: #164A8A;
        }

        .btn-primary:hover {
            background-color: #2563A6;
            border-color: #2563A6;
        }

        .btn-outline-primary {
            color: #164A8A;
            border-color: #164A8A;
        }

        .btn-outline-primary:hover {
            color: #fff;
            background-color: #164A8A;
            border-color: #164A8A;
        }

        .text-primary {
            color: #164A8A !important;
        }

        .border-primary {
            border-color: #164A8A !important;
        }

        /* ==============================
           NAVBAR
        ============================== */

        .navbar-brand-icon {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .navbar-brand-icon img {
            width: 68px;
            height: 68px;
            object-fit: contain;
            filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.22));
        }

        .navbar {
            padding-top: 14px;
            padding-bottom: 14px;
            transition: all 0.3s ease;
        }

        .navbar .nav-link {
            font-size: 1.08rem;
            font-weight: 500;
        }

        .navbar .btn {
            font-size: 1rem;
            font-weight: 500;
        }

        /* Navbar transparan di atas Hero Beranda */
        .navbar-hero {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1030;
            padding-top: 14px;
            padding-bottom: 14px;
            background: rgba(11, 31, 58, 0.28) !important;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
            transition: background 0.3s ease, padding 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .navbar-hero.scrolled {
            padding-top: 10px;
            padding-bottom: 10px;
            background: rgba(11, 31, 58, 0.94) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.25) !important;
        }

        .navbar-hero .navbar-brand .text-dark {
            color: #ffffff !important;
        }

        .navbar-hero .navbar-brand .text-muted {
            color: rgba(255, 255, 255, 0.75) !important;
        }

        .navbar-hero .nav-link {
            color: rgba(255, 255, 255, 0.88) !important;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .navbar-hero .nav-link:hover {
            color: #ffffff !important;
        }

        .navbar-hero .nav-link.active {
            color: #93C5FD !important;
            font-weight: 600;
        }

        .navbar-hero .btn-outline-primary {
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.45) !important;
            background: rgba(255, 255, 255, 0.06);
        }

        .navbar-hero .btn-outline-primary:hover {
            background: rgba(255, 255, 255, 0.18) !important;
            color: #ffffff !important;
            border-color: #ffffff !important;
        }

        .navbar-hero .btn-primary {
            background-color: #164A8A !important;
            border-color: #164A8A !important;
            color: #ffffff !important;
        }

        .navbar-hero .btn-primary:hover {
            background-color: #2563A6 !important;
            border-color: #2563A6 !important;
            color: #ffffff !important;
        }

        .navbar-hero .navbar-toggler {
            filter: invert(1) grayscale(100%) brightness(200%);
            border: none;
        }

        .navbar-hero .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(22, 74, 138, 0.35);
        }

        @media (max-width: 991.98px) {
            .navbar-hero .navbar-collapse {
                background: rgba(11, 31, 58, 0.96) !important;
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                padding: 20px;
                border-radius: 16px;
                box-shadow: 0 12px 36px rgba(0, 0, 0, 0.4);
                border: 1px solid rgba(255, 255, 255, 0.12);
                margin-top: 12px;
            }
        }

        /* Navbar glassmorphism untuk halaman non-hero (Seleksi, Arsip, FAQ, dll) */
        .navbar-glass {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(255, 255, 255, 0.82) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(22, 74, 138, 0.12) !important;
            box-shadow: 0 4px 20px rgba(11, 31, 58, 0.08) !important;
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }

        .navbar-glass .navbar-brand .text-dark {
            color: #0B1F3A !important;
        }

        .navbar-glass .navbar-brand .text-muted {
            color: #5A6880 !important;
        }

        .navbar-glass .nav-link {
            color: #0B1F3A !important;
            font-weight: 500;
        }

        .navbar-glass .nav-link:hover {
            color: #164A8A !important;
        }

        .navbar-glass .nav-link.active {
            color: #164A8A !important;
            font-weight: 600;
        }

        .nav-link.active {
            color: #164A8A !important;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #2563A6 !important;
        }

        .accordion-button:not(.collapsed) {
            color: #164A8A !important;
            background-color: #EAF2FB !important;
            box-shadow: inset 0 -1px 0 rgba(22, 74, 138, 0.12);
        }

        .accordion-button:focus {
            border-color: #8bb6e8;
            box-shadow: 0 0 0 0.25rem rgba(22, 74, 138, 0.15);
        }

        /* ==============================
           HERO SECTION & SLIDESHOW
        ============================== */

        .hero-section {
            position: relative;
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            padding-top: 105px;
            padding-bottom: 40px;
            background-color: #0B1F3A;
            border-bottom: 1px solid rgba(22, 74, 138, 0.25);
        }

        .hero-slideshow {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
            pointer-events: none;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg,
                rgba(11, 31, 58, 0.68) 0%,
                rgba(16, 48, 88, 0.58) 50%,
                rgba(22, 74, 138, 0.50) 100%
            );
            z-index: 2;
        }

        .hero-section > .container {
            position: relative;
            z-index: 3;
            width: 100%;
        }

        .hero-badge {
            background: rgba(22, 74, 138, 0.35) !important;
            color: #EAF2FB !important;
            border: 1px solid rgba(244, 197, 66, 0.45) !important;
            border-radius: 50px !important;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
            backdrop-filter: blur(8px);
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #F4C542;
            box-shadow: 0 0 8px rgba(244, 197, 66, 0.8);
            display: inline-block;
        }

        .hero-title {
            color: #ffffff;
            font-size: clamp(2.4rem, 4vw, 3.5rem);
            font-weight: 750;
            line-height: 1.15;
            letter-spacing: -1px;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .text-hero-accent {
            color: #F4C542;
            text-shadow: 0 2px 14px rgba(244, 197, 66, 0.35);
        }

        .hero-lead {
            max-width: 640px;
            font-size: 1.05rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 28px;
            text-shadow: 0 1px 6px rgba(0, 0, 0, 0.25);
        }

        .btn-hero-primary {
            background-color: #164A8A;
            border-color: #164A8A;
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(22, 74, 138, 0.4);
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-hero-primary:hover {
            background-color: #2563A6;
            border-color: #2563A6;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 166, 0.5);
            color: #ffffff;
        }

        .btn-hero-secondary {
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-hero-secondary:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.25);
            border-color: #ffffff;
            transform: translateY(-2px);
        }

        /* 4 Kartu Putih (kanan hero) — BUMD, Kredibel, Objektif, Unggul */
        .hero-glass-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-auto-rows: 1fr;
            gap: 8px;
            width: 100%;
            max-width: 370px;
            margin-left: auto;
            margin-right: clamp(16px, 3.5vw, 48px);
        }

        .hero-glass-card {
            background: rgba(255, 255, 255, 0.93);
            border: 1px solid rgba(220, 224, 230, 0.85);
            border-radius: 9px;
            padding: 10px 10px;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08);
            transition: box-shadow 0.2s ease;
            cursor: default;
        }

        .hero-glass-card:hover {
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
        }

        .hero-cat-icon-wrapper {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: transparent;
            color: #000000;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            transition: color 0.2s ease;
        }

        .hero-glass-card:hover .hero-cat-icon-wrapper {
            color: #000000;
        }

        .hero-cat-title {
            color: #000000;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0px;
            margin-bottom: 1px;
        }

        .hero-cat-desc {
            color: #000000 !important;
            font-size: 0.7rem;
            font-weight: 400;
        }

        /* 3 Kartu Info di Dalam Hero — Seleksi, Jadwal, Arsip */
        .hero-info-cards-row {
            margin-top: 0;
        }

        /* ==============================
           SECTION NAVIGASI INFO (Seleksi, Jadwal, Arsip)
        ============================== */

        .info-nav-section {
            background-color: #FFFFFF;
            padding: 48px 0 24px;
            border-top: 1px solid #E9ECF0;
            border-bottom: none;
        }

        .info-nav-header {
            margin-bottom: 24px;
        }

        .info-nav-main-title {
            color: #0B1F3A;
            font-size: clamp(1.4rem, 2.5vw, 1.85rem);
            font-weight: 700;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }

        .info-nav-main-desc {
            color: #4B5563;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .info-nav-card {
            background: #ffffff;
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            padding: 24px 22px;
            color: inherit;
            text-decoration: none;
            transition: box-shadow 0.18s ease, border-color 0.18s ease;
        }

        a.info-nav-card:hover {
            border-color: #CBD5E1;
            box-shadow: 0 2px 12px rgba(23, 54, 93, 0.08);
            text-decoration: none;
            color: inherit;
        }

        .info-nav-icon-wrapper {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: #EEF2F7;
            border: 1px solid #DDE3EC;
            color: #17365D;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .info-nav-title {
            color: #17365D;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0;
        }

        .info-nav-desc {
            color: #4B5563;
            font-size: 0.875rem;
            line-height: 1.65;
        }

        .info-nav-arrow {
            color: #9CA3AF;
            font-size: 0.85rem;
        }

        a.info-nav-card:hover .info-nav-arrow {
            color: #17365D;
        }

        /* ==============================
           INFORMASI SELEKSI
        ============================== */

        .info-section {
            min-height: auto;
            display: flex;
            align-items: center;
            padding: 55px 0 65px;
            background-color: #F8FAFC;
        }

        .info-section>.container {
            width: 100%;
        }

        .info-section .info-header {
            margin-bottom: 36px;
        }

        .info-section .info-label {
            display: inline-block;
            color: #164A8A;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .info-section #info-heading {
            color: var(--page-heading);
            font-size: clamp(2rem, 3vw, 2.7rem);
            font-weight: 750;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .info-section .info-description {
            max-width: 760px;
            color: var(--page-muted);
            font-size: 1rem;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .info-section .row {
            align-items: stretch;
        }

        .info-section .row>div {
            display: flex;
        }

        .info-section .card {
            width: 100%;
            height: 100%;
            background-color: #fff;
            border: 1px solid var(--page-border) !important;
            border-radius: 16px !important;
            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .info-section .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.6rem 1.4rem rgba(11, 31, 58, 0.09) !important;
        }

        .info-section .card-body {
            padding: 28px !important;
        }

        .info-section .card h3 {
            color: var(--page-heading);
        }

        .info-section .card p {
            color: var(--page-muted);
            line-height: 1.8;
        }

        .info-section .card .rounded-3 {
            flex-shrink: 0;
        }

        /* Efek hover kartu yang menggunakan tautan */

        .hover-card {
            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .hover-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.6rem 1.4rem rgba(11, 31, 58, 0.1) !important;
        }

        /* ==============================
           SECTION CTA
        ============================== */

        .cta-section {
            width: 100%;
            padding: 65px 0 75px;
            background: linear-gradient(135deg,
                    #0B1F3A 0%,
                    #164A8A 60%,
                    #2563A6 100%);
        }

        .cta-section>.container {
            width: 100%;
        }

        .cta-content {
            max-width: 680px;
            margin: 0 auto;
            padding-bottom: 16px;
        }

        .cta-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            margin-bottom: 20px;
        }

        .cta-title {
            color: #fff;
            font-size: clamp(2rem, 3.5vw, 2.8rem);
            font-weight: 750;
            line-height: 1.2;
            letter-spacing: -0.8px;
            margin-bottom: 16px;
        }

        .cta-title span {
            display: block;
            color: rgba(255, 255, 255, 0.85);
        }

        #cta-heading {
            line-height: 1.25;
        }

        .cta-description {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            line-height: 1.8;
            max-width: 520px;
            margin: 0 auto 28px;
        }

        .cta-button {
            background-color: #fff;
            color: #164A8A;
            font-weight: 700;
            padding: 12px 32px;
            border-radius: 8px;
            font-size: 1rem;
            border: 2px solid transparent;
            transition:
                background-color 0.2s ease,
                color 0.2s ease,
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .cta-button:hover {
            background-color: #EAF2FB;
            color: #0B1F3A;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* ==============================
           SECTION TAHAPAN SELEKSI RESMI (TIMELINE HORIZONTAL 2 BARIS)
        ============================== */

        .timeline-section {
            background-color: #FFFFFF;
            padding: 40px 0 65px;
            scroll-margin-top: 80px;
        }

        .timeline-header-wrap {
            margin-bottom: 42px;
        }

        .timeline-accent-bar {
            width: 4px;
            height: 26px;
            background-color: #164A8A;
            border-radius: 2px;
            flex-shrink: 0;
        }

        .timeline-title {
            color: #0B1F3A;
            font-size: clamp(1.35rem, 2.4vw, 1.75rem);
            font-weight: 700;
            letter-spacing: -0.3px;
            margin-bottom: 0;
        }

        .timeline-subtitle {
            color: #64748B;
            font-size: clamp(0.9rem, 1.4vw, 0.98rem);
            margin-top: 6px;
            margin-bottom: 0;
            line-height: 1.5;
        }

        .timeline-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            column-gap: 32px;
            row-gap: 44px;
            position: relative;
        }

        .timeline-step-item {
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .timeline-card {
            position: relative;
            flex: 1 1 auto;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            background-color: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 14px;
            padding: 28px 16px 22px;
            box-shadow: 0 4px 14px rgba(11, 31, 58, 0.04);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .timeline-card:hover {
            transform: translateY(-4px);
            border-color: #60A5FA;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.1);
        }

        .timeline-number-badge {
            position: absolute;
            top: -17px;
            left: 50%;
            transform: translateX(-50%);
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: #2563EB;
            color: #FFFFFF;
            font-size: 0.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 3px #FFFFFF, 0 2px 6px rgba(37, 99, 235, 0.25);
            letter-spacing: 0.5px;
            z-index: 2;
        }

        .timeline-icon-box {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background-color: #EFF6FF;
            color: #2563EB;
            font-size: 1.45rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
        }

        .timeline-card:hover .timeline-icon-box {
            background-color: #DBEAFE;
            color: #1D4ED8;
            transform: scale(1.06);
        }

        .timeline-step-title {
            color: #0B1F3A;
            font-size: 0.96rem;
            font-weight: 700;
            margin-bottom: 6px;
            line-height: 1.35;
        }

        .timeline-step-desc {
            color: #64748B;
            font-size: 0.82rem;
            line-height: 1.45;
            margin-bottom: 0;
        }

        /* Tanda Panah Penghubung Antar-Tahapan */
        .timeline-arrow-connector {
            position: absolute;
            right: -16px;
            top: 50%;
            transform: translate(50%, -50%);
            color: #60A5FA;
            font-size: 1.35rem;
            z-index: 3;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .timeline-arrow-connector .arrow-horizontal {
            display: block;
        }

        .timeline-arrow-connector .arrow-vertical {
            display: none;
        }

        /* Desktop (≥992px): Alur zig-zag / U-turn: 01→02→03→04 ↓ 05→06→07→08 (kanan ke kiri di baris 2) */
        @media (min-width: 992px) {
            .timeline-step-item:nth-child(5) {
                grid-column: 4;
                grid-row: 2;
            }

            .timeline-step-item:nth-child(6) {
                grid-column: 3;
                grid-row: 2;
            }

            .timeline-step-item:nth-child(7) {
                grid-column: 2;
                grid-row: 2;
            }

            .timeline-step-item:nth-child(8) {
                grid-column: 1;
                grid-row: 2;
            }

            /* Panah ke bawah dari 04 langsung ke 05 */
            .timeline-step-item:nth-child(4) .timeline-arrow-connector {
                right: auto;
                left: 50%;
                top: auto;
                bottom: -21px;
                transform: translate(-50%, 50%);
            }

            .timeline-step-item:nth-child(4) .timeline-arrow-connector .arrow-horizontal {
                display: none;
            }

            .timeline-step-item:nth-child(4) .timeline-arrow-connector .arrow-vertical {
                display: block;
            }

            /* Panah ke kiri di baris 2 (05 → 06 → 07 → 08) */
            .timeline-step-item:nth-child(5) .timeline-arrow-connector,
            .timeline-step-item:nth-child(6) .timeline-arrow-connector,
            .timeline-step-item:nth-child(7) .timeline-arrow-connector {
                right: auto;
                left: -16px;
                transform: translate(-50%, -50%) rotate(180deg);
            }

            .timeline-step-item:nth-child(8) .timeline-arrow-connector {
                display: none;
            }
        }

        /* Tablet (768px - 991.98px): 2 kartu per baris */
        @media (min-width: 768px) and (max-width: 991.98px) {
            .timeline-grid {
                grid-template-columns: repeat(2, 1fr);
                column-gap: 28px;
                row-gap: 38px;
            }

            .timeline-arrow-connector {
                right: -14px;
            }

            /* Sembunyikan panah pada kolom kanan (kartu genap: 2, 4, 6, 8) */
            .timeline-step-item:nth-child(2n) .timeline-arrow-connector {
                display: none;
            }
        }

        /* Mobile (< 768px): 1 kartu per baris dengan panah arah bawah */
        @media (max-width: 767.98px) {
            .timeline-section {
                padding: 28px 0 50px;
            }

            .timeline-header-wrap {
                margin-bottom: 34px;
            }

            .timeline-grid {
                grid-template-columns: 1fr;
                row-gap: 30px;
            }

            .timeline-card {
                padding: 26px 18px 20px;
            }

            .timeline-arrow-connector {
                right: auto;
                top: auto;
                bottom: -15px;
                left: 50%;
                transform: translate(-50%, 50%);
            }

            .timeline-arrow-connector .arrow-horizontal {
                display: none;
            }

            .timeline-arrow-connector .arrow-vertical {
                display: block;
                font-size: 1.25rem;
            }

            /* Sembunyikan panah pada kartu terakhir */
            .timeline-step-item:last-child .timeline-arrow-connector {
                display: none;
            }
        }

        /* ==============================
           FOOTER
        ============================== */

        footer,
        .site-footer {
            background: linear-gradient(90deg, #0A1E46 0%, #65666E 100%) !important;
            color: #fff !important;
        }

        footer a,
        .site-footer a {
            color: #fff !important;
        }

        footer .text-muted,
        .site-footer .text-muted {
            color: rgba(255, 255, 255, 0.75) !important;
        }

        /* ==============================
           LAPTOP (1366x768 & Height <= 850px)
        ============================== */

        @media (min-width: 992px) and (max-height: 850px) {
            .hero-section {
                padding-top: 96px;
                padding-bottom: 28px;
            }

            .hero-badge {
                padding: 4px 14px !important;
                font-size: 0.8rem;
                margin-bottom: 12px !important;
            }

            .hero-title {
                font-size: clamp(2rem, 3vw, 2.9rem);
                margin-bottom: 14px;
            }

            .hero-lead {
                font-size: 0.95rem;
                line-height: 1.62;
                margin-bottom: 20px;
                max-width: 560px;
            }

            .btn-hero-primary,
            .btn-hero-secondary {
                padding: 8px 20px !important;
                font-size: 0.92rem;
            }

            .hero-glass-grid {
                gap: 8px;
                max-width: 350px;
                margin-right: clamp(12px, 3vw, 40px);
            }

            .hero-glass-card {
                padding: 9px 8px;
            }

            .hero-cat-icon-wrapper {
                width: 26px;
                height: 26px;
                font-size: 1rem;
            }

            .hero-cat-title {
                font-size: 0.82rem;
            }

            .hero-cat-desc {
                font-size: 0.68rem;
            }
        }

        /* ==============================
           TABLET DAN LAPTOP KECIL
        ============================== */

        @media (max-width: 991.98px) {
            .hero-section {
                min-height: auto;
                padding: 115px 0 50px;
            }

            .hero-title {
                font-size: clamp(2.2rem, 5vw, 2.8rem);
            }

            .hero-lead {
                max-width: 100%;
            }

            .hero-glass-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                max-width: 400px;
                margin-left: 0;
                margin-right: auto;
            }

            .hero-glass-card {
                padding: 10px 8px;
            }

            .info-nav-section {
                padding: 36px 0 40px;
            }

            .info-nav-card {
                padding: 20px 18px;
            }

            .cta-section {
                padding: 55px 0 65px;
            }

            .cta-title {
                font-size: 2rem;
            }
        }

        /* ==============================
           HP
        ============================== */

        @media (max-width: 575.98px) {
            .hero-section {
                padding: 95px 0 40px;
            }

            .hero-title {
                font-size: 2rem;
                line-height: 1.2;
                margin-bottom: 16px;
            }

            .hero-lead {
                font-size: 0.95rem;
                line-height: 1.7;
                margin-bottom: 20px;
            }

            .hero-cat-icon-wrapper {
                width: 26px;
                height: 26px;
                font-size: 0.95rem;
            }

            .hero-cat-title {
                font-size: 0.8rem;
            }

            .hero-cat-desc {
                font-size: 0.68rem;
            }

            .hero-glass-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 6px;
                max-width: 100%;
                margin-left: 0;
                margin-right: 0;
            }

            .hero-glass-card {
                padding: 8px 6px;
            }

            .info-nav-section {
                padding: 28px 0 32px;
            }

            .info-nav-card {
                padding: 18px 16px;
            }

            .cta-section {
                padding: 45px 0 55px;
            }

            .cta-title {
                font-size: 1.75rem;
            }

            .cta-description {
                font-size: 0.95rem;
            }

            .cta-button {
                padding: 10px 24px;
                font-size: 0.95rem;
            }
        }

        /* ==============================
           AKSESIBILITAS
        ============================== */

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .hero-slide {
                transition: none !important;
            }

            .hero-glass-card,
            .hero-glass-card .hero-cat-icon-wrapper,
            .info-nav-card,
            .timeline-card,
            .hero-section .btn,
            .cta-button {
                transition: none !important;
            }
        }
    </style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    @hasSection('navbar')
        @yield('navbar')
    @else
        @include('components.navbar')
    @endif

    {{-- Konten halaman --}}
    <main id="main-content" class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    @hasSection('footer')
        @yield('footer')
    @else
        @include('components.footer')
    @endif

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Accessibility Toolbar --}}
    @include('components.accessibility-toolbar')

    {{-- Page-specific scripts --}}
    @stack('scripts')

</body>

</html>
