<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>{{ auth()->user()->role === 'guru' ? 'Survei Pembelajaran' : 'Data Survei' }} - SMAKNIS</title>

    <script>
        try {
            const theme = localStorage.getItem('guru-theme');
            if (theme === 'dark' || theme === 'light') {
                document.documentElement.dataset.guruTheme = theme;
            }
        } catch (e) {}
    </script>

    <style>

/* =====================================================
   SMAKNIS — PREMIUM SURVEY MANAGEMENT
   Modern • Elegant • Responsive • Dark Mode
===================================================== */

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: "Inter", "Segoe UI", Arial, sans-serif;
}

:root {
    --primary: #2563eb;
    --primary-dark: #1746a2;
    --primary-light: #eff5ff;

    --navy: #102b50;

    --bg: #f4f7fc;
    --surface: #ffffff;
    --surface-soft: #f8faff;

    --border: #e8edf5;

    --text: #172b49;
    --muted: #8491a5;

    --green: #15965b;
    --orange: #d28b21;
    --purple: #8752cf;
    --red: #dc4848;

    --shadow:
        0 8px 30px rgba(20, 45, 85, .045);

    --shadow-hover:
        0 16px 38px rgba(30, 70, 130, .10);

    --radius: 18px;
}

html {
    scroll-behavior: smooth;
}

body {
    min-height: 100vh;
    background: var(--bg);
    color: var(--text);
    transition: background .25s ease, color .25s ease;
}

/* =====================================================
   MAIN LAYOUT
===================================================== */

.main {
    margin-left: 260px;
    padding: 32px 35px 55px;
    max-width: 1950px;
}

/* =====================================================
   HEADER
===================================================== */

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 27px;
    flex-wrap: wrap;
}

.breadcrumb {
    font-size: 11px;
    color: var(--muted);
    margin-bottom: 10px;
    font-weight: 600;
}

.breadcrumb span {
    color: var(--primary);
    font-weight: 800;
}

.topbar h1 {
    font-size: 27px;
    color: var(--text);
    font-weight: 850;
    letter-spacing: -.8px;
}

.topbar p {
    color: var(--muted);
    font-size: 12px;
    margin-top: 8px;
    line-height: 1.7;
}

.profile {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 17px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 15px;
    box-shadow: var(--shadow);
    font-size: 12px;
    font-weight: 750;
    transition: .25s;
}

.profile:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

.profile-icon {
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    color: white;
    background: linear-gradient(135deg, #174b91, #438cff);
    font-weight: 850;
    font-size: 16px;
    box-shadow: 0 5px 13px rgba(37, 99, 235, .2);
}

/* =====================================================
   HERO
===================================================== */

.hero {
    position: relative;
    overflow: hidden;
    padding: 36px 39px;
    border-radius: 23px;
    margin-bottom: 25px;
    color: white;

    background:
        linear-gradient(115deg,
            #102b50 0%,
            #174b91 55%,
            #347cf0 100%);

    box-shadow: 0 15px 35px rgba(30, 85, 170, .15);
}

.hero::before,
.hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}

.hero::before {
    width: 280px;
    height: 280px;
    right: 5%;
    top: -175px;
    border: 1px solid rgba(255,255,255,.18);
    box-shadow:
        0 0 0 28px rgba(255,255,255,.035),
        0 0 0 60px rgba(255,255,255,.025);
}

.hero::after {
    width: 140px;
    height: 140px;
    right: 22%;
    bottom: -105px;
    background: rgba(255,255,255,.055);
}

.hero-content {
    position: relative;
    z-index: 1;
    max-width: 720px;
}

.hero-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    border-radius: 30px;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.18);
    font-size: 10px;
    font-weight: 850;
    letter-spacing: 1px;
    margin-bottom: 19px;
}

.hero h2 {
    font-size: 29px;
    font-weight: 850;
    margin-bottom: 11px;
    letter-spacing: -.7px;
}

.hero p {
    font-size: 12px;
    line-height: 1.9;
    color: #dbeafe;
    max-width: 650px;
}

/* =====================================================
   STATISTICS
===================================================== */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 25px;
}

.stat-card {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 23px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 19px;
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: .25s ease;
}

.stat-card::after {
    content: "";
    position: absolute;
    width: 75px;
    height: 75px;
    right: -30px;
    bottom: -35px;
    background: rgba(37,99,235,.035);
    border-radius: 50%;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
    border-color: #c9dcfa;
}

.stat-label {
    font-size: 11px;
    font-weight: 650;
    color: var(--muted);
    margin-bottom: 10px;
}

.stat-number {
    font-size: 30px;
    font-weight: 900;
    letter-spacing: -1px;
    color: var(--text);
}

.stat-icon {
    width: 51px;
    height: 51px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 16px;
    background: #eaf1ff;
    color: #2563eb;
    font-size: 22px;
    font-weight: 800;
}

.stat-active .stat-icon {
    background: #e4f8ed;
    color: #15965b;
}

.stat-inactive .stat-icon {
    background: #fff4df;
    color: #cb891e;
}

