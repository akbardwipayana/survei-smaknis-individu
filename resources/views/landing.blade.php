<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#071426">
    <title>SMAKNIS | Sistem Informasi Survei Sekolah</title>
    <meta name="description" content="SMAKNIS merupakan platform digital untuk menyampaikan aspirasi, mengelola survei, dan mendukung evaluasi lingkungan sekolah.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #071426;
            --bg-soft: #0b1b30;
            --surface: #10233b;
            --surface-2: #142b47;
            --text: #f5f8ff;
            --muted: #a8b7cb;
            --blue: #4b9cff;
            --blue-deep: #1766c2;
            --line: rgba(255,255,255,.10);
            --shadow: 0 24px 70px rgba(0,0,0,.28);
            --radius: 22px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 90px; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }
        img { max-width: 100%; display: block; }
        .container { width: min(1180px, calc(100% - 48px)); margin: auto; }
        .section { padding: 105px 0; }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 10px;
            color: #82baff; font-size: 11px; font-weight: 800;
            letter-spacing: 2px; text-transform: uppercase; margin-bottom: 17px;
        }
        .eyebrow::before { content: ""; width: 25px; height: 2px; background: var(--blue); }
        .section-heading { max-width: 690px; margin-bottom: 45px; }
        .section-heading.center { text-align: center; margin-left: auto; margin-right: auto; }
        .section-heading.center .eyebrow { justify-content: center; }
        .section-heading h2 {
            font: 800 clamp(30px, 4vw, 46px)/1.18 'Manrope', sans-serif;
            letter-spacing: -1.8px;
        }
        .section-heading p { color: var(--muted); font-size: 14px; line-height: 1.9; margin-top: 17px; }

        /* NAVIGATION */
        .site-header { position: absolute; inset: 22px 0 auto; z-index: 50; }
        .navbar {
            min-height: 72px; display: flex; align-items: center; justify-content: space-between;
            gap: 25px; padding: 10px 17px 10px 22px;
            border: 1px solid rgba(255,255,255,.28); border-radius: 18px;
            background: rgba(12,25,42,.58); backdrop-filter: blur(22px);
            box-shadow: 0 12px 40px rgba(0,0,0,.12);
        }
        .brand { display: inline-flex; align-items: center; gap: 11px; flex-shrink: 0; }
        .brand-mark {
            width: 42px; height: 42px; display: grid; place-items: center;
            border-radius: 13px; color: white; font-size: 19px;
            background: linear-gradient(145deg,#69b2ff,#1765c0);
            box-shadow: 0 8px 22px rgba(38,126,220,.35);
        }
        .brand-name { font: 800 19px 'Manrope', sans-serif; letter-spacing: -.7px; color: white; }
        .brand-name span { color: #79baff; }
        .brand-caption { color: #c1ccda; font-size: 9px; letter-spacing: 1.3px; text-transform: uppercase; margin-top: 2px; }
        .nav-links { display: flex; align-items: center; gap: clamp(14px,2vw,28px); }
        .nav-links a { color: #e0e8f3; font-size: 12px; font-weight: 600; transition: .2s; }
        .nav-links a:hover { color: #83bdff; }
        .nav-actions { display: flex; align-items: center; gap: 9px; }
        .nav-login, .nav-register {
            min-height: 42px; padding: 0 17px; display: inline-flex; align-items: center; justify-content: center;
            gap: 8px; border-radius: 11px; font-size: 11px; font-weight: 800; transition: .25s;
        }
        .nav-login { color: white; border: 1px solid rgba(255,255,255,.24); background: rgba(255,255,255,.07); }
        .nav-register { color: #0b2543; background: #fff; }
        .nav-login:hover, .nav-register:hover { transform: translateY(-2px); }
        .menu-toggle {
            display: none; width: 42px; height: 42px; border: 1px solid var(--line);
            border-radius: 11px; background: rgba(255,255,255,.08); color: white; cursor: pointer;
        }

        /* HERO — INSPIRED BY THE REFERENCE IMAGE */
        .hero {
            min-height: 790px; position: relative; display: flex; align-items: center;
            padding: 145px 0 115px; overflow: hidden;
            background: radial-gradient(circle at 78% 28%, rgba(55,139,231,.25), transparent 34%), radial-gradient(circle at 12% 90%, rgba(16,91,166,.22), transparent 35%), linear-gradient(125deg, #061326 0%, #0b2441 52%, #102f53 100%);
        }
        .hero::before {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: radial-gradient(circle at 78% 30%, rgba(79,157,255,.22), transparent 32%);
        }
        .hero-inner { position: relative; z-index: 2; display: grid; grid-template-columns: 1.08fr .92fr; gap: 45px; align-items: center; }
        .hero-copy { max-width: 650px; }
        .hero-label {
            display: inline-flex; align-items: center; gap: 9px; padding: 10px 14px;
            color: #d6eaff; background: rgba(67,145,229,.16);
            border: 1px solid rgba(137,190,247,.35); border-radius: 40px;
            font-size: 10px; font-weight: 800; letter-spacing: 1.2px; margin-bottom: 25px;
            backdrop-filter: blur(12px);
        }
        .hero-label i { color: #8fc4ff; }
        .hero h1 {
            max-width: 680px; font: 800 clamp(43px,5.5vw,70px)/1.1 'Manrope',sans-serif;
            letter-spacing: -3.2px; color: #fff;
        }
        .hero h1 span { color: #8fc5ff; }
        .hero-description { max-width: 540px; margin-top: 22px; color: #e0e8f2; font-size: 14px; line-height: 1.95; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
        .btn-primary, .btn-secondary {
            min-height: 48px; display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 0 20px; border-radius: 12px; font-size: 12px; font-weight: 800; transition: .25s;
        }
        .btn-primary { color: white; background: linear-gradient(120deg,#3188ed,#1459a8); box-shadow: 0 10px 25px rgba(18,94,177,.35); }
        .btn-secondary { color: #fff; border: 1px solid rgba(255,255,255,.34); background: rgba(255,255,255,.09); backdrop-filter: blur(12px); }
        .btn-primary:hover, .btn-secondary:hover { transform: translateY(-3px); }
        .hero-trust { display: flex; align-items: center; gap: 10px; color: #d4dfed; font-size: 11px; margin-top: 24px; }
        .hero-trust i { color: #80c8a9; font-size: 15px; }

        .hero-visual { min-height: 420px; position: relative; }
        .visual-photo {
            position: absolute; top: 0; right: 5px; width: min(82%,390px); height: 370px;
            object-fit: contain; padding: 24px; background: rgba(255,255,255,.97);
            border: 5px solid rgba(255,255,255,.92); border-radius: 25px;
            box-shadow: 0 28px 70px rgba(0,0,0,.35);
        }
        .visual-glass {
            position: absolute; left: 0; bottom: 3px; width: 255px; padding: 20px;
            color: #10243b; background: rgba(255,255,255,.94); border: 1px solid rgba(255,255,255,.8);
            border-radius: 18px; box-shadow: 0 20px 55px rgba(0,0,0,.24); backdrop-filter: blur(16px);
        }
        .glass-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .glass-icon { width: 39px; height: 39px; display: grid; place-items: center; border-radius: 12px; color: #1767b9; background: #e8f3ff; font-size: 18px; }
        .glass-tag { color: #1d7a58; background: #e7f7ef; padding: 6px 9px; border-radius: 30px; font-size: 9px; font-weight: 800; }
        .visual-glass h3 { font: 800 16px 'Manrope',sans-serif; margin-top: 16px; }
        .visual-glass p { color: #64748b; font-size: 10px; line-height: 1.7; margin-top: 6px; }
        .visual-glass a { display: inline-flex; gap: 7px; align-items: center; color: #1767b9; font-size: 10px; font-weight: 800; margin-top: 13px; }
        .floating-stat {
            position: absolute; top: 22px; left: -10px; display: flex; align-items: center; gap: 11px;
            padding: 12px 16px; color: white; border: 1px solid rgba(255,255,255,.2);
            border-radius: 15px; background: rgba(10,29,50,.82); backdrop-filter: blur(14px);
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }
        .floating-stat i { color: #8dc3ff; font-size: 20px; }
        .floating-stat strong { display: block; font: 800 17px 'Manrope',sans-serif; }
        .floating-stat small { display: block; color: #bdcadd; font-size: 9px; margin-top: 2px; }

        .quickbar-wrap { position: absolute; z-index: 5; left: 0; right: 0; bottom: 30px; }
        .quickbar {
            display: grid; grid-template-columns: 1fr 1fr 1fr auto; align-items: center;
            padding: 12px 14px; border-radius: 18px; background: rgba(255,255,255,.96);
            color: #152b43; box-shadow: 0 18px 55px rgba(0,0,0,.22);
        }
        .quick-item { min-height: 48px; display: flex; align-items: center; gap: 12px; padding: 0 18px; border-right: 1px solid #e3e9f0; }
        .quick-item i { color: #377ebd; font-size: 17px; }
        .quick-item small { display: block; color: #7b8796; font-size: 9px; margin-bottom: 4px; }
        .quick-item strong { display: block; color: #1c3048; font-size: 11px; }
        .quick-search {
            width: 48px; height: 48px; display: grid; place-items: center; margin-left: 12px;
            border-radius: 50%; color: white; background: #1767b9; font-size: 18px; transition: .2s;
        }
        .quick-search:hover { background: #0d4d91; transform: scale(1.04); }

        /* TRUST STRIP */
        .trust-strip { background: #0b1b2e; border-bottom: 1px solid var(--line); }
        .trust-grid { display: grid; grid-template-columns: repeat(3,1fr); padding: 28px 0; }
        .trust-item { display: flex; align-items: center; justify-content: center; gap: 13px; border-right: 1px solid var(--line); }
        .trust-item:last-child { border: 0; }
        .trust-item i { color: #79b7ff; font-size: 23px; }
        .trust-item strong { display: block; font-size: 12px; }
        .trust-item span { display: block; color: var(--muted); font-size: 10px; margin-top: 4px; }

        /* ABOUT */
        .about-grid { display: grid; grid-template-columns: .9fr 1.1fr; gap: 70px; align-items: center; }
        .about-visual { position: relative; padding: 0 25px 25px 0; }
        .about-visual img { width: 100%; height: 560px; object-fit: contain; object-position: center; padding: 10px; background: #fff; border-radius: 22px; border: 1px solid var(--line); box-shadow: 0 24px 60px rgba(0,0,0,.22); }
        .about-visual::after { content: ""; position: absolute; inset: 18px 7px 7px 18px; border: 1px solid rgba(112,177,244,.55); border-radius: 22px; pointer-events: none; }
        .about-stamp { position: absolute; z-index: 2; right: 0; bottom: 0; padding: 17px 20px; border-radius: 15px; background: #fff; color: #17314f; box-shadow: var(--shadow); }
        .about-stamp strong { display: block; font: 800 20px 'Manrope',sans-serif; }
        .about-stamp span { color: #718096; font-size: 10px; }
        .about-copy p { color: var(--muted); font-size: 14px; line-height: 2; margin-top: 17px; }
        .check-list { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 25px; }
        .check-list span { display: flex; align-items: center; gap: 9px; font-size: 12px; font-weight: 700; }
        .check-list i { color: #59c49b; }

        /* CATEGORY */
        .category-section { background: #0b1b2e; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .category-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 17px; }
        .category-card {
            min-height: 205px; padding: 27px; border-radius: 18px; border: 1px solid var(--line);
            background: linear-gradient(145deg,#122944,#0d1d32); transition: .3s;
        }
        .category-card:hover { transform: translateY(-6px); border-color: rgba(105,174,255,.55); box-shadow: var(--shadow); }
        .category-card-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .category-icon { width: 46px; height: 46px; display: grid; place-items: center; color: #8dc3ff; background: rgba(64,143,224,.15); border-radius: 14px; font-size: 19px; }
        .category-number { color: #637b98; font: 800 12px 'Manrope',sans-serif; }
        .category-card h3 { font: 800 15px 'Manrope',sans-serif; }
        .category-card p { color: var(--muted); font-size: 12px; line-height: 1.8; margin-top: 9px; }

        /* FEATURES */
        .feature-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 17px; }
        .feature-card { padding: 27px; border: 1px solid var(--line); border-radius: 18px; background: var(--surface); transition: .3s; }
        .feature-card:hover { transform: translateY(-5px); background: var(--surface-2); border-color: rgba(105,174,255,.4); }
        .feature-icon { width: 48px; height: 48px; display: grid; place-items: center; color: #8dc3ff; background: rgba(64,143,224,.14); border-radius: 14px; font-size: 20px; margin-bottom: 20px; }
        .feature-card h3 { font: 800 15px 'Manrope',sans-serif; }
        .feature-card p { color: var(--muted); font-size: 12px; line-height: 1.85; margin-top: 9px; }

        /* PROCESS */
        .process-section { background: #0b1b2e; border-top: 1px solid var(--line); }
        .process-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 15px; }
        .process-card { padding: 25px; border-radius: 17px; border: 1px solid var(--line); background: #10243c; }
        .process-num { color: #76b5ff; font: 800 30px 'Manrope',sans-serif; margin-bottom: 20px; }
        .process-card h3 { font: 800 14px 'Manrope',sans-serif; }
        .process-card p { color: var(--muted); font-size: 11px; line-height: 1.8; margin-top: 9px; }

        /* INFORMATION */
        .info-banner {
            display: flex; align-items: center; justify-content: space-between; gap: 25px;
            padding: 38px; border: 1px solid rgba(117,179,255,.22); border-radius: 22px;
            background: radial-gradient(circle at 90% 20%,rgba(79,157,255,.22),transparent 30%),linear-gradient(120deg,#153f70,#0d2340);
            box-shadow: var(--shadow);
        }
        .info-banner h3 { font: 800 clamp(20px,3vw,28px)/1.35 'Manrope',sans-serif; }
        .info-banner p { color: #c5d5e8; font-size: 12px; line-height: 1.8; max-width: 680px; margin-top: 10px; }
        .info-banner-icon { width: 85px; height: 85px; flex-shrink: 0; display: grid; place-items: center; border-radius: 22px; color: #a9d1ff; background: rgba(255,255,255,.1); font-size: 36px; }
        .info-link { display: inline-flex; align-items: center; gap: 8px; margin-top: 17px; color: white; font-size: 11px; font-weight: 800; }
        .info-cards { display: grid; grid-template-columns: repeat(3,1fr); gap: 17px; margin-top: 20px; }
        .info-card { padding: 24px; border: 1px solid var(--line); border-radius: 17px; background: var(--surface); }
        .info-card i { color: #80baff; font-size: 22px; }
        .info-card h3 { font: 800 14px 'Manrope',sans-serif; margin-top: 17px; }
        .info-card p { color: var(--muted); font-size: 11px; line-height: 1.8; margin-top: 8px; }

        /* FAQ */
        .faq-list { max-width: 850px; margin: auto; display: grid; gap: 11px; }
        .faq-item { overflow: hidden; border: 1px solid var(--line); border-radius: 14px; background: var(--surface); }
        .faq-question { width: 100%; display: flex; justify-content: space-between; align-items: center; gap: 15px; padding: 19px 21px; border: 0; color: white; background: transparent; text-align: left; font-size: 13px; font-weight: 700; cursor: pointer; }
        .faq-question i { color: #80baff; transition: .25s; }
        .faq-answer { display: none; padding: 0 21px 20px; color: var(--muted); font-size: 12px; line-height: 1.9; }
        .faq-item.open .faq-answer { display: block; }
        .faq-item.open .faq-question i { transform: rotate(180deg); }

        /* CTA + FOOTER */
        .cta-section { padding: 10px 0 100px; }
        .cta-box {
            position: relative; overflow: hidden; padding: 65px 30px; text-align: center;
            border-radius: 24px; border: 1px solid rgba(128,185,247,.25);
            background: radial-gradient(circle at 80% 10%,rgba(103,174,255,.24),transparent 28%),linear-gradient(125deg,#174b83,#102d50 60%,#0b1d33);
        }
        .cta-box h2 { position: relative; z-index: 1; font: 800 clamp(27px,4vw,42px)/1.2 'Manrope',sans-serif; }
        .cta-box p { position: relative; z-index: 1; color: #c8d8eb; font-size: 13px; margin: 14px 0 25px; }
        .cta-box .btn-primary { position: relative; z-index: 1; color: #173657; background: white; box-shadow: none; }
        footer { padding: 65px 0 25px; background: #050d18; border-top: 1px solid var(--line); }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 35px; }
        .footer-about p { max-width: 310px; color: #8fa1b8; font-size: 12px; line-height: 1.9; margin-top: 15px; }
        .footer-title { font: 800 13px 'Manrope',sans-serif; margin-bottom: 17px; }
        .footer-links { display: grid; gap: 12px; }
        .footer-links a { color: #94a5ba; font-size: 11px; transition: .2s; }
        .footer-links a:hover { color: #8bc1ff; transform: translateX(3px); }
        .footer-bottom { display: flex; justify-content: space-between; gap: 15px; flex-wrap: wrap; border-top: 1px solid var(--line); margin-top: 45px; padding-top: 22px; color: #73869e; font-size: 10px; }

        .reveal { opacity: 0; transform: translateY(22px); transition: opacity .65s ease,transform .65s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }


        /* POLISHED BUTTON SYSTEM */
        .btn-primary, .btn-secondary, .nav-login, .nav-register, .quick-search, .info-link {
            position: relative; isolation: isolate; overflow: hidden;
        }
        .btn-primary, .btn-secondary, .nav-login, .nav-register {
            box-shadow: 0 8px 22px rgba(0,0,0,.16);
            letter-spacing: .15px;
        }
        .btn-primary {
            border: 1px solid rgba(150,204,255,.35);
            background: linear-gradient(135deg,#53a8ff 0%,#2478d0 48%,#14549b 100%);
        }
        .btn-primary::before, .nav-register::before {
            content: ""; position: absolute; z-index: -1; inset: 0;
            background: linear-gradient(110deg,transparent 20%,rgba(255,255,255,.28) 48%,transparent 75%);
            transform: translateX(-130%); transition: transform .55s ease;
        }
        .btn-primary:hover::before, .nav-register:hover::before { transform: translateX(130%); }
        .btn-secondary {
            border: 1px solid rgba(255,255,255,.36);
            background: linear-gradient(135deg,rgba(255,255,255,.16),rgba(255,255,255,.055));
        }
        .nav-login { border-color: rgba(255,255,255,.24); }
        .nav-register {
            color: #08213d; border: 1px solid rgba(255,255,255,.8);
            background: linear-gradient(135deg,#fff,#dceeff);
        }
        .quick-search {
            box-shadow: 0 8px 20px rgba(23,103,185,.32);
            background: linear-gradient(145deg,#3994ee,#10569e);
        }
        .info-link { transition: gap .2s ease,color .2s ease; }
        .info-link:hover { gap: 13px; color: #a8d2ff; }
        a:focus-visible, button:focus-visible {
            outline: 3px solid #91c7ff; outline-offset: 4px;
        }
        .category-card, .feature-card, .info-card, .process-card {
            box-shadow: 0 10px 30px rgba(0,0,0,.10);
        }
        .category-card:hover, .feature-card:hover {
            box-shadow: 0 20px 45px rgba(0,0,0,.23);
        }

        /* PENYEMPURNAAN KATEGORI, FITUR, ALUR, DAN TOMBOL */
        .category-section { background: linear-gradient(180deg,#0b1b2e 0%,#0e223a 100%); }
        .category-grid, .feature-grid { gap: 20px; }
        .category-card { position: relative; min-height: 220px; padding: 29px; overflow: hidden; border-radius: 21px; background: linear-gradient(145deg,rgba(25,53,84,.98),rgba(13,31,52,.98)); border-color: rgba(137,187,243,.15); }
        .category-card::after { content: ""; position: absolute; width: 145px; height: 145px; right: -65px; bottom: -75px; border-radius: 50%; background: rgba(69,151,239,.10); transition: .35s; }
        .category-card:hover::after { transform: scale(1.35); background: rgba(69,151,239,.16); }
        .category-card:hover { transform: translateY(-7px); border-color: rgba(105,174,255,.62); box-shadow: 0 22px 48px rgba(0,0,0,.25); }
        .category-icon, .feature-icon { border: 1px solid rgba(123,185,255,.16); box-shadow: inset 0 1px 0 rgba(255,255,255,.08); }
        .category-number { padding: 7px 10px; border: 1px solid rgba(128,185,247,.15); border-radius: 30px; color: #9fcaff; background: rgba(69,151,239,.10); }
        .category-card h3, .feature-card h3, .process-card h3, .info-card h3 { letter-spacing: -.2px; }
        .feature-card { min-height: 205px; padding: 28px; border-radius: 21px; background: linear-gradient(145deg,#142b47,#10223a); border-color: rgba(137,187,243,.14); }
        .feature-card:hover { transform: translateY(-7px); background: linear-gradient(145deg,#19395e,#122944); box-shadow: 0 22px 48px rgba(0,0,0,.24); }
        .feature-icon { margin-bottom: 22px; }
        .process-section { background: linear-gradient(180deg,#0b1b2e,#0e223a); }
        .process-grid { gap: 18px; }
        .process-card { position: relative; min-height: 190px; padding: 27px; border-radius: 20px; background: linear-gradient(145deg,#142d4a,#10223a); transition: .3s; }
        .process-card:hover { transform: translateY(-6px); border-color: rgba(105,174,255,.55); box-shadow: 0 20px 42px rgba(0,0,0,.22); }
        .process-num { display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; margin-bottom: 22px; border-radius: 15px; color: #b8d9ff; background: linear-gradient(145deg,rgba(70,153,239,.24),rgba(32,99,166,.13)); border: 1px solid rgba(128,185,247,.18); font-size: 22px; }
        .section-action { display: flex; justify-content: center; margin-top: 34px; }
        .section-button { min-height: 46px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 0 21px; border: 1px solid rgba(116,181,249,.36); border-radius: 12px; color: #eaf4ff; background: linear-gradient(135deg,#287fd5,#14549b); box-shadow: 0 10px 24px rgba(16,86,157,.25); font-size: 12px; font-weight: 800; transition: .25s; }
        .section-button:hover { transform: translateY(-3px); color: #fff; box-shadow: 0 15px 30px rgba(16,86,157,.34); }
        .info-banner { padding: 43px; border-radius: 24px; background: radial-gradient(circle at 88% 18%,rgba(94,169,255,.25),transparent 30%),linear-gradient(120deg,#174b83,#102d50 65%,#0b1d33); }
        .info-banner h3 { color: #fff; }
        .info-banner .eyebrow { color: #b8d9ff; }
        .info-cards { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 20px; margin-top: 22px; }
        .info-card { position: relative; min-height: 220px; padding: 28px; border-radius: 21px; background: linear-gradient(145deg,#142b47,#10223a); transition: .3s; }
        .info-card:hover { transform: translateY(-5px); border-color: rgba(105,174,255,.48); box-shadow: 0 18px 38px rgba(0,0,0,.22); }
        .info-card-icon { width: 48px; height: 48px; display: grid; place-items: center; border-radius: 15px; color: #9bcaff; background: rgba(64,143,224,.15); border: 1px solid rgba(123,185,255,.16); font-size: 21px; }
        .info-card h3 { margin-top: 19px; }
        .info-card-link { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; margin-top: 19px; padding: 0 14px; border: 1px solid rgba(123,185,255,.28); border-radius: 10px; color: #dceeff; background: rgba(57,139,220,.14); font-size: 11px; font-weight: 800; transition: .22s; }
        .info-card-link:hover { color: #fff; background: rgba(57,139,220,.28); border-color: rgba(123,185,255,.55); transform: translateY(-2px); }
        .cta-box { padding: 76px 34px; border-radius: 28px; background: radial-gradient(circle at 12% 10%,rgba(83,164,255,.24),transparent 28%),radial-gradient(circle at 90% 85%,rgba(35,113,199,.28),transparent 30%),linear-gradient(125deg,#123d6c,#0d2747 58%,#081a30); box-shadow: 0 25px 65px rgba(0,0,0,.25); }
        .cta-box::before, .cta-box::after { content: ""; position: absolute; border: 1px solid rgba(145,198,255,.12); border-radius: 50%; pointer-events: none; }
        .cta-box::before { width: 330px; height: 330px; top: -210px; left: -95px; }
        .cta-box::after { width: 420px; height: 420px; right: -160px; bottom: -300px; }
        .cta-box h2 { color: #fff; text-shadow: 0 3px 18px rgba(0,0,0,.22); }
        .cta-box p { max-width: 680px; margin-left: auto; margin-right: auto; color: #d7e7f8; line-height: 1.8; }
        .cta-box .btn-primary { min-height: 50px; padding: 0 25px; color: #12365b; background: linear-gradient(135deg,#fff,#dceeff); border: 1px solid rgba(255,255,255,.8); box-shadow: 0 12px 28px rgba(0,0,0,.2); }
        .cta-box .btn-primary:hover { color: #0c2c4e; box-shadow: 0 16px 32px rgba(0,0,0,.26); }
        /* MODE TERANG UNTUK BAGIAN KONTEN, SESUAI IDENTITAS BIRU-PUTIH */
        .category-section, .process-section { background: linear-gradient(180deg,#edf5ff 0%,#e8f1fc 100%); border-color: #d8e6f5; }
        .category-section .section-heading h2, .feature-grid + .section-action ~ * h2, .process-section .section-heading h2 { color: #173653; }
        .category-section .section-heading p, .process-section .section-heading p { color: #687b90; }
        .category-section .eyebrow, .process-section .eyebrow { color: #6ba9e9; }
        .category-card, .feature-card, .process-card, .info-card { color: #173653; background: linear-gradient(145deg,#fff,#f9fcff); border: 1px solid #dce8f4; box-shadow: 0 12px 30px rgba(36,77,119,.09); }
        .category-card:hover, .feature-card:hover, .process-card:hover, .info-card:hover { background: #fff; border-color: #a9cef4; box-shadow: 0 20px 42px rgba(36,77,119,.14); }
        .category-card h3, .feature-card h3, .process-card h3, .info-card h3 { color: #173653; }
        .category-card p, .feature-card p, .process-card p, .info-card p { color: #718195; }
        .category-number { color: #64809d; background: #edf5ff; border-color: #e1edf9; }
        .category-icon, .feature-icon, .info-card-icon { color: #78b2ec; background: #eaf4ff; border-color: #deebf8; box-shadow: none; }
        .process-num { color: #70aceb; background: #eaf4ff; border-color: #dceafb; }
        .info-cards { grid-template-columns: repeat(2,minmax(0,1fr)); }
        .info-card-link { color: #246db5; background: #eef6ff; border-color: #d7e8fa; }
        .info-card-link:hover { color: #fff; background: #2679c9; border-color: #2679c9; }
        footer { background: #e8f1fb; border-top: 1px solid #d4e2f1; }
        .footer-about p, .footer-links a { color: #6d8094; }
        .footer-title { color: #173653; }
        .footer-bottom { color: #8292a4; border-color: #d4e2f1; }
        footer .brand-name { color: #173653; }
        .brand-caption { display: none; }
        @media (max-width: 600px) {
            .category-grid, .feature-grid, .info-cards { grid-template-columns: 1fr; }
            .category-card, .feature-card, .process-card, .info-card { min-height: 0; }
            .info-banner { padding: 27px; }
            .cta-box { padding: 52px 22px; }
        }

        @media (max-width: 1050px) {
            .nav-links { gap: 13px; }
            .nav-links a { font-size: 11px; }
            .hero-inner { gap: 20px; }
            .hero-visual { transform: scale(.94); transform-origin: center right; }
        }
        @media (max-width: 850px) {
            .site-header { top: 12px; }
            .navbar { min-height: 65px; }
            .menu-toggle { display: grid; place-items: center; }
            .nav-links {
                display: none; position: absolute; top: calc(100% + 9px); left: 0; right: 0;
                padding: 16px; border: 1px solid var(--line); border-radius: 15px;
                background: rgba(8,23,40,.97); backdrop-filter: blur(20px);
                align-items: stretch; flex-direction: column; gap: 0;
            }
            .nav-links.open { display: flex; }
            .nav-links a { padding: 12px 8px; }
            .nav-actions .nav-login, .nav-actions .nav-register { display: none; }
            .hero { min-height: auto; padding: 135px 0 125px; }
            .hero-inner { grid-template-columns: 1fr; }
            .hero-copy { max-width: 720px; }
            .hero-visual { width: min(570px,100%); margin: 15px auto 0; transform: none; }
            .quickbar { grid-template-columns: 1fr 1fr 1fr auto; }
            .about-grid { grid-template-columns: 1fr; gap: 45px; }
            .about-visual { max-width: 580px; }
            .process-grid { grid-template-columns: repeat(2,1fr); }
            .footer-grid { grid-template-columns: 1.4fr 1fr 1fr; }
            .footer-grid > :last-child { display: none; }
        }
        @media (max-width: 600px) {
            .container { width: min(100% - 30px,1180px); }
            .section { padding: 75px 0; }
            .hero { padding: 120px 0 190px; }
            .hero h1 { font-size: clamp(39px,11vw,56px); letter-spacing: -2.3px; }
            .hero-description { font-size: 13px; }
            .hero-visual { min-height: 350px; margin-top: 5px; }
            .visual-photo { width: 83%; height: 300px; right: 0; padding: 18px; }
            .visual-glass { width: 220px; padding: 16px; }
            .floating-stat { left: -4px; top: 12px; padding: 10px 12px; }
            .quickbar-wrap { bottom: 15px; }
            .quickbar { grid-template-columns: 1fr 1fr auto; padding: 9px; gap: 4px; }
            .quick-item { min-height: 44px; padding: 0 7px; gap: 7px; }
            .quick-item:nth-child(3) { display: none; }
            .quick-item i { font-size: 15px; }
            .quick-item small { font-size: 8px; }
            .quick-item strong { font-size: 9px; }
            .quick-search { width: 42px; height: 42px; margin-left: 3px; }
            .trust-grid { grid-template-columns: 1fr; gap: 20px; padding: 24px 0; }
            .trust-item { justify-content: flex-start; border: 0; padding-left: 15%; }
            .about-visual img { height: 470px; }
            .check-list { grid-template-columns: 1fr; }
            .category-grid, .feature-grid, .info-cards { grid-template-columns: 1fr; }
            .category-card { min-height: 0; }
            .process-grid { grid-template-columns: 1fr; }
            .info-banner { padding: 27px; }
            .info-banner-icon { display: none; }
            .cta-box { padding: 48px 22px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 30px 20px; }
            .footer-about { grid-column: 1/-1; }
            .footer-grid > :last-child { display: block; }
            .footer-bottom { text-align: center; justify-content: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            *,*::before,*::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
            .reveal { opacity: 1; transform: none; }
        }

        /* THEME SWITCH */
.theme-toggle {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 11px;
    color: #fff;
    background: rgba(255,255,255,.09);
    cursor: pointer;
    font-size: 17px;
    transition: .25s;
}

.theme-toggle:hover {
    transform: translateY(-2px);
    background: rgba(75,156,255,.25);
}

body.light-mode {
    background: #f5f8fd;
    color: #173653;
}

body.light-mode .site-header .navbar {
    background: rgba(255,255,255,.94);
    border-color: #dce7f3;
}

body.light-mode .brand-name {
    color: #173653;
}

body.light-mode .nav-links a {
    color: #294967;
}

body.light-mode .theme-toggle {
    color: #1767b9;
    background: #eaf4ff;
    border-color: #d7e7f7;
}

body.light-mode .hero {
    background:
        radial-gradient(circle at 78% 28%,rgba(55,139,231,.16),transparent 34%),
        linear-gradient(125deg,#edf6ff,#dcecff 55%,#c9e1fa);
}

body.light-mode .hero h1,
body.light-mode .hero-description,
body.light-mode .hero-trust {
    color: #173653;
}

body.light-mode .hero h1 span {
    color: #2679c9;
}

body.light-mode .hero-label {
    color: #1767b9;
    background: #e4f1ff;
}

body.light-mode .btn-secondary {
    color: #1767b9;
    border-color: #9fc5ec;
    background: rgba(255,255,255,.7);
}

body.light-mode .trust-strip {
    background: #fff;
}

body.light-mode .trust-item strong {
    color: #173653;
}

body.light-mode .section-heading h2 {
    color: #173653;
}

body.light-mode .section-heading p,
body.light-mode .about-copy p {
    color: #718195;
}

body.light-mode .faq-item {
    background: #fff;
}

body.light-mode .faq-question {
    color: #173653;
}

body.light-mode footer {
    background: #e8f1fb;
}

body.light-mode .nav-links {
    background: #fff;
}

body.light-mode .nav-links a {
    color: #173653;
}

body.light-mode .nav-register {
    color: #08213d;
}

@media(max-width:850px) {
    .theme-toggle {
        width: 38px;
        height: 38px;
    }
}

/* Samakan tampilan tombol Masuk dan Registrasi */
.nav-login,
.nav-register {
    color: #0b2543 !important;
    background: #ffffff !important;
    border: 1px solid rgba(11, 37, 67, 0.12) !important;
    border-radius: 14px !important;
    padding: 12px 20px !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    transition: all .25s ease;
}

.nav-login:hover,
.nav-register:hover {
    background: #eaf3ff !important;
    color: #0b2543 !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(11, 37, 67, .12);
}
    </style>
</head>
<body>

<header class="site-header">
    <div class="container">
        
<nav class="navbar" aria-label="Navigasi utama">
    <a href="{{ url('/') }}" class="brand">
        <span class="brand-mark">
            <i class="bi bi-mortarboard-fill"></i>
        </span>
        <span class="brand-name">SMAK<span>NIS</span></span>
    </a>

    <div class="nav-links" id="navLinks">
        <a href="#beranda">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#kategori">Kategori</a>
        <a href="#fitur">Fitur</a>
        <a href="#cara-kerja">Cara Kerja</a>
        <a href="#informasi">Informasi</a>
        <a href="{{ route('bantuan') }}">Bantuan</a>
    </div>

    <div class="nav-actions">
        <button class="theme-toggle" id="themeToggle"
                type="button"
                aria-label="Ganti mode tampilan"
                title="Ganti mode tampilan">
            <i class="bi bi-sun-fill"></i>
        </button>

        <a href="{{ url('/login') }}" class="nav-login">
            Masuk
        </a>

        <a href="{{ url('/register') }}" class="nav-register">
            <i class="bi bi-person-plus"></i>
            Registrasi
        </a>

        <button class="menu-toggle" id="menuToggle"
                type="button"
                aria-label="Buka menu"
                aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>
    </div>
</nav>

    </div>
</header>

<main>
    <section class="hero" id="beranda">
        <div class="container hero-inner">
            <div class="hero-copy">
                <div class="hero-label"><i class="bi bi-stars"></i> SISTEM INFORMASI SURVEI SMAKNIS</div>
                <h1>Suara Siswa,<br><span>Perubahan Sekolah.</span></h1>
                <p class="hero-description">
                    Setiap pendapat memiliki arti. SMAKNIS menjadi ruang digital bagi siswa
                    untuk menyampaikan aspirasi, mengisi survei, dan ikut membangun lingkungan
                    sekolah yang lebih baik secara mudah dan terstruktur.
                </p>
                <div class="hero-actions">
                    <a href="{{ url('/login') }}" class="btn-primary">Mulai Mengisi Survei <i class="bi bi-arrow-right"></i></a>
                    <a href="#tentang" class="btn-secondary"><i class="bi bi-play-circle"></i> Kenali SMAKNIS</a>
                </div>
                <div class="hero-trust"><i class="bi bi-shield-check"></i> Akses sistem sesuai akun dan hak pengguna.</div>
            </div>

            <div class="hero-visual" aria-label="Ilustrasi layanan SMAKNIS">
                <img class="visual-photo"
                     src="{{ asset('images/logo-smaknis.png') }}"
                     alt="Logo resmi SMK Nurul Islam Cianjur">
                <div class="floating-stat">
                    <i class="bi bi-chat-square-heart"></i>
                    <span><strong>Suara Siswa</strong><small>Didengar dan diperhatikan</small></span>
                </div>
                <div class="visual-glass">
                    <div class="glass-top">
                        <span class="glass-icon"><i class="bi bi-clipboard2-check"></i></span>
                        <span class="glass-tag">PLATFORM DIGITAL</span>
                    </div>
                    <h3>Aspirasi untuk Sekolah</h3>
                    <p>Sampaikan pendapat melalui survei yang tersedia dengan proses yang praktis.</p>
                    <a href="{{ url('/login') }}">Jelajahi survei <i class="bi bi-arrow-up-right"></i></a>
                </div>
            </div>
        </div>

        <div class="quickbar-wrap">
            <div class="container">
                <div class="quickbar">
                    <div class="quick-item">
                        <i class="bi bi-grid-1x2"></i>
                        <span><small>Ruang survei</small><strong>Beragam kategori</strong></span>
                    </div>
                    <div class="quick-item">
                        <i class="bi bi-person-check"></i>
                        <span><small>Akses pengguna</small><strong>Sesuai akun</strong></span>
                    </div>
                    <div class="quick-item">
                        <i class="bi bi-bar-chart-line"></i>
                        <span><small>Evaluasi</small><strong>Lebih terstruktur</strong></span>
                    </div>
                    <a href="{{ url('/login') }}" class="quick-search" aria-label="Masuk ke sistem"><i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="trust-strip">
        <div class="container trust-grid">
            <div class="trust-item"><i class="bi bi-megaphone"></i><span><strong>Suara Siswa</strong><span>Wadah aspirasi dan masukan</span></span></div>
            <div class="trust-item"><i class="bi bi-clipboard-data"></i><span><strong>Survei Terarah</strong><span>Pengumpulan tanggapan terstruktur</span></span></div>
            <div class="trust-item"><i class="bi bi-graph-up-arrow"></i><span><strong>Evaluasi Sekolah</strong><span>Mendukung perbaikan berkelanjutan</span></span></div>
        </div>
    </section>

    <section class="section" id="tentang">
        <div class="container about-grid">
            <div class="about-visual reveal">
                <img src="{{ asset('images/survei-smaknis-2026.png') }}" alt="Poster Survei SMAKNIS 2026">
                <div class="about-stamp"><strong>SMAKNIS</strong><span>Suara untuk kemajuan sekolah</span></div>
            </div>
            <div class="about-copy reveal">
                <div class="eyebrow">Tentang SMAKNIS</div>
                <div class="section-heading" style="margin-bottom:0">
                    <h2>Ruang digital untuk mendengar dan berkembang bersama.</h2>
                </div>
                <p>
                    SMAKNIS merupakan Sistem Informasi Survei Sekolah yang membantu proses
                    penyampaian aspirasi dan evaluasi lingkungan pendidikan. Melalui satu
                    platform, siswa dapat memberikan tanggapan terhadap berbagai aspek sekolah.
                </p>
                <p>
                    Data tanggapan yang terkumpul dapat menjadi bahan pertimbangan sekolah
                    dalam memahami kebutuhan serta menentukan langkah perbaikan.
                </p>
                <div class="check-list">
                    <span><i class="bi bi-check-circle-fill"></i> Mudah digunakan</span>
                    <span><i class="bi bi-check-circle-fill"></i> Terstruktur</span>
                    <span><i class="bi bi-check-circle-fill"></i> Berbasis akun</span>
                    <span><i class="bi bi-check-circle-fill"></i> Mendukung evaluasi</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section category-section" id="kategori">
        <div class="container">
            <div class="section-heading center reveal">
                <div class="eyebrow">Kategori Survei</div>
                <h2>Berbagai hal di sekolah, satu ruang untuk menyampaikan pendapat.</h2>
                <p>Survei dapat mencakup berbagai aspek kehidupan sekolah agar masukan lebih terarah dan mudah dipahami.</p>
            </div>
            <div class="category-grid">
                <article class="category-card reveal">
                    <div class="category-card-top"><span class="category-icon"><i class="bi bi-building"></i></span><span class="category-number">01</span></div>
                    <h3>Fasilitas Sekolah</h3>
                    <p>Penilaian terhadap ruang kelas, kebersihan, sarana belajar, dan fasilitas pendukung.</p>
                </article>
                <article class="category-card reveal">
                    <div class="category-card-top"><span class="category-icon"><i class="bi bi-journal-bookmark"></i></span><span class="category-number">02</span></div>
                    <h3>Pembelajaran</h3>
                    <p>Masukan mengenai proses belajar mengajar, materi, dan pengalaman pembelajaran.</p>
                </article>
                <article class="category-card reveal">
                    <div class="category-card-top"><span class="category-icon"><i class="bi bi-headset"></i></span><span class="category-number">03</span></div>
                    <h3>Pelayanan Sekolah</h3>
                    <p>Tanggapan terhadap layanan administrasi dan pelayanan untuk warga sekolah.</p>
                </article>
                <article class="category-card reveal">
                    <div class="category-card-top"><span class="category-icon"><i class="bi bi-people"></i></span><span class="category-number">04</span></div>
                    <h3>Kegiatan Siswa</h3>
                    <p>Pendapat mengenai kegiatan, organisasi, ekstrakurikuler, dan aktivitas siswa.</p>
                </article>
                <article class="category-card reveal">
                    <div class="category-card-top"><span class="category-icon"><i class="bi bi-heart"></i></span><span class="category-number">05</span></div>
                    <h3>Kepuasan Siswa</h3>
                    <p>Gambaran pengalaman dan tingkat kepuasan siswa terhadap lingkungan sekolah.</p>
                </article>
                <article class="category-card reveal">
                    <div class="category-card-top"><span class="category-icon"><i class="bi bi-chat-square-text"></i></span><span class="category-number">06</span></div>
                    <h3>Aspirasi & Masukan</h3>
                    <p>Ruang untuk menyampaikan saran, ide, dan hal yang perlu menjadi perhatian bersama.</p>
                </article>
            </div>
            <div class="section-action reveal">
                <a href="{{ url('/login') }}" class="section-button">Lihat Survei Tersedia <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </section>

    <section class="section" id="fitur">
        <div class="container">
            <div class="section-heading reveal">
                <div class="eyebrow">Fitur Platform</div>
                <h2>Dirancang agar proses survei lebih praktis dan tertata.</h2>
                <p>Fitur SMAKNIS mendukung alur pengelolaan survei dari penyusunan pertanyaan hingga pengolahan tanggapan.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card reveal"><span class="feature-icon"><i class="bi bi-ui-checks-grid"></i></span><h3>Pengisian Survei</h3><p>Siswa dapat melihat survei yang tersedia dan mengirimkan tanggapan melalui sistem.</p></article>
                <article class="feature-card reveal"><span class="feature-icon"><i class="bi bi-pencil-square"></i></span><h3>Pengelolaan Pertanyaan</h3><p>Pengelola dapat menyusun pertanyaan sesuai kebutuhan dan kategori survei.</p></article>
                <article class="feature-card reveal"><span class="feature-icon"><i class="bi bi-bar-chart-line"></i></span><h3>Hasil dan Rekap</h3><p>Tanggapan yang masuk dapat ditinjau sebagai bahan evaluasi sekolah.</p></article>
                <article class="feature-card reveal"><span class="feature-icon"><i class="bi bi-person-lock"></i></span><h3>Hak Akses Pengguna</h3><p>Akses sistem disesuaikan dengan peran pengguna yang telah ditentukan.</p></article>
                <article class="feature-card reveal"><span class="feature-icon"><i class="bi bi-clock-history"></i></span><h3>Riwayat Pengisian</h3><p>Pengguna dapat meninjau survei yang pernah diikuti melalui akun masing-masing.</p></article>
                <article class="feature-card reveal"><span class="feature-icon"><i class="bi bi-phone"></i></span><h3>Responsif</h3><p>Tampilan dirancang agar nyaman digunakan melalui komputer maupun perangkat seluler.</p></article>
            </div>
            <div class="section-action reveal">
                <a href="{{ url('/login') }}" class="section-button">Jelajahi Fitur SMAKNIS <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </section>

    <section class="section process-section" id="cara-kerja">
        <div class="container">
            <div class="section-heading center reveal">
                <div class="eyebrow">Cara Kerja</div>
                <h2>Mulai berpartisipasi dalam empat langkah sederhana.</h2>
                <p>Ikuti alur penggunaan SMAKNIS untuk mengakses dan mengisi survei sekolah.</p>
            </div>
            <div class="process-grid">
                <article class="process-card reveal"><div class="process-num">01</div><h3>Masuk ke Akun</h3><p>Gunakan akun yang telah terdaftar untuk mengakses sistem SMAKNIS.</p></article>
                <article class="process-card reveal"><div class="process-num">02</div><h3>Pilih Survei</h3><p>Lihat daftar survei yang tersedia dan pilih topik yang ingin diikuti.</p></article>
                <article class="process-card reveal"><div class="process-num">03</div><h3>Isi Tanggapan</h3><p>Baca setiap pertanyaan dan berikan jawaban sesuai pengalaman serta pendapat.</p></article>
                <article class="process-card reveal"><div class="process-num">04</div><h3>Kirim Jawaban</h3><p>Kirim tanggapan dan tunggu hingga sistem menyimpan pengisian survei.</p></article>
            </div>
            <div class="section-action reveal">
                <a href="{{ url('/login') }}" class="section-button">Mulai Sekarang <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section class="section" id="informasi">
        <div class="container">
            <div class="info-banner reveal">
                <div>
                    <div class="eyebrow">Pusat Informasi</div>
                    <h3>Butuh bantuan saat menggunakan SMAKNIS?</h3>
                    <p>Temukan informasi penggunaan sistem, panduan pengisian survei, dan bantuan apabila mengalami kendala.</p>
                    <a href="{{ route('bantuan') }}" class="info-link">Kunjungi halaman bantuan <i class="bi bi-arrow-up-right"></i></a>
                </div>
                <div class="info-banner-icon"><i class="bi bi-life-preserver"></i></div>
            </div>
            <div class="info-cards">
                <article class="info-card reveal">
                    <span class="info-card-icon"><i class="bi bi-life-preserver"></i></span>
                    <h3>Bantuan Pengguna</h3>
                    <p>Akses pusat bantuan untuk memperoleh informasi dan solusi saat menggunakan SMAKNIS.</p>
                    <a href="{{ route('bantuan') }}" class="info-card-link">Buka Pusat Bantuan</a>
                </article>
                <article class="info-card reveal">
                    <span class="info-card-icon"><i class="bi bi-chat-square-heart"></i></span>
                    <h3>Saran & Sarana</h3>
                    <p>Sampaikan masukan mengenai fasilitas, layanan, dan kebutuhan lingkungan sekolah.</p>
                    <a href="{{ url('/saran-sarana') }}" class="info-card-link">Sampaikan Masukan</a>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="saran-sarana">
    <div class="container">

        <div class="section-heading center reveal">
            <div class="eyebrow">Saran & Sarana</div>
            <h2>Wujudkan sekolah yang lebih baik bersama SMAKNIS.</h2>
            <p>
                Sampaikan aspirasi, kritik, dan saran mengenai fasilitas
                maupun lingkungan sekolah melalui platform SMAKNIS.
            </p>
        </div>

        <div class="category-grid">

            <article class="category-card reveal">
                <div class="category-card-top">
                    <span class="category-icon">
                        <i class="bi bi-building"></i>
                    </span>
                    <span class="category-number">01</span>
                </div>
                <h3>Saran Fasilitas</h3>
                <p>
                    Berikan masukan mengenai ruang kelas, toilet,
                    perpustakaan, dan fasilitas sekolah lainnya.
                </p>
            </article>

            <article class="category-card reveal">
                <div class="category-card-top">
                    <span class="category-icon">
                        <i class="bi bi-chat-square-heart"></i>
                    </span>
                    <span class="category-number">02</span>
                </div>
                <h3>Aspirasi Siswa</h3>
                <p>
                    Sampaikan ide dan pendapat untuk meningkatkan
                    kenyamanan serta kualitas lingkungan sekolah.
                </p>
            </article>

            <article class="category-card reveal">
                <div class="category-card-top">
                    <span class="category-icon">
                        <i class="bi bi-tools"></i>
                    </span>
                    <span class="category-number">03</span>
                </div>
                <h3>Perbaikan Sarana</h3>
                <p>
                    Laporkan kebutuhan perbaikan dan sarana
                    pendukung kegiatan belajar.
                </p>
            </article>

        </div>

        <div class="section-action reveal">
            <a href="{{ url('/saran-sarana') }}" class="section-button">
                Sampaikan Saran & Sarana
                <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

    </div>
</section>

    <section class="section" id="faq">
        <div class="container">
            <div class="section-heading center reveal">
                <div class="eyebrow">Pertanyaan Umum</div>
                <h2>Hal yang sering ditanyakan.</h2>
                <p>Informasi singkat untuk membantu memahami penggunaan platform SMAKNIS.</p>
            </div>
            <div class="faq-list">
                <div class="faq-item reveal">
                    <button class="faq-question" aria-expanded="false">Apa itu SMAKNIS? <i class="bi bi-chevron-down"></i></button>
                    <div class="faq-answer">SMAKNIS adalah Sistem Informasi Survei Sekolah yang digunakan untuk mengelola survei, menampung aspirasi, dan mendukung evaluasi lingkungan sekolah.</div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-question" aria-expanded="false">Siapa yang dapat menggunakan SMAKNIS? <i class="bi bi-chevron-down"></i></button>
                    <div class="faq-answer">Pengguna yang memiliki akun dapat masuk ke sistem sesuai peran dan hak akses yang telah ditentukan.</div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-question" aria-expanded="false">Bagaimana cara mengisi survei? <i class="bi bi-chevron-down"></i></button>
                    <div class="faq-answer">Masuk ke akun, buka daftar survei yang tersedia, pilih survei, jawab pertanyaan, lalu kirim tanggapan.</div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-question" aria-expanded="false">Apakah survei dapat diisi melalui HP? <i class="bi bi-chevron-down"></i></button>
                    <div class="faq-answer">Ya. Tampilan SMAKNIS dirancang responsif agar dapat digunakan melalui komputer, tablet, maupun telepon seluler.</div>
                </div>
                <div class="faq-item reveal">
                    <button class="faq-question" aria-expanded="false">Ke mana harus menghubungi jika mengalami kendala? <i class="bi bi-chevron-down"></i></button>
                    <div class="faq-answer">Silakan kunjungi halaman Bantuan untuk melihat informasi dan panduan penggunaan sistem.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-box reveal">
                <h2>Setiap suara punya arti.</h2>
                <p>Mari ikut berpartisipasi untuk lingkungan sekolah yang lebih baik melalui SMAKNIS.</p>
                <a href="{{ url('/login') }}" class="btn-primary">Masuk ke SMAKNIS <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a href="{{ url('/') }}" class="brand">
                    <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="brand-name">SMAK<span>NIS</span></span>
                </a>
                <p>Sistem Informasi Survei Sekolah untuk menampung aspirasi dan mendukung evaluasi lingkungan pendidikan secara digital.</p>
            </div>
            <div>
                <h4 class="footer-title">Navigasi</h4>
                <div class="footer-links">
                    <a href="#beranda">Beranda</a><a href="#tentang">Tentang</a><a href="#kategori">Kategori Survei</a><a href="#fitur">Fitur</a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Layanan</h4>
                <div class="footer-links">
                    <a href="{{ route('bantuan') }}">Bantuan</a><a href="{{ url('/saran-sarana') }}">Saran & Sarana</a><a href="{{ url('/login') }}">Masuk</a><a href="{{ url('/register') }}">Registrasi</a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Informasi</h4>
                <div class="footer-links">
                    <a href="#cara-kerja">Cara Kerja</a><a href="#informasi">Pusat Informasi</a><a href="#faq">Pertanyaan Umum</a><a href="#tentang">Tentang SMAKNIS</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} SMAKNIS. Sistem Informasi Survei Sekolah.</span>
            <span>Suara Siswa, Perubahan Sekolah.</span>
        </div>
    </div>
</footer>

<script>
    // Navigasi mobile
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            const opened = navLinks.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(opened));
            menuToggle.innerHTML = opened
                ? '<i class="bi bi-x-lg"></i>'
                : '<i class="bi bi-list"></i>';
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.innerHTML = '<i class="bi bi-list"></i>';
            });
        });
    }

    // FAQ accordion
    document.querySelectorAll('.faq-question').forEach(button => {
        button.addEventListener('click', () => {
            const item = button.closest('.faq-item');
            const wasOpen = item.classList.contains('open');

            document.querySelectorAll('.faq-item').forEach(row => {
                row.classList.remove('open');
                row.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
            });

            if (!wasOpen) {
                item.classList.add('open');
                button.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // Animasi masuk saat bagian terlihat
    const revealObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal').forEach(element => revealObserver.observe(element));

    // MODE TERANG DAN GELAP
const themeToggle = document.getElementById('themeToggle');
const themeIcon = themeToggle?.querySelector('i');

function setTheme(theme) {
    document.body.classList.toggle('light-mode', theme === 'light');

    if (themeIcon) {
        themeIcon.className = theme === 'light'
            ? 'bi bi-moon-stars-fill'
            : 'bi bi-sun-fill';
    }

    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('smaknis-theme', theme);
}

const savedTheme = localStorage.getItem('smaknis-theme') || 'dark';
setTheme(savedTheme);

themeToggle?.addEventListener('click', () => {
    const currentTheme = document.body.classList.contains('light-mode')
        ? 'light'
        : 'dark';

    setTheme(currentTheme === 'dark' ? 'light' : 'dark');
});

</script>

</body>
</html>