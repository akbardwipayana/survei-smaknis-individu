<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070d19">

    <title>SMAKNIS | Suara Siswa, Perubahan Sekolah</title>
    <meta name="description" content="SMAKNIS adalah platform survei digital sekolah untuk menyampaikan aspirasi, penilaian, dan masukan siswa.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #070d19;
            --bg-soft: #0b1424;
            --surface: #101d32;
            --surface-light: #142641;
            --blue: #2675dc;
            --blue-light: #4d9cff;
            --text: #f4f7fc;
            --muted: #9baac0;
            --border: rgba(255,255,255,.09);
            --gradient: linear-gradient(120deg, #2879e5, #174b91, #0d2445);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .container-custom {
            width: min(1160px, 90%);
            margin: auto;
        }

        .section-padding {
            padding: 105px 0;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #70adff;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .section-label::before {
            content: "";
            width: 24px;
            height: 2px;
            background: var(--blue-light);
        }

        .section-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(30px, 4vw, 43px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1.5px;
        }

        .section-description {
            color: var(--muted);
            line-height: 1.9;
            max-width: 620px;
            margin-top: 18px;
        }

        /* NAVBAR */

        .navbar {
            background: rgba(7,13,25,.82);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border);
            padding: 18px 0;
            transition: .3s;
        }

        .navbar.scrolled {
            padding: 12px 0;
            background: rgba(7,13,25,.96);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: white !important;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 21px;
            letter-spacing: -.7px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            background: var(--gradient);
            border-radius: 12px;
            color: white;
            box-shadow: 0 6px 22px rgba(38,117,220,.25);
        }

        .navbar-nav {
            gap: 8px;
        }

        .navbar .nav-link {
            color: #aebbd0 !important;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 13px !important;
            transition: .25s;
        }

        .navbar .nav-link:hover {
            color: white !important;
        }

        .btn-login {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: var(--gradient);
            color: white;
            border-radius: 10px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
            border: 1px solid rgba(255,255,255,.12);
        }

        .btn-login:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(38,117,220,.3);
        }

        .navbar-toggler {
            border: 1px solid var(--border);
            color: white;
            padding: 8px 11px;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* HERO */

        .hero {
            position: relative;
            min-height: 720px;
            display: flex;
            align-items: center;
            padding: 150px 0 110px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 75% 35%, rgba(27,94,173,.22), transparent 42%),
                linear-gradient(135deg, #070d19 0%, #0b172a 55%, #08101d 100%);
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 55px 55px;
            mask-image: linear-gradient(to bottom, black, transparent 85%);
            pointer-events: none;
        }

        .hero-glow {
            position: absolute;
            width: 420px;
            height: 420px;
            right: -100px;
            top: 100px;
            background: rgba(27,111,219,.14);
            filter: blur(100px);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 15px;
            border: 1px solid rgba(76,151,255,.25);
            background: rgba(38,117,220,.1);
            color: #9bc5ff;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 27px;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #50a5ff;
            box-shadow: 0 0 12px #50a5ff;
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(43px, 6vw, 72px);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -3px;
            max-width: 720px;
        }

        .hero h1 span {
            background: linear-gradient(90deg, #67aaff, #2879e5, #a4ceff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-description {
            color: #a6b4c9;
            font-size: 16px;
            line-height: 1.9;
            max-width: 560px;
            margin: 25px 0 34px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            background: var(--gradient);
            color: white;
            padding: 15px 24px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
            border: 1px solid rgba(255,255,255,.12);
        }

        .btn-primary-custom:hover {
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(38,117,220,.28);
        }

        .btn-outline-custom {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #d5e1f2;
            padding: 15px 23px;
            border: 1px solid var(--border);
            border-radius: 11px;
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-outline-custom:hover {
            color: white;
            border-color: #438ce9;
            background: rgba(38,117,220,.1);
        }

        .hero-visual {
            position: relative;
            z-index: 2;
            padding: 25px;
        }

        .visual-main {
            position: relative;
            background: linear-gradient(145deg, #142a48, #0d1a2e);
            border: 1px solid rgba(125,174,238,.18);
            padding: 17px;
            border-radius: 23px;
            box-shadow: 0 35px 90px rgba(0,0,0,.35);
            transform: rotate(2deg);
        }

        .visual-image {
            width: 100%;
            height: 330px;
            object-fit: cover;
            border-radius: 15px;
            filter: brightness(.78) saturate(.85);
        }

        .visual-caption {
            padding: 20px 7px 5px;
        }

        .visual-caption small {
            color: #77b2ff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .visual-caption h4 {
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            font-weight: 800;
            margin: 8px 0 5px;
        }

        .visual-caption p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .floating-card {
            position: absolute;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #13243b;
            border: 1px solid rgba(255,255,255,.12);
            padding: 14px 17px;
            border-radius: 13px;
            box-shadow: 0 15px 40px rgba(0,0,0,.3);
        }

        .floating-card.one {
            top: 45px;
            left: -15px;
        }

        .floating-card.two {
            right: -20px;
            bottom: 65px;
        }

        .floating-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            background: rgba(38,117,220,.18);
            color: #76b5ff;
            border-radius: 10px;
            font-size: 18px;
        }

        .floating-card strong {
            display: block;
            font-size: 12px;
        }

        .floating-card small {
            color: var(--muted);
            font-size: 10px;
        }

        /* INFO STRIP */

        .info-strip {
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            background: #0b1423;
            padding: 27px 0;
        }

        .info-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
        }

        .info-item i {
            font-size: 23px;
            color: #5ca3ff;
        }

        .info-item strong {
            display: block;
            font-size: 13px;
        }

        .info-item small {
            color: var(--muted);
            font-size: 11px;
        }

        /* ABOUT */

        .about-section {
            background: var(--bg);
        }

        .about-image-wrap {
            position: relative;
            padding: 15px;
        }

        .about-image {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 20px;
            filter: brightness(.75) saturate(.8);
            border: 1px solid var(--border);
        }

        .about-image-wrap::after {
            content: "";
            position: absolute;
            inset: 15px;
            border: 1px solid rgba(89,157,242,.3);
            border-radius: 20px;
            pointer-events: none;
        }

        .about-note {
            position: absolute;
            bottom: 35px;
            right: -5px;
            background: #142945;
            border: 1px solid rgba(255,255,255,.12);
            padding: 17px 21px;
            border-radius: 13px;
            z-index: 2;
            box-shadow: 0 15px 40px rgba(0,0,0,.3);
        }

        .about-note strong {
            color: #75b5ff;
            font-size: 19px;
            display: block;
        }

        .about-note small {
            color: #b2c1d5;
            font-size: 11px;
        }

        .about-points {
            display: grid;
            gap: 17px;
            margin-top: 28px;
        }

        .about-point {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .point-icon {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            color: #70b0ff;
            background: rgba(38,117,220,.13);
            border: 1px solid rgba(38,117,220,.18);
            border-radius: 11px;
        }

        .about-point strong {
            font-size: 14px;
            display: block;
            margin-bottom: 4px;
        }

        .about-point p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        /* PURPOSE */

        .purpose-section {
            background:
                radial-gradient(circle at 10% 50%, rgba(26,88,161,.1), transparent 35%),
                #0a1322;
        }

        .purpose-card {
            height: 100%;
            background: linear-gradient(145deg, #12243c, #0d192b);
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 30px;
            transition: .3s;
        }

        .purpose-card:hover {
            transform: translateY(-7px);
            border-color: rgba(75,151,244,.4);
            box-shadow: 0 18px 45px rgba(0,0,0,.2);
        }

        .purpose-number {
            font-family: 'Manrope', sans-serif;
            color: rgba(100,168,255,.55);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .purpose-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            background: rgba(38,117,220,.14);
            color: #75b4ff;
            border-radius: 14px;
            font-size: 22px;
            margin: 25px 0 20px;
        }

        .purpose-card h4 {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .purpose-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        /* FEATURES */

        .features-section {
            background: var(--bg);
        }

        .feature-card {
            height: 100%;
            padding: 27px;
            background: #0e1b2e;
            border: 1px solid var(--border);
            border-radius: 15px;
            transition: .3s;
        }

        .feature-card:hover {
            background: #132641;
            transform: translateY(-5px);
            border-color: rgba(75,151,244,.35);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: rgba(38,117,220,.13);
            color: #70afff;
            border-radius: 13px;
            font-size: 21px;
            margin-bottom: 22px;
        }

        .feature-card h5 {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        /* FLOW */

        .flow-section {
            background: #0a1322;
        }

        .flow-item {
            position: relative;
            text-align: center;
            padding: 15px;
        }

        .flow-number {
            position: relative;
            z-index: 2;
            width: 62px;
            height: 62px;
            margin: 0 auto 22px;
            display: grid;
            place-items: center;
            background: var(--gradient);
            border: 5px solid #14243a;
            border-radius: 50%;
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            box-shadow: 0 0 25px rgba(38,117,220,.2);
        }

        .flow-item h5 {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .flow-item p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* QUOTE */

        .quote-section {
            padding: 90px 0;
            background:
                linear-gradient(90deg, rgba(7,13,25,.96), rgba(9,29,55,.9)),
                url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1800&q=85') center/cover;
        }

        .quote-content {
            max-width: 780px;
            margin: auto;
            text-align: center;
        }

        .quote-content i {
            color: #6eafff;
            font-size: 35px;
        }

        .quote-content h2 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(25px, 4vw, 39px);
            font-weight: 800;
            line-height: 1.4;
            margin: 22px 0;
        }

        .quote-content p {
            color: #a8bad1;
            font-size: 13px;
        }

        /* FAQ */

        .faq-section {
            background: var(--bg);
        }

        .accordion-item {
            background: #101e32;
            border: 1px solid var(--border);
            border-radius: 12px !important;
            overflow: hidden;
            margin-bottom: 13px;
        }

        .accordion-button {
            background: #101e32;
            color: white;
            font-size: 14px;
            font-weight: 700;
            padding: 21px;
            box-shadow: none !important;
        }

        .accordion-button:not(.collapsed) {
            color: #7bb8ff;
            background: #142742;
        }

        .accordion-button::after {
            filter: brightness(0) invert(1);
        }

        .accordion-body {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            background: #0e1b2e;
        }

        /* CTA */

        .cta-section {
            padding: 0 0 100px;
            background: var(--bg);
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            padding: 65px 35px;
            text-align: center;
            border-radius: 23px;
            background:
                radial-gradient(circle at 80% 20%, rgba(85,159,255,.25), transparent 30%),
                linear-gradient(125deg, #153e70, #102b4d 55%, #0b1c32);
            border: 1px solid rgba(117,179,255,.2);
        }

        .cta-box::before,
        .cta-box::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 50%;
        }

        .cta-box::before {
            top: -160px;
            left: -50px;
        }

        .cta-box::after {
            bottom: -180px;
            right: -50px;
        }

        .cta-box h2 {
            position: relative;
            z-index: 2;
            font-family: 'Manrope', sans-serif;
            font-size: clamp(27px, 4vw, 40px);
            font-weight: 800;
            margin-bottom: 15px;
        }

        .cta-box p {
            position: relative;
            z-index: 2;
            color: #c0d2e8;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .cta-box .btn-login {
            position: relative;
            z-index: 2;
            background: white;
            color: #12355d;
            border: none;
            padding: 14px 24px;
        }

        .cta-box .btn-login:hover {
            color: #12355d;
            background: #eaf3ff;
        }

        /* FOOTER */

        footer {
            background: #050a13;
            border-top: 1px solid var(--border);
            padding: 65px 0 25px;
        }

        .footer-brand {
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .footer-description {
            color: #8595ab;
            font-size: 12px;
            line-height: 1.9;
            max-width: 320px;
        }

        .footer-title {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .footer-links {
            display: grid;
            gap: 12px;
        }

        .footer-links a {
            color: #8e9db1;
            font-size: 12px;
            transition: .2s;
        }

        .footer-links a:hover {
            color: #6daeff;
            padding-left: 4px;
        }

        .footer-bottom {
            margin-top: 45px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            color: #75859b;
            font-size: 11px;
        }

        .social-links {
            display: flex;
            gap: 9px;
        }

        .social-links a {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            color: #a8bad0;
            background: #101d30;
            border: 1px solid var(--border);
            border-radius: 9px;
            transition: .2s;
        }

        .social-links a:hover {
            color: white;
            background: #1c5799;
        }

        /* ANIMATION */

        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .reveal.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                padding: 20px 0 10px;
            }

            .navbar-nav {
                gap: 2px;
            }

            .navbar .nav-link {
                padding: 11px 0 !important;
            }

            .navbar .btn-login {
                margin-top: 10px;
            }

            .hero {
                padding-top: 135px;
            }

            .hero-visual {
                margin-top: 50px;
                max-width: 550px;
                margin-left: auto;
                margin-right: auto;
            }

            .info-item {
                justify-content: flex-start;
                padding: 12px 20px;
            }
        }

        @media (max-width: 767px) {
            .section-padding {
                padding: 75px 0;
            }

            .hero {
                min-height: auto;
                padding: 130px 0 75px;
            }

            .hero h1 {
                letter-spacing: -2px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-visual {
                padding: 10px;
            }

            .visual-image {
                height: 260px;
            }

            .floating-card.one {
                left: -5px;
                top: 25px;
            }

            .floating-card.two {
                right: -5px;
                bottom: 35px;
            }

            .floating-card {
                padding: 10px;
            }

            .floating-card strong {
                font-size: 10px;
            }

            .floating-card small {
                font-size: 9px;
            }

            .about-image {
                height: 310px;
            }

            .about-note {
                right: 5px;
            }

            .quote-section {
                padding: 70px 0;
            }

            .cta-box {
                padding: 50px 22px;
            }

            .footer-bottom {
                justify-content: center;
                text-align: center;
            }
        }

        @media (max-width: 420px) {
            .hero-actions {
                flex-direction: column;
            }

            .hero-actions a {
                justify-content: center;
            }

            .hero h1 {
                font-size: 40px;
            }

            .visual-image {
                height: 220px;
            }

            .floating-card.two {
                bottom: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }

            .reveal {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-custom d-flex align-items-center">
            <a class="navbar-brand" href="#">
                <span class="brand-icon">
                    <i class="bi bi-bar-chart-line-fill"></i>
                </span>
                SMAKNIS
            </a>

            <button class="navbar-toggler ms-auto" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false"
                aria-label="Buka menu navigasi">
                <i class="bi bi-list fs-4"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tujuan">Tujuan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#alur">Alur Survei</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                    <li class="nav-item ms-lg-2">
    <li class="nav-item ms-lg-2">
    <a href="{{ url('/login') }}" class="btn-outline-custom">
        <i class="bi bi-box-arrow-in-right"></i>
        Login
    </a>
</li>

<li class="nav-item ms-lg-2">
    <a href="{{ url('/register') }}" class="btn-login">
        <i class="bi bi-person-plus"></i>
        Registrasi
    </a>
</li>
@endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="hero-glow"></div>

        <div class="container-custom">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content">
                    <div class="hero-badge">
                        <span class="live-dot"></span>
                        PLATFORM SURVEI DIGITAL SEKOLAH
                    </div>

                    <h1>
                        Suara Siswa,<br>
                        <span>Perubahan Sekolah.</span>
                    </h1>

                    <p class="hero-description">
                        Setiap pendapat memiliki arti. SMAKNIS hadir sebagai
                        ruang digital bagi siswa untuk menyampaikan aspirasi,
                        memberikan penilaian, dan ikut membangun lingkungan
                        sekolah yang lebih baik.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ url('/login') }}" class="btn-primary-custom">
                            Mulai Sekarang
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#tentang" class="btn-outline-custom">
                            <i class="bi bi-play-circle"></i>
                            Kenali SMAKNIS
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-visual">
                        <div class="visual-main">
                            <img
                                src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=85"
                                alt="Siswa sedang belajar bersama"
                                class="visual-image">

                            <div class="visual-caption">
                                <small>SUARA UNTUK KEMAJUAN</small>
                                <h4>Berani Berpendapat.</h4>
                                <p>Bersama menciptakan lingkungan sekolah yang lebih baik.</p>
                            </div>
                        </div>

                        <div class="floating-card one">
                            <div class="floating-icon">
                                <i class="bi bi-chat-square-text-fill"></i>
                            </div>
                            <div>
                                <strong>Aspirasi Siswa</strong>
                                <small>Didengar dan diperhatikan</small>
                            </div>
                        </div>

                        <div class="floating-card two">
                            <div class="floating-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div>
                                <strong>Evaluasi Digital</strong>
                                <small>Data untuk perkembangan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INFO STRIP -->
    <section class="info-strip">
        <div class="container-custom">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="info-item">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <strong>Akses Terarah</strong>
                            <small>Pengguna sesuai peran masing-masing</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <i class="bi bi-lightning-charge"></i>
                        <div>
                            <strong>Proses Praktis</strong>
                            <small>Pengisian survei secara digital</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <i class="bi bi-bar-chart-fill"></i>
                        <div>
                            <strong>Hasil Terukur</strong>
                            <small>Data membantu proses evaluasi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TENTANG -->
    <section class="about-section section-padding" id="tentang">
        <div class="container-custom">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal">
                    <div class="about-image-wrap">
                        <img
                            src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1000&q=85"
                            alt="Lingkungan pendidikan"
                            class="about-image">

                        <div class="about-note">
                            <strong>SMAKNIS</strong>
                            <small>Survei Digital Sekolah</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 reveal">
                    <div class="section-label">Tentang Platform</div>

                    <h2 class="section-title">
                        Mengenal Lebih Dekat Sistem SMAKNIS
                    </h2>

                    <p class="section-description">
                        SMAKNIS merupakan sistem survei digital yang dirancang
                        untuk mempermudah proses pengumpulan pendapat dan
                        penilaian siswa terhadap berbagai aspek lingkungan
                        sekolah.
                    </p>

                    <p class="section-description">
                        Melalui satu platform, proses penyampaian aspirasi
                        menjadi lebih terstruktur, mudah diakses, dan dapat
                        digunakan sebagai bahan evaluasi sekolah.
                    </p>

                    <div class="about-points">
                        <div class="about-point">
                            <div class="point-icon">
                                <i class="bi bi-check2-circle"></i>
                            </div>
                            <div>
                                <strong>Pengelolaan Terstruktur</strong>
                                <p>Data survei disusun berdasarkan kategori dan kebutuhan evaluasi.</p>
                            </div>
                        </div>

                        <div class="about-point">
                            <div class="point-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <strong>Melibatkan Warga Sekolah</strong>
                                <p>Memberikan ruang bagi siswa dan pihak sekolah untuk berpartisipasi.</p>
                            </div>
                        </div>

                        <div class="about-point">
                            <div class="point-icon">
                                <i class="bi bi-pie-chart"></i>
                            </div>
                            <div>
                                <strong>Mendukung Evaluasi</strong>
                                <p>Hasil survei dapat digunakan sebagai bahan pertimbangan perbaikan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TUJUAN -->
    <section class="purpose-section section-padding" id="tujuan">
        <div class="container-custom">
            <div class="text-center mb-5 reveal">
                <div class="section-label justify-content-center">Tujuan Kami</div>
                <h2 class="section-title">Mengapa SMAKNIS Dibuat?</h2>
                <p class="section-description mx-auto">
                    Menghadirkan proses evaluasi sekolah yang lebih terarah
                    melalui partisipasi dan pendapat siswa.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 reveal">
                    <div class="purpose-card">
                        <div class="purpose-number">01 / ASPIRASI</div>
                        <div class="purpose-icon"><i class="bi bi-megaphone"></i></div>
                        <h4>Menampung Pendapat</h4>
                        <p>
                            Menyediakan sarana bagi siswa untuk menyampaikan
                            saran, kritik, dan penilaian mengenai lingkungan sekolah.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 reveal">
                    <div class="purpose-card">
                        <div class="purpose-number">02 / EVALUASI</div>
                        <div class="purpose-icon"><i class="bi bi-clipboard-data"></i></div>
                        <h4>Mendukung Evaluasi</h4>
                        <p>
                            Membantu pihak sekolah memperoleh gambaran dari
                            pendapat siswa melalui data hasil survei.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 reveal">
                    <div class="purpose-card">
                        <div class="purpose-number">03 / KEMAJUAN</div>
                        <div class="purpose-icon"><i class="bi bi-buildings"></i></div>
                        <h4>Mendorong Perbaikan</h4>
                        <p>
                            Menjadi salah satu sarana pendukung untuk
                            meningkatkan kualitas pelayanan dan lingkungan sekolah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FITUR -->
    <section class="features-section section-padding" id="fitur">
        <div class="container-custom">
            <div class="text-center mb-5 reveal">
                <div class="section-label justify-content-center">Fitur Platform</div>
                <h2 class="section-title">Semua Lebih Terorganisir</h2>
                <p class="section-description mx-auto">
                    Fitur utama yang membantu pengelolaan survei sekolah
                    dalam satu sistem digital.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-person-lock"></i></div>
                        <h5>Login Berdasarkan Peran</h5>
                        <p>Akses sistem untuk admin, guru, dan siswa sesuai hak akses masing-masing.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-ui-checks"></i></div>
                        <h5>Manajemen Survei</h5>
                        <p>Pengelolaan judul, deskripsi, kategori, jadwal, dan status survei.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-card-checklist"></i></div>
                        <h5>Pengelolaan Pertanyaan</h5>
                        <p>Menyediakan pengaturan pertanyaan dan pilihan jawaban survei.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-pencil-square"></i></div>
                        <h5>Pengisian Survei</h5>
                        <p>Siswa dapat mengisi survei aktif melalui halaman yang tersedia.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-graph-up"></i></div>
                        <h5>Hasil dan Statistik</h5>
                        <p>Menyajikan hasil pengisian sebagai bahan pemantauan dan evaluasi.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 reveal">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-clock-history"></i></div>
                        <h5>Riwayat Pengisian</h5>
                        <p>Membantu siswa melihat survei yang pernah mereka isi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ALUR -->
    <section class="flow-section section-padding" id="alur">
        <div class="container-custom">
            <div class="text-center mb-5 reveal">
                <div class="section-label justify-content-center">Cara Kerja</div>
                <h2 class="section-title">Alur Penggunaan SMAKNIS</h2>
                <p class="section-description mx-auto">
                    Proses pengisian survei dirancang agar sederhana dan mudah dipahami.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-6 col-lg-3 reveal">
                    <div class="flow-item">
                        <div class="flow-number">01</div>
                        <h5>Masuk Sistem</h5>
                        <p>Pengguna masuk menggunakan akun yang telah disediakan.</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3 reveal">
                    <div class="flow-item">
                        <div class="flow-number">02</div>
                        <h5>Pilih Survei</h5>
                        <p>Siswa memilih survei aktif sesuai kategori yang tersedia.</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3 reveal">
                    <div class="flow-item">
                        <div class="flow-number">03</div>
                        <h5>Isi Pertanyaan</h5>
                        <p>Jawab pertanyaan survei sesuai pendapat dan pengalaman.</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3 reveal">
                    <div class="flow-item">
                        <div class="flow-number">04</div>
                        <h5>Kirim Jawaban</h5>
                        <p>Jawaban tersimpan dan dapat digunakan sebagai bahan evaluasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- QUOTE -->
    <section class="quote-section">
        <div class="container-custom">
            <div class="quote-content reveal">
                <i class="bi bi-quote"></i>
                <h2>
                    "Perubahan yang baik dimulai dari keberanian untuk
                    menyampaikan pendapat."
                </h2>
                <p>SMAKNIS — Suara Siswa, Perubahan Sekolah.</p>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq-section section-padding" id="faq">
        <div class="container-custom">
            <div class="row g-5">
                <div class="col-lg-4 reveal">
                    <div class="section-label">Pusat Informasi</div>
                    <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
                    <p class="section-description">
                        Informasi singkat mengenai penggunaan platform
                        survei digital SMAKNIS.
                    </p>
                </div>

                <div class="col-lg-8 reveal">
                    <div class="accordion" id="faqAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqOne">
                                    Apa itu SMAKNIS?
                                </button>
                            </h2>
                            <div id="faqOne" class="accordion-collapse collapse show"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    SMAKNIS adalah sistem survei digital sekolah
                                    yang digunakan untuk mengelola survei,
                                    mengumpulkan pendapat siswa, dan mendukung evaluasi sekolah.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqTwo">
                                    Siapa saja yang dapat menggunakan sistem ini?
                                </button>
                            </h2>
                            <div id="faqTwo" class="accordion-collapse collapse"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Sistem memiliki peran pengguna admin, guru,
                                    dan murid. Setiap peran mempunyai akses
                                    sesuai fungsi dan kewenangannya.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqThree">
                                    Bagaimana cara mengisi survei?
                                </button>
                            </h2>
                            <div id="faqThree" class="accordion-collapse collapse"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Masuk menggunakan akun siswa, buka daftar
                                    survei yang tersedia, pilih survei aktif,
                                    kemudian isi dan kirim jawaban.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqFour">
                                    Apakah survei dapat diisi berkali-kali?
                                </button>
                            </h2>
                            <div id="faqFour" class="accordion-collapse collapse"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Ketentuan pengisian mengikuti pengaturan
                                    masing-masing survei. Sistem dapat membatasi
                                    pengisian agar satu siswa tidak mengirim
                                    jawaban berulang untuk survei yang sama.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqFive">
                                    Untuk apa hasil survei digunakan?
                                </button>
                            </h2>
                            <div id="faqFive" class="accordion-collapse collapse"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Hasil survei dapat menjadi bahan pertimbangan
                                    pihak sekolah dalam mengevaluasi fasilitas,
                                    pembelajaran, pelayanan, dan kegiatan siswa.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container-custom">
            <div class="cta-box reveal">
                <h2>Saatnya Suaramu Menjadi Bagian dari Perubahan.</h2>
                <p>
                    Masuk ke portal SMAKNIS dan berpartisipasilah
                    dalam survei sekolah.
                </p>

                <a href="{{ url('/login') }}" class="btn-login">
                    Masuk ke Portal
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container-custom">
            <div class="row g-5">
                <div class="col-lg-5">
                    <a href="#" class="footer-brand">
                        <span class="brand-icon">
                            <i class="bi bi-bar-chart-line-fill"></i>
                        </span>
                        SMAKNIS
                    </a>

                    <p class="footer-description">
                        Platform survei digital sekolah yang membantu
                        menghubungkan pendapat siswa dengan proses evaluasi
                        dan pengembangan lingkungan pendidikan.
                    </p>

                    <div class="social-links mt-4">
                        <a href="#beranda" aria-label="Beranda"><i class="bi bi-house"></i></a>
                        <a href="#tentang" aria-label="Tentang"><i class="bi bi-info-circle"></i></a>
                        <a href="#faq" aria-label="Informasi"><i class="bi bi-question-circle"></i></a>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="footer-title">Navigasi</h6>
                    <div class="footer-links">
                        <a href="#beranda">Beranda</a>
                        <a href="#tentang">Tentang</a>
                        <a href="#tujuan">Tujuan</a>
                        <a href="#fitur">Fitur</a>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="footer-title">Informasi</h6>
                    <div class="footer-links">
                        <a href="#alur">Alur Survei</a>
                        <a href="#faq">FAQ</a>
                        <a href="{{ url('/login') }}">Login</a>
                    </div>
                </div>

                <div class="col-lg-3">
                    <h6 class="footer-title">Tentang Sistem</h6>
                    <div class="footer-links">
                        <a href="#tentang">Sistem Survei Sekolah</a>
                        <a href="#fitur">Fitur Platform</a>
                        <a href="#tujuan">Tujuan Pengembangan</a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} SMAKNIS. Seluruh hak cipta dilindungi.</span>
                <span>Dibangun untuk mendukung aspirasi siswa.</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Navbar saat halaman digulir
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 30);
        });

        // Animasi elemen ketika masuk layar
        const revealElements = document.querySelectorAll('.reveal');

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12
            });

            revealElements.forEach(element => observer.observe(element));
        } else {
            revealElements.forEach(element => element.classList.add('show'));
        }

        // Tutup menu mobile setelah link diklik
        document.querySelectorAll('.navbar .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                const menu = document.querySelector('#mainNavbar');
                const instance = bootstrap.Collapse.getInstance(menu);

                if (instance) {
                    instance.hide();
                }
            });
        });
    </script>

</body>
</html>