.stat-finished .stat-icon {
    background: #f2eaff;
    color: #8752cf;
}

/* =====================================================
   CONTENT CONTAINER
===================================================== */

.content {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 21px;
    padding: 27px;
    box-shadow: var(--shadow);
}

.content-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.content-heading h2 {
    font-size: 18px;
    font-weight: 850;
    color: var(--text);
    margin-bottom: 8px;
    letter-spacing: -.3px;
}

.description {
    font-size: 11px;
    color: var(--muted);
    line-height: 1.8;
}

/* =====================================================
   BUTTON GLOBAL
===================================================== */

.add-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 43px;
    padding: 12px 20px;

    color: #fff;
    background: linear-gradient(120deg, #2563eb, #4288f5);

    border: 1px solid rgba(255,255,255,.15);
    border-radius: 12px;

    font-size: 11px;
    font-weight: 850;
    text-decoration: none;

    box-shadow: 0 6px 15px rgba(37,99,235,.19);
    transition: all .25s ease;
}

.add-button:hover {
    color: #fff;
    transform: translateY(-3px);
    background: linear-gradient(120deg, #1746b0, #3478e8);
    box-shadow: 0 11px 23px rgba(37,99,235,.28);
}

.add-button:active,
.management-button:active,
.small-action:active {
    transform: scale(.97);
}

/* =====================================================
   ALERT
===================================================== */

.alert {
    padding: 14px 17px;
    border-radius: 12px;
    margin-bottom: 19px;
    font-size: 12px;
    font-weight: 650;
}

.success {
    color: #166534;
    background: #e8f9ef;
    border: 1px solid #c6eed4;
}

.error {
    color: #991b1b;
    background: #fff0f0;
    border: 1px solid #fecaca;
}

.info-box {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 17px;
    background: #eff6ff;
    border: 1px solid #d9e8ff;
    border-radius: 14px;
    margin-bottom: 22px;
    color: #1e40af;
    font-size: 11px;
    line-height: 1.9;
}

.info-icon {
    font-size: 21px;
}

/* =====================================================
   TOOLBAR
===================================================== */

.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.toolbar h3 {
    font-size: 14px;
    color: var(--text);
    font-weight: 850;
}

.toolbar-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.search-box {
    position: relative;
    width: 245px;
}

.search-box span {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 17px;
}

.search-box input,
.filter-select {
    height: 43px;
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text);
    border-radius: 11px;
    outline: none;
    font-size: 11px;
    transition: .2s;
}

.search-box input {
    width: 100%;
    padding: 0 13px 0 39px;
}

.search-box input::placeholder {
    color: #9aa6b8;
}

.filter-select {
    padding: 0 13px;
    min-width: 135px;
    cursor: pointer;
}

.search-box input:focus,
.filter-select:focus {
    border-color: #60a5fa;
    box-shadow: 0 0 0 4px rgba(59,130,246,.09);
}

.table-count {
    padding: 12px 14px;
    background: #edf4ff;
    color: #245dc2;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 850;
    white-space: nowrap;
}

/* =====================================================
   SURVEY GRID
===================================================== */

.survey-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 19px;
}

.survey-card {
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    padding: 21px;

    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 18px;

    box-shadow: 0 4px 18px rgba(20,45,85,.035);

    overflow: hidden;
    transition: all .28s ease;
}

.survey-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg,#2563eb,#65a5ff);
    opacity: .35;
    transition: .25s;
}

.survey-card:hover {
    transform: translateY(-5px);
    border-color: #bfd6fa;
    box-shadow: 0 15px 32px rgba(37,99,235,.095);
}

.survey-card:hover::before {
    opacity: 1;
}

/* =====================================================
   CARD HEADER
===================================================== */

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 19px;
}

.card-icon {
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    background: linear-gradient(145deg,#edf4ff,#e4edff);
    color: #2563eb;
    border-radius: 15px;
    font-size: 22px;
}

.status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 850;
    white-space: nowrap;
}

.status.active {
    background: #e2f8ea;
    color: #16834b;
}

.status.inactive {
    background: #fff2dc;
    color: #a86b09;
}

.status.finished {
    background: #f1e9ff;
    color: #8042bd;
}

/* =====================================================
   CARD CONTENT
===================================================== */

.survey-title {
    color: var(--text);
    font-size: 15px;
    font-weight: 850;
    line-height: 1.6;
    margin-bottom: 9px;
    overflow-wrap: anywhere;
}

.survey-description {
    color: var(--muted);
    font-size: 10px;
    line-height: 1.9;
    min-height: 39px;
    margin-bottom: 14px;
}

.category-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    max-width: 100%;
    padding: 8px 11px;
    border-radius: 9px;
    background: #f0f5fc;
    color: #47617f;
    font-size: 9px;
    font-weight: 850;
    margin-bottom: 17px;
}

/* =====================================================
   PERIOD INFORMATION
===================================================== */

.survey-info {
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    padding: 15px 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 16px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    font-size: 10px;
}

.info-row span:first-child {
    color: var(--muted);
}

.info-row strong {
    color: var(--text);
    font-size: 10px;
    font-weight: 750;
    text-align: right;
}

.period-status {
    padding: 6px 10px;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 850;
    white-space: nowrap;
}

.period-running {
    background: #e2f8e9;
    color: #16834b;
}

.period-upcoming {
    background: #e7f0ff;
    color: #2563bd;
}

.period-ended {
    background: #fff0e5;
    color: #bd641f;
}

.period-unset {
    background: #eef1f5;
    color: #64748b;
}

/* =====================================================
   MINI STATISTICS
===================================================== */

.card-statistics {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 10px;
    margin-bottom: 19px;
}

.mini-stat {
    padding: 14px;
    border: 1px solid var(--border);
    border-radius: 13px;
    background: var(--surface-soft);
    transition: .2s;
}

.mini-stat:hover {
    border-color: #c9dcfa;
    background: var(--primary-light);
}

.mini-stat-label {
    font-size: 9px;
    font-weight: 650;
    color: var(--muted);
    margin-bottom: 8px;
}

.mini-stat-value {
    font-size: 21px;
    font-weight: 900;
    color: var(--text);
}

/* =====================================================
   MANAGEMENT BUTTONS
===================================================== */

.management-title {
    font-size: 10px;
    font-weight: 850;
    color: var(--text);
    margin-bottom: 11px;
    letter-spacing: .35px;
}

.management-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 9px;
    margin-top: auto;
}

.management-button {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    min-height: 41px;
    padding: 10px 7px;

    border-radius: 11px;
    border: 1px solid transparent;

    font-size: 10px;
    font-weight: 850;
    text-decoration: none;
    text-align: center;

    transition: all .23s ease;
}

.management-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 15px rgba(30,60,100,.09);
}

/* DATA SURVEI */

.btn-data {
    background: #edf3ff;
    color: #245bc0;
    border-color: #e1eaff;
}

.btn-data:hover {
    background: #2563eb;
    color: #fff;
}

/* KELOLA SOAL */

.btn-questions {
    background: #e8f6ff;
    color: #0875a9;
    border-color: #d9f0ff;
}

.btn-questions:hover {
    background: #0784bb;
    color: white;
}

/* HASIL SURVEI */

.btn-results {
    background: #e5f8ed;
    color: #16834b;
    border-color: #d3f0df;
}

.btn-results:hover {
    background: #15965b;
    color: white;
}

/* REKAP PENILAIAN */

.btn-recap {
    background: #f3eaff;
    color: #8042bd;
    border-color: #eadcff;
}

.btn-recap:hover {
    background: #8752cf;
    color: white;
}

/* =====================================================
   CARD FOOTER
===================================================== */

.card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;

    border-top: 1px solid var(--border);
    padding-top: 15px;
    margin-top: 16px;
}

.card-footer small {
    font-size: 9px;
    color: var(--muted);
    font-weight: 650;
}

.card-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

/* =====================================================
   ACTION BUTTONS
===================================================== */

.small-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;

    min-height: 33px;
    padding: 8px 11px;

    border: 1px solid transparent;
    border-radius: 9px;

    font-size: 9px;
    font-weight: 850;

    cursor: pointer;
    text-decoration: none;
    white-space: nowrap;

    transition: all .22s ease;
}

.small-action:hover {
    transform: translateY(-2px);
    filter: brightness(.96);
}

.publish-button {
    background: #fff4d9;
    color: #99630c;
    border-color: #f7e8bc;
}

.delete-button {
    background: #ffeded;
    color: #bb3030;
    border-color: #fbd7d7;
}

/* =====================================================
   EMPTY STATE
===================================================== */

.empty {
    grid-column: 1/-1;
    text-align: center;
    padding: 70px 20px;
    border: 1px dashed #cbd5e1;
    border-radius: 17px;
    background: var(--surface-soft);
}

.empty-icon {
    width: 65px;
    height: 65px;
    display: grid;
    place-items: center;
    margin: 0 auto 17px;
    border-radius: 19px;
    background: #edf4ff;
    color: #2563eb;
    font-size: 27px;
}

.empty strong {
    display: block;
    color: var(--text);
    font-size: 15px;
    margin-bottom: 9px;
    font-weight: 850;
}

.empty p {
    color: var(--muted);
    font-size: 11px;
    line-height: 1.8;
}

/* =====================================================
   CONFIRMATION MODAL
===================================================== */

.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;

    background: rgba(8,20,40,.62);
    justify-content: center;
    align-items: center;

    padding: 20px;
    backdrop-filter: blur(7px);
}

.modal-overlay.show {
    display: flex;
}

.modal-box {
    width: 100%;
    max-width: 410px;
    padding: 30px;

    text-align: center;
    background: var(--surface);

    border: 1px solid var(--border);
    border-radius: 21px;

    box-shadow: 0 25px 70px rgba(0,0,0,.2);
    animation: modalShow .25s ease;
}

@keyframes modalShow {
    from {
        opacity: 0;
        transform: translateY(15px) scale(.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-icon {
    font-size: 39px;
    margin-bottom: 15px;
}

.modal-box h3 {
    font-size: 19px;
    font-weight: 850;
    color: var(--text);
    margin-bottom: 10px;
}

.modal-box p {
    font-size: 11px;
    line-height: 1.9;
    color: var(--muted);
    margin-bottom: 24px;
}

.modal-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.modal-actions button {
    min-height: 41px;
    padding: 11px 20px;
    border: 0;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 850;
    cursor: pointer;
    transition: .2s;
}

.modal-actions button:hover {
    transform: translateY(-2px);
}

.cancel-btn {
    background: #edf1f7;
    color: #334155;
}

.confirm-btn {
    background: #dc2626;
    color: white;
}

.confirm-warning {
    background: #d97706;
    color: white;
}

/* =====================================================
   DARK MODE
===================================================== */

html[data-guru-theme="dark"] {
    --bg: #0b1527;
    --surface: #16253a;
    --surface-soft: #1c304a;

    --border: #30425c;

    --text: #edf4ff;
    --muted: #a2b1c5;

    --primary-light: #203b63;

    --shadow: 0 8px 25px rgba(0,0,0,.15);
    --shadow-hover: 0 15px 35px rgba(0,0,0,.25);
}

html[data-guru-theme="dark"] .hero {
    background: linear-gradient(115deg,#10284d,#174b91 60%,#245da9);
}

html[data-guru-theme="dark"] .category-label {
    background: #263b57;
    color: #c5d8f4;
}

html[data-guru-theme="dark"] .search-box input,
html[data-guru-theme="dark"] .filter-select {
    background: #102036;
    color: #edf4ff;
    border-color: #40536d;
}

html[data-guru-theme="dark"] .stat-icon,
html[data-guru-theme="dark"] .card-icon,
html[data-guru-theme="dark"] .empty-icon {
    background: #263e62;
    color: #bfdbfe;
}

html[data-guru-theme="dark"] .stat-active .stat-icon {
    background: #174b37;
    color: #9ae6b4;
}

html[data-guru-theme="dark"] .stat-inactive .stat-icon {
    background: #59431c;
    color: #fbd38d;
}

html[data-guru-theme="dark"] .stat-finished .stat-icon {
    background: #49316b;
    color: #dfc2ff;
}

html[data-guru-theme="dark"] .mini-stat {
    background: #1d3049;
    border-color: #344a67;
}

html[data-guru-theme="dark"] .mini-stat:hover {
    background: #263e62;
}

html[data-guru-theme="dark"] .btn-data {
    background: #203c6b;
    color: #c6dcff;
    border-color: #31517d;
}

html[data-guru-theme="dark"] .btn-data:hover {
    background: #2563eb;
    color: white;
}

html[data-guru-theme="dark"] .btn-questions {
    background: #17445a;
    color: #b6eaff;
}

html[data-guru-theme="dark"] .btn-questions:hover {
    background: #0875a9;
    color: white;
}

html[data-guru-theme="dark"] .btn-results {
    background: #174b37;
    color: #b7f2cc;
}

html[data-guru-theme="dark"] .btn-results:hover {
    background: #15965b;
    color: white;
}

html[data-guru-theme="dark"] .btn-recap {
    background: #49316b;
    color: #e6d0ff;
}

html[data-guru-theme="dark"] .btn-recap:hover {
    background: #8752cf;
    color: white;
}

html[data-guru-theme="dark"] .status.active,
html[data-guru-theme="dark"] .period-running {
    background: #174b37;
    color: #a7edc0;
}

html[data-guru-theme="dark"] .status.inactive {
    background: #59431c;
    color: #fbd38d;
}

html[data-guru-theme="dark"] .status.finished,
html[data-guru-theme="dark"] .period-ended {
    background: #572c37;
    color: #ffb9c5;
}

html[data-guru-theme="dark"] .period-upcoming {
    background: #203d69;
    color: #bfdbfe;
}

html[data-guru-theme="dark"] .period-unset {
    background: #334155;
    color: #d0dbea;
}

html[data-guru-theme="dark"] .table-count {
    background: #203d69;
    color: #bfdbfe;
}

html[data-guru-theme="dark"] .info-box {
    background: #1b3457;
    color: #c7dcff;
    border-color: #315887;
}

html[data-guru-theme="dark"] .success {
    background: #174b37;
    color: #bbf7d0;
    border-color: #236947;
}

html[data-guru-theme="dark"] .error {
    background: #592b35;
    color: #fecaca;
    border-color: #8c3947;
}

html[data-guru-theme="dark"] .publish-button {
    background: #59431c;
    color: #fbd38d;
}

html[data-guru-theme="dark"] .delete-button {
    background: #592b35;
    color: #fecaca;
}

html[data-guru-theme="dark"] .cancel-btn {
    background: #334155;
    color: #f1f5f9;
}

/* =====================================================
   RESPONSIVE TABLET
===================================================== */

@media(max-width: 1350px) {
    .survey-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .stats-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media(max-width: 850px) {
    .main {
        margin-left: 0;
        padding: 78px 18px 35px;
    }

    .hero {
        padding: 29px;
    }

    .hero h2 {
        font-size: 24px;
    }

    .content {
        padding: 20px;
    }
}

/* =====================================================
   RESPONSIVE MOBILE
===================================================== */

@media(max-width: 580px) {
    .main {
        padding: 75px 13px 25px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .topbar h1 {
        font-size: 22px;
    }

    .profile {
        width: 100%;
    }

    .hero {
        padding: 24px 21px;
        border-radius: 18px;
    }

    .hero h2 {
        font-size: 21px;
    }

    .hero p {
        font-size: 11px;
    }

    .stats-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 10px;
    }

    .stat-card {
        padding: 14px;
        border-radius: 14px;
    }

    .stat-label {
        font-size: 9px;
    }

    .stat-number {
        font-size: 24px;
    }

    .stat-icon {
        width: 37px;
        height: 37px;
        font-size: 16px;
    }

    .content {
        padding: 15px;
        border-radius: 16px;
    }

    .content-heading {
        align-items: stretch;
        flex-direction: column;
    }

    .add-button {
        width: 100%;
    }

    .toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .toolbar-right {
        width: 100%;
    }

    .search-box {
        width: 100%;
    }

    .filter-select {
        flex: 1;
        min-width: 0;
    }

    .table-count {
        width: 100%;
        text-align: center;
    }

    .survey-grid {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .survey-card {
        padding: 18px;
    }

    .management-button {
        min-height: 42px;
        font-size: 9px;
    }

    .card-footer {
        flex-wrap: wrap;
    }

    .empty {
        padding: 45px 15px;
    }

    .modal-box {
        padding: 23px;
    }
}

/* =====================================================
   ACCESSIBILITY
===================================================== */

button:focus-visible,
a:focus-visible,
input:focus-visible,
select:focus-visible {
    outline: 3px solid rgba(59,130,246,.35);
    outline-offset: 3px;
}

@media(prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
    }
}
    </style>
</head>

<body>

@php
    $user = auth()->user();

    $isAdmin = $user->role === 'admin';
    $isGuru = $user->role === 'guru';
    $namaPengguna = $user->nama ?? 'Pengguna';

    $jumlahSurvei = $surveys->count();

    $jumlahAktif = $surveys->filter(function ($survey) {
        return $survey->status === 'aktif'
            && (!$survey->tanggal_selesai
                || $survey->tanggal_selesai->toDateString() >= now()->toDateString());
    })->count();

    $jumlahSelesai = $surveys->filter(function ($survey) {
        return $survey->status === 'selesai'
            || (
                $survey->tanggal_selesai
                && $survey->tanggal_selesai->toDateString() < now()->toDateString()
            );
    })->count();

    $jumlahNonaktif = max(0, $jumlahSurvei - $jumlahAktif - $jumlahSelesai);

    $totalPengisian = $surveys->sum('responses_count');

$daftarKategori = collect($categories ?? [])
    ->filter()
    ->unique()
    ->sort()
    ->values();
@endphp

@include('layouts.sidebar', [
    'active' => $isGuru
        ? (request('menu') === 'results'
            ? 'results'
            : (request('menu') === 'questions'
                ? 'questions'
                : 'surveys'))
        : 'surveys'
])

<main class="main">

    {{-- HEADER --}}

    <header class="topbar">
        <div>
            <div class="breadcrumb">
                Dashboard / Pengelolaan Survei / <span>Data Survei</span>
            </div>

            <h1>
    @if($isGuru && request('menu') === 'questions')
        Kelola Soal
    @elseif($isGuru && request('menu') === 'results')
        Hasil Survei
    @elseif($isGuru)
        Survei Pembelajaran
    @else
        Data Survei
    @endif
</h1>

<p>
    Selamat datang, {{ $namaPengguna }}.
    {{ $isGuru
        ? 'Pilih survei sesuai kategori akses Anda untuk mengelola pertanyaan dan opsi jawaban.'
        : 'Kelola informasi dan seluruh kebutuhan survei sekolah secara terstruktur.'
    }}
</p>
        </div>

        <div class="profile">
            <div class="profile-icon">
                {{ strtoupper(substr($namaPengguna, 0, 1)) }}
            </div>
            <div>
                <div>{{ $namaPengguna }}</div>
                <small style="color:var(--muted);font-size:9px;">
                    {{ ucfirst($user->role) }} · SMAKNIS
                </small>
            </div>
        </div>
    </header>

    {{-- HERO --}}

    <section class="hero">
        <div class="hero-content">
            <div class="hero-label">
                ◈ PUSAT PENGELOLAAN SURVEI
            </div>

<h2>
    {{ $isGuru ? 'Pusat Kelola Soal Survei' : 'Pengelolaan Survei Sekolah' }}
</h2>

<p>
    {{ $isGuru
        ? 'Kelola pertanyaan dan pilihan jawaban dari survei yang disediakan Admin sesuai kategori akses Anda. Anda juga dapat mengajukan kebutuhan survei melalui menu Saran & Sarana.'
        : 'Kelola seluruh survei sekolah, pertanyaan, hasil jawaban, serta pengaturan survei secara terstruktur.'
    }}
</p>
        </div>
    </section>

    {{-- STATISTIK --}}

    <section class="stats-grid">

        <div class="stat-card">
            <div>
                <div class="stat-label">Total Survei</div>
                <div class="stat-number">{{ $jumlahSurvei }}</div>
            </div>
            <div class="stat-icon">▤</div>
        </div>

        <div class="stat-card stat-active">
            <div>
                <div class="stat-label">Survei Aktif</div>
                <div class="stat-number">{{ $jumlahAktif }}</div>
            </div>
            <div class="stat-icon">✓</div>
        </div>

        <div class="stat-card stat-inactive">
            <div>
                <div class="stat-label">Survei Nonaktif</div>
                <div class="stat-number">{{ $jumlahNonaktif }}</div>
            </div>
            <div class="stat-icon">Ⅱ</div>
        </div>

        <div class="stat-card stat-finished">
            <div>
                <div class="stat-label">Total Pengisian</div>
                <div class="stat-number">{{ $totalPengisian }}</div>
            </div>
            <div class="stat-icon">▧</div>
        </div>

    </section>

    {{-- CONTENT --}}

    <section class="content">

        <div class="content-heading">
            <div>
 <h2>
    {{ $isGuru
        ? (request('menu') === 'questions' ? 'Pilih Survei untuk Kelola Soal' : 'Daftar Survei Pembelajaran')
        : 'Pengelolaan Survei Sekolah'
    }}
</h2>

<p class="description">
    {{ $isGuru
        ? 'Pilih survei yang tersedia untuk mengelola pertanyaan dan opsi jawaban. Informasi utama survei dikelola oleh Admin.'
        : 'Kelola informasi, periode, pertanyaan, dan hasil pengisian survei.'
    }}
</p>
            </div>

@if($isAdmin)
    <a href="{{ route('surveys.create') }}" class="add-button">
        ＋ Buat Survei Baru
    </a>
@endif
        </div>

        {{-- NOTIFIKASI --}}

        @if(session('ok'))
            <div class="alert success">
                ✓ {{ session('ok') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                ! {{ session('error') }}
            </div>
        @endif

 @if($isGuru)
    <div class="info-box">
        <div class="info-icon">◈</div>
        <div>
            <strong>Informasi Hak Akses Guru</strong><br>
            Anda hanya dapat mengelola pertanyaan dan opsi jawaban pada survei
            yang disediakan Admin sesuai kategori akses Anda.
            Anda dapat mengelola soal meskipun survei belum aktif.
            Pembuatan, pengubahan informasi, penghapusan, dan pengaturan status
            survei hanya dapat dilakukan oleh Admin.
            Untuk mengajukan survei baru, silakan gunakan menu Saran & Sarana.
        </div>
    </div>
@endif

        {{-- FILTER --}}

        <div class="toolbar">

            <h3>Daftar Survei Sekolah</h3>

            <div class="toolbar-right">

                <div class="search-box">
                    <span>⌕</span>
                    <input
                        type="search"
                        id="survey-search"
                        placeholder="Cari judul survei..."
                        autocomplete="off"
                    >
                </div>

                <select id="filter-status" class="filter-select">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                    <option value="selesai">Selesai</option>
                </select>

                <select id="filter-category" class="filter-select">
                    <option value="">Semua Kategori</option>
                    @foreach($daftarKategori as $kategori)
                        <option value="{{ strtolower($kategori) }}">
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>

                <span class="table-count" id="survey-count">
                    {{ $jumlahSurvei }} Data Survei
                </span>

            </div>
        </div>

        {{-- DAFTAR KARTU --}}

        <div class="survey-grid" id="survey-grid">

            @forelse($surveys as $s)

                @php
                    $hariIni = now()->toDateString();

                    $mulai = $s->tanggal_mulai;
                    $selesai = $s->tanggal_selesai;

                    if (
                        $s->status === 'selesai'
                        || ($selesai && $selesai->toDateString() < $hariIni)
                    ) {
                        $statusLabel = 'Selesai';
                        $statusClass = 'finished';
                        $filterStatus = 'selesai';
                    } elseif ($s->status === 'aktif') {
                        $statusLabel = 'Aktif';
                        $statusClass = 'active';
                        $filterStatus = 'aktif';
                    } else {
                        $statusLabel = 'Nonaktif';
                        $statusClass = 'inactive';
                        $filterStatus = 'nonaktif';
                    }

                    if (!$mulai && !$selesai) {
                        $periodeLabel = 'Belum Diatur';
                        $periodeClass = 'period-unset';
                    } elseif ($mulai && $hariIni < $mulai->toDateString()) {
                        $periodeLabel = 'Belum Dimulai';
                        $periodeClass = 'period-upcoming';
                    } elseif ($selesai && $hariIni > $selesai->toDateString()) {
                        $periodeLabel = 'Periode Berakhir';
                        $periodeClass = 'period-ended';
                    } else {
                        $periodeLabel = 'Sedang Berlangsung';
                        $periodeClass = 'period-running';
                    }
                @endphp

                <article
                    class="survey-card"
                    data-search="{{ strtolower($s->judul . ' ' . ($s->kategori ?? '') . ' ' . ($s->deskripsi ?? '')) }}"
                    data-status="{{ $filterStatus }}"
                    data-category="{{ strtolower($s->kategori ?? '') }}"
                >

                    <div class="card-top">
                        <div class="card-icon">▤</div>

                        <span class="status {{ $statusClass }}">
                            ● {{ $statusLabel }}
                        </span>
                    </div>

                    <h3 class="survey-title">
                        {{ $s->judul }}
                    </h3>

                    <p class="survey-description">
                        {{ $s->deskripsi ?: 'Survei evaluasi dan penilaian sekolah SMAKNIS.' }}
                    </p>

                    <span class="category-label">
                        ◈ {{ $s->kategori ?? 'Tanpa Kategori' }}
                    </span>

                    <div class="survey-info">

                        <div class="info-row">
                            <span>Status Periode</span>
                            <span class="period-status {{ $periodeClass }}">
                                {{ $periodeLabel }}
                            </span>
                        </div>

                        <div class="info-row">
                            <span>Tanggal Mulai</span>
                            <strong>
                                {{ $mulai ? $mulai->format('d M Y') : 'Belum diatur' }}
                            </strong>
                        </div>

                        <div class="info-row">
                            <span>Batas Pengisian</span>
                            <strong>
                                {{ $selesai ? $selesai->format('d M Y') : 'Belum diatur' }}
                            </strong>
                        </div>

                    </div>

                    <div class="card-statistics">

                        <div class="mini-stat">
                            <div class="mini-stat-label">
                                Jumlah Pertanyaan
                            </div>
                            <div class="mini-stat-value">
                                {{ $s->questions_count ?? 0 }}
                            </div>
                        </div>

                        <div class="mini-stat">
                            <div class="mini-stat-label">
                                Jumlah Pengisi
                            </div>
                            <div class="mini-stat-value">
                                {{ $s->responses_count ?? 0 }}
                            </div>
                        </div>

                    </div>

                    {{-- MENU ADMIN --}}

                    @if($isAdmin)

                        <div class="management-title">
                            PENGELOLAAN SURVEI
                        </div>

                        <div class="management-grid">

                            <a
                                href="{{ route('surveys.edit', $s) }}"
                                class="management-button btn-data"
                            >
                                ✎ Data Survei
                            </a>

                            <a
                                href="{{ route('surveys.questions.index', $s) }}"
                                class="management-button btn-questions"
                            >
                                ☷ Kelola Soal
                            </a>

                            <a
                                href="{{ route('surveys.results', $s) }}"
                                class="management-button btn-results"
                            >
                                ▤ Hasil Survei
                            </a>

                            <a
                                href="{{ route('admin.rekap-penilaian.index', ['survey_id' => $s->id]) }}"
                                class="management-button btn-recap"
                            >
                                ★ Rekap Penilaian
                            </a>

                        </div>

                        <div class="card-footer">

                            <small>Pengaturan Survei</small>

                            <div class="card-actions">

                                <form
                                    id="publish-form-{{ $s->id }}"
                                    method="POST"
                                    action="{{ route('surveys.publish', $s) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="{{ $s->status === 'aktif' ? 'nonaktif' : 'aktif' }}"
                                    >

                                    <button
                                        type="button"
                                        class="small-action publish-button"
                                        onclick="showConfirmation(
                                            'publish-form-{{ $s->id }}',
                                            '{{ $s->status === 'aktif' ? 'Nonaktifkan Survei' : 'Aktifkan Survei' }}',
                                            'Apakah kamu yakin ingin mengubah status survei ini?',
                                            false
                                        )"
                                    >
                                        {{ $s->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form
                                    id="delete-form-{{ $s->id }}"
                                    method="POST"
                                    action="{{ route('surveys.destroy', $s) }}"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="button"
                                        class="small-action delete-button"
                                        onclick="showConfirmation(
                                            'delete-form-{{ $s->id }}',
                                            'Hapus Survei?',
                                            'Survei akan dipindahkan ke Pemulihan Data.',
                                            true
                                        )"
                                    >
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </div>

                    @else

{{-- MENU GURU --}}

<div class="management-title">
    PENGELOLAAN SURVEI
</div>

<div class="management-grid">

    <a href="{{ route('surveys.questions.index', $s) }}"
       class="management-button btn-questions"
       style="grid-column: 1 / -1;">
        ☷ Kelola Pertanyaan dan Opsi Jawaban
    </a>

    <a href="{{ route('surveys.results', $s) }}"
       class="management-button btn-results">
        ▤ Lihat Hasil Survei
    </a>

    <a href="{{ route('guru.rekap-penilaian.index', ['survey_id' => $s->id]) }}"
       class="management-button btn-recap">
        ★ Rekap Penilaian
    </a>

</div>

@endif

</article>

@empty

<div class="empty">
    <div class="empty-icon">▤</div>

    <strong>Belum Ada Survei Tersedia</strong>

    <p>
        @if($isGuru)
            Belum ada survei dari kategori yang diberikan kepada Anda.
            Silakan hubungi Admin atau ajukan kebutuhan survei melalui menu Saran & Sarana.
        @else
            Belum ada survei yang dibuat.
            Silakan buat survei baru.
        @endif
    </p>
</div>

@endforelse

<div class="empty" id="search-empty" style="display:none;">
    <div class="empty-icon">⌕</div>
    <strong>Survei Tidak Ditemukan</strong>
    <p>Coba ubah kata pencarian atau filter yang digunakan.</p>
</div>

</div>

</section>

</main>

{{-- MODAL KONFIRMASI ADMIN --}}

@if($isAdmin)

    <div class="modal-overlay" id="confirmation-modal">

        <div class="modal-box">

            <div class="modal-icon" id="modal-icon">⚠️</div>

            <h3 id="modal-title">Konfirmasi</h3>

            <p id="modal-message">
                Apakah kamu yakin ingin melanjutkan?
            </p>

            <div class="modal-actions">

                <button
                    type="button"
                    class="cancel-btn"
                    onclick="closeConfirmation()"
                >
                    Batal
                </button>

                <button
                    type="button"
                    id="confirm-action"
                    class="confirm-btn"
                    onclick="submitConfirmedForm()"
                >
                    Ya, Lanjutkan
                </button>

            </div>

        </div>

    </div>

@endif

<script>
    // FILTER DAN PENCARIAN SURVEI

    const searchInput = document.getElementById('survey-search');
    const statusFilter = document.getElementById('filter-status');
    const categoryFilter = document.getElementById('filter-category');
    const surveyCards = document.querySelectorAll('.survey-card');
    const searchEmpty = document.getElementById('search-empty');
    const surveyCount = document.getElementById('survey-count');

    function filterSurveys() {
        const keyword = searchInput.value.toLowerCase().trim();
        const status = statusFilter.value;
        const category = categoryFilter.value;

        let visibleCount = 0;

        surveyCards.forEach(card => {
            const search = card.dataset.search || '';
            const cardStatus = card.dataset.status || '';
            const cardCategory = card.dataset.category || '';

            const matchSearch = search.includes(keyword);
            const matchStatus = !status || cardStatus === status;
            const matchCategory = !category || cardCategory === category;

            const visible = matchSearch && matchStatus && matchCategory;

            card.style.display = visible ? 'flex' : 'none';

            if (visible) visibleCount++;
        });

        if (searchEmpty) {
            searchEmpty.style.display =
                visibleCount === 0 ? 'block' : 'none';
        }

        if (surveyCount) {
            surveyCount.textContent = visibleCount + ' Data Survei';
        }
    }

    searchInput?.addEventListener('input', filterSurveys);
    statusFilter?.addEventListener('change', filterSurveys);
    categoryFilter?.addEventListener('change', filterSurveys);

    // MODAL KONFIRMASI

    let selectedFormId = null;

    function showConfirmation(formId, title, message, isDelete) {
        selectedFormId = formId;

        const modal = document.getElementById('confirmation-modal');
        if (!modal) return;

        document.getElementById('modal-title').textContent = title;
        document.getElementById('modal-message').textContent = message;

        const button = document.getElementById('confirm-action');
        const icon = document.getElementById('modal-icon');

        if (isDelete) {
            button.className = 'confirm-btn';
            button.textContent = 'Ya, Hapus';
            icon.textContent = '⚠️';
        } else {
            button.className = 'confirm-warning';
            button.textContent = 'Ya, Lanjutkan';
            icon.textContent = '↻';
        }

        modal.classList.add('show');
    }

    function closeConfirmation() {
        const modal = document.getElementById('confirmation-modal');

        if (modal) {
            modal.classList.remove('show');
        }

        selectedFormId = null;
    }

    function submitConfirmedForm() {
        if (!selectedFormId) return;

        const form = document.getElementById(selectedFormId);

        if (form) {
            form.submit();
        }
    }

    const modal = document.getElementById('confirmation-modal');

    modal?.addEventListener('click', function(event) {
        if (event.target === this) {
            closeConfirmation();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeConfirmation();
        }
    });

    // SINKRONISASI TEMA SIDEBAR

    try {
        const theme = localStorage.getItem('guru-theme');

        if (theme === 'dark' || theme === 'light') {
            document.documentElement.dataset.guruTheme = theme;
        }
    } catch (error) {}

    window.addEventListener('storage', function(event) {
        if (event.key === 'guru-theme') {
            if (event.newValue === 'dark' || event.newValue === 'light') {
                document.documentElement.dataset.guruTheme = event.newValue;
            }
        }
    });
</script>

</body>
</html>