<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', 'Siswa') - SMAKNIS</title>

    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('murid-theme');
                document.documentElement.setAttribute(
                    'data-theme',
                    savedTheme === 'dark' ? 'dark' : 'light'
                );
            } catch (error) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <style>
        :root {
            color-scheme: light;
            --bg: #f3f6fc;
            --surface: #ffffff;
            --surface-soft: #f7f9fe;
            --surface-hover: #edf3ff;
            --input-bg: #ffffff;
            --text: #172b4d;
            --muted: #718096;
            --border: #e4eaf3;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eaf2ff;
            --sidebar: #10213b;
            --sidebar-deep: #0b192e;
            --sidebar-text: #dce6f5;
            --sidebar-muted: #8fa3c0;
            --table-head: #102b50;
            --table-head-text: #ffffff;
            --shadow: 0 12px 32px rgba(15, 23, 42, .055);
            --shadow-strong: 0 18px 45px rgba(15, 23, 42, .12);
            --radius: 16px;
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --bg: #0b1423;
            --surface: #142238;
            --surface-soft: #192a42;
            --surface-hover: #203653;
            --input-bg: #192a42;
            --text: #e7eef9;
            --muted: #a1b1c8;
            --border: #2a3d58;
            --primary: #68a5ff;
            --primary-hover: #8bb9ff;
            --primary-soft: #1b3557;
            --sidebar: #091526;
            --sidebar-deep: #06101e;
            --sidebar-text: #dce6f5;
            --sidebar-muted: #879bb8;
            --table-head: #1c3554;
            --table-head-text: #edf5ff;
            --shadow: 0 12px 32px rgba(0, 0, 0, .16);
            --shadow-strong: 0 18px 45px rgba(0, 0, 0, .28);
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at 90% 0%, rgba(37, 99, 235, .055), transparent 28rem),
                var(--bg);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            transition: background .25s ease, color .25s ease;
        }

        button, input, select, textarea {
            font: inherit;
        }

        a, button {
            -webkit-tap-highlight-color: transparent;
        }

        button:focus-visible,
        a:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(96, 165, 250, .55);
            outline-offset: 2px;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            width: 265px;
            height: 100vh;
            height: 100dvh;
            padding: 20px 16px 15px;
            overflow-x: hidden;
            overflow-y: auto;
            color: #fff;
            background:
                radial-gradient(ellipse at 15% 0%, rgba(59, 130, 246, .20), transparent 42%),
                linear-gradient(180deg, var(--sidebar), var(--sidebar-deep));
            border-right: 1px solid rgba(255,255,255,.07);
            box-shadow: 8px 0 28px rgba(4, 15, 32, .08);
            transition: transform .28s ease, width .28s ease;
            scrollbar-width: thin;
        }

        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.2);
            border-radius: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
            padding: 5px 7px 20px;
            border-bottom: 1px solid rgba(255,255,255,.11);
        }

        .brand img {
            width: 47px;
            height: 47px;
            flex-shrink: 0;
            object-fit: contain;
            padding: 4px;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 5px 14px rgba(0,0,0,.12);
        }

        .brand h2 {
            margin: 0;
            color: #fff;
            font-size: 15px;
            font-weight: 850;
            letter-spacing: .45px;
            white-space: nowrap;
        }

        .brand h2 span { color: #69aaff; }

        .brand p {
            margin: 5px 0 0;
            color: #a9bad2;
            font-size: 9px;
            white-space: nowrap;
        }

        .menu-label {
            margin: 25px 10px 10px;
            color: var(--sidebar-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.45px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 46px;
            margin: 0 0 5px;
            padding: 7px 10px;
            border: 1px solid transparent;
            border-radius: 12px;
            color: var(--sidebar-text);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.085);
            transform: translateX(2px);
        }

        .nav-link.active {
            color: #fff;
            background: linear-gradient(115deg, #1d5de0, #347cf3);
            border-color: rgba(255,255,255,.15);
            box-shadow: 0 7px 18px rgba(37,99,235,.25);
        }

        .nav-icon {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 10px;
            color: #dceaff;
            background: rgba(255,255,255,.09);
            font-size: 16px;
        }

        .nav-link.active .nav-icon {
            color: #fff;
            background: rgba(255,255,255,.19);
        }

        .sidebar-bottom {
            flex-shrink: 0;
            margin-top: auto;
            padding-top: 13px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .account {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 9px 8px 12px;
        }

        .account-avatar {
            display: grid;
            place-items: center;
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            font-size: 15px;
            font-weight: 850;
        }

        .account-info { min-width: 0; }

        .account strong {
            display: block;
            max-width: 165px;
            overflow: hidden;
            color: #fff;
            font-size: 11px;
            font-weight: 750;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .account small {
            display: block;
            margin-top: 3px;
            color: var(--sidebar-muted);
            font-size: 9px;
        }

        .logout {
            width: 100%;
            min-height: 41px;
            padding: 10px 12px;
            border: 1px solid rgba(248,113,113,.28);
            border-radius: 11px;
            color: #fecaca;
            background: rgba(185,28,28,.12);
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .logout:hover {
            color: #fff;
            background: #b91c1c;
        }

        /* KONTEN UTAMA */
        .main {
            min-width: 0;
            min-height: 100vh;
            margin-left: 265px;
            padding: 25px 30px 12px;
            transition: margin-left .28s ease;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 72px;
            padding: 12px 17px;
            margin-bottom: 25px;
            border: 1px solid rgba(96, 165, 250, .25);
            border-radius: 15px;
            color: #f8fafc;
            background: linear-gradient(135deg, #101d35, #172b4d);
            box-shadow: 0 5px 20px rgba(5, 15, 35, .18);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .page-heading { min-width: 0; }

        .topbar h1 {
            margin: 0 0 5px;
            color: #f8fafc;
            font-size: clamp(19px, 2vw, 25px);
            font-weight: 800;
            letter-spacing: -.45px;
        }

        .topbar p {
            margin: 0;
            color: #a9bdd8;
            font-size: 11px;
            line-height: 1.6;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-left: auto;
            flex-shrink: 0;
        }

        .icon-button {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 12px;
            color: #eaf2ff;
            background: rgba(255,255,255,.08);
            font-size: 18px;
            cursor: pointer;
            transition: .2s ease;
        }

        .icon-button:hover {
            color: #fff;
            background: rgba(59, 130, 246, .25);
            border-color: #60a5fa;
            transform: translateY(-1px);
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
            padding: 6px 11px 6px 7px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 13px;
            color: #f8fafc;
            background: rgba(255,255,255,.07);
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            border-radius: 10px;
            color: #93c5fd;
            background: rgba(59,130,246,.2);
            font-size: 14px;
            font-weight: 850;
        }

        .user-box strong {
            display: block;
            max-width: 145px;
            overflow: hidden;
            color: #fff;
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-box span {
            display: block;
            margin-top: 3px;
            color: #a9bdd8;
            font-size: 9px;
        }

        /* NOTIFIKASI */
        .notification-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .notification-button {
            position: relative;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            display: grid;
            place-items: center;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border: 2px solid #101d33;
            border-radius: 20px;
            color: #fff;
            background: #ef4444;
            box-shadow: 0 2px 8px rgba(239, 68, 68, .35);
            font-size: 9px;
            font-weight: 800;
        }

        .notification-dropdown {
            position: absolute;
            z-index: 1100;
            top: calc(100% + 12px);
            right: 0;
            width: 350px;
            max-width: calc(100vw - 30px);
            overflow: hidden;
            display: none;
            border: 1px solid #2c4568;
            border-radius: 15px;
            color: #f1f5f9;
            background: #101d33;
            box-shadow: 0 15px 40px rgba(0,0,0,.4);
        }

        .notification-dropdown.show {
            display: block;
            animation: notificationAppear .18s ease;
        }

        @keyframes notificationAppear {
            from { opacity: 0; transform: translateY(-7px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px;
            border-bottom: 1px solid #2c4568;
            background: #172b49;
        }

        .notification-header strong {
            color: #f8fafc;
            font-size: 13px;
        }

        .notification-header span {
            color: #a9bdd8;
            font-size: 10px;
        }

        .notification-list {
            max-height: 350px;
            overflow-y: auto;
        }

        .notification-item {
            display: block;
            padding: 13px 15px;
            border-bottom: 1px solid #263b59;
            color: #f1f5f9;
            text-decoration: none;
            transition: background .2s ease;
        }

        .notification-item:hover,
        .notification-item.unread {
            background: #1c3558;
        }

        .notification-item strong {
            display: block;
            margin-bottom: 5px;
            color: #f8fafc;
            font-size: 12px;
        }

        .notification-item p {
            margin: 0 0 7px;
            color: #a9bdd8;
            font-size: 11px;
            line-height: 1.6;
        }

        .notification-item small {
            color: #a9bdd8;
            font-size: 9px;
        }

        .notification-level {
            display: inline-block;
            margin-bottom: 6px;
            padding: 3px 7px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 800;
        }

        .level-ringan {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .level-sedang {
            color: #92400e;
            background: #fef3c7;
        }

        .level-besar {
            color: #b91c1c;
            background: #fee2e2;
        }

        .notification-empty {
            padding: 27px 15px;
            color: #a9bdd8;
            font-size: 11px;
            text-align: center;
        }

        .notification-footer {
            padding: 11px 15px;
            border-top: 1px solid #2c4568;
            background: #172b49;
            text-align: center;
        }

        .notification-footer button {
            padding: 8px 12px;
            border: 0;
            border-radius: 8px;
            color: #93c5fd;
            background: rgba(59,130,246,.15);
            font-size: 10px;
            font-weight: 750;
            cursor: pointer;
        }

        .notification-footer button:hover {
            color: #dbeafe;
            background: rgba(59,130,246,.28);
        }

        /* KOMPONEN UMUM */
        .welcome {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 28px 30px;
            margin-bottom: 21px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 18px;
            color: #fff;
            background: linear-gradient(115deg, #102b50 0%, #174b9e 52%, #2563eb 100%);
            box-shadow: 0 12px 28px rgba(37,99,235,.16);
        }

        .welcome::after {
            position: absolute;
            z-index: -1;
            top: -75px;
            right: -35px;
            width: 230px;
            height: 230px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 50%;
            box-shadow: 0 0 0 25px rgba(255,255,255,.035), 0 0 0 55px rgba(255,255,255,.025);
            content: "";
        }

        .welcome h2 {
            margin: 0 0 8px;
            font-size: 21px;
            font-weight: 800;
        }

        .welcome p {
            max-width: 720px;
            margin: 0;
            color: rgba(255,255,255,.88);
            font-size: 12px;
            line-height: 1.8;
        }

        .panel, .item-card {
            padding: 23px;
            margin-bottom: 18px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--text);
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .section-heading { margin-bottom: 18px; }

        .section-heading h2 {
            margin: 0 0 5px;
            color: var(--text);
            font-size: 17px;
            font-weight: 800;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .item-card h3 {
            margin: 0 0 9px;
            color: var(--text);
            font-size: 15px;
            font-weight: 800;
        }

        .item-card p {
            margin: 0 0 15px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(110deg, #1d4ed8, #3478ef);
            box-shadow: 0 5px 13px rgba(37,99,235,.16);
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn:hover {
            color: #fff;
            filter: brightness(1.04);
            transform: translateY(-1px);
        }

        .btn-secondary {
            color: var(--text);
            background: var(--surface-soft);
            border-color: var(--border);
            box-shadow: none;
        }

        .btn-secondary:hover {
            color: var(--primary);
            background: var(--primary-soft);
            border-color: var(--primary);
        }

        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: var(--text);
            font-size: 12px;
            font-weight: 750;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            background: var(--input-bg);
            font-size: 13px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        .form-control[readonly] { background: var(--surface-soft); }

        .alert {
            padding: 13px 15px;
            margin-bottom: 17px;
            border: 1px solid transparent;
            border-radius: 11px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border-color: #bbf7d0;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border-color: #fecaca;
        }

        .empty {
            padding: 34px 22px;
            border: 1px dashed var(--border);
            border-radius: 14px;
            color: var(--muted);
            background: var(--surface);
            text-align: center;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text);
            background: var(--surface);
            font-size: 12px;
        }

        th, td {
            padding: 12px 13px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: var(--table-head-text);
            background: var(--table-head);
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: var(--surface-hover); }

        .footer {
            padding: 24px 10px 13px;
            color: var(--muted);
            font-size: 10px;
            text-align: center;
        }

        /* MODE GELAP */
        html[data-theme="dark"] .panel,
        html[data-theme="dark"] .item-card,
        html[data-theme="dark"] .empty,
        html[data-theme="dark"] .table-wrap {
            background-color: var(--surface);
            border-color: var(--border);
        }

        html[data-theme="dark"] .alert-success {
            color: #a7f3c0;
            background: #123b2b;
            border-color: #1d6244;
        }

        html[data-theme="dark"] .alert-error {
            color: #fecaca;
            background: #451d27;
            border-color: #71313d;
        }

        html[data-theme="dark"] .card,
        html[data-theme="dark"] .card-body,
        html[data-theme="dark"] .card-header,
        html[data-theme="dark"] .card-footer,
        html[data-theme="dark"] .modal-content,
        html[data-theme="dark"] .modal-header,
        html[data-theme="dark"] .modal-body,
        html[data-theme="dark"] .modal-footer,
        html[data-theme="dark"] .dropdown-menu,
        html[data-theme="dark"] .list-group-item,
        html[data-theme="dark"] .accordion-item,
        html[data-theme="dark"] .accordion-body,
        html[data-theme="dark"] .popover {
            color: var(--text) !important;
            background-color: var(--surface) !important;
            border-color: var(--border) !important;
        }

        html[data-theme="dark"] .bg-white,
        html[data-theme="dark"] .bg-light,
        html[data-theme="dark"] .table-light {
            color: var(--text) !important;
            background-color: var(--surface-soft) !important;
        }

        html[data-theme="dark"] .text-dark,
        html[data-theme="dark"] .text-body {
            color: var(--text) !important;
        }

        html[data-theme="dark"] .text-muted {
            color: var(--muted) !important;
        }

        html[data-theme="dark"] input,
        html[data-theme="dark"] select,
        html[data-theme="dark"] textarea,
        html[data-theme="dark"] .form-select,
        html[data-theme="dark"] .form-control {
            color: var(--text) !important;
            background-color: var(--input-bg) !important;
            border-color: var(--border) !important;
        }

        html[data-theme="dark"] input::placeholder,
        html[data-theme="dark"] textarea::placeholder {
            color: var(--muted) !important;
        }

        html[data-theme="dark"] table,
        html[data-theme="dark"] td {
            color: var(--text);
            border-color: var(--border) !important;
        }

        html[data-theme="dark"] th {
            color: var(--table-head-text) !important;
            background: var(--table-head) !important;
        }

        html[data-theme="dark"] tbody tr:hover {
            background: var(--surface-hover) !important;
        }

        html[data-theme="dark"] .history-hero,
        html[data-theme="dark"] .history-summary,
        html[data-theme="dark"] .history-panel,
        html[data-theme="dark"] .history-mobile-card,
        html[data-theme="dark"] .detail-panel,
        html[data-theme="dark"] .answer-card,
        html[data-theme="dark"] .summary-card,
        html[data-theme="dark"] .info-card,
        html[data-theme="dark"] .profile-card,
        html[data-theme="dark"] .survey-card,
        html[data-theme="dark"] .violation-card,
        html[data-theme="dark"] .profile-container,
        html[data-theme="dark"] .survey-container {
            color: var(--text) !important;
            background-color: var(--surface) !important;
            border-color: var(--border) !important;
        }

        html[data-theme="dark"] hr {
            border-color: var(--border) !important;
        }

        html[data-theme="dark"] option {
            color: var(--text);
            background: var(--surface);
        }

        /* SIDEBAR DESKTOP */
        body.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-collapsed .main {
            margin-left: 0;
        }

        /* OVERLAY */
        .mobile-overlay {
            position: fixed;
            inset: 0;
            z-index: 900;
            display: none;
            background: rgba(3, 10, 22, .52);
            backdrop-filter: blur(2px);
        }

        body.mobile-sidebar-open .mobile-overlay {
            display: block;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .main {
                padding-right: 22px;
                padding-left: 22px;
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            body.mobile-sidebar-open .sidebar {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
                padding: 21px 22px 10px;
            }

            body.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
            }
        }

        @media (min-width: 901px) {
            .mobile-overlay {
                display: none !important;
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 16px 13px 8px;
            }

            .topbar {
                align-items: flex-start;
                gap: 8px;
                padding: 10px;
                margin-bottom: 19px;
            }

            .topbar-left { gap: 9px; }
            .topbar h1 { font-size: 18px; }
            .topbar p { max-width: 180px; font-size: 10px; }
            .topbar-actions { gap: 6px; }
            .icon-button { width: 38px; height: 38px; }
            .user-box { display: none; }

            .notification-dropdown {
                position: fixed;
                top: 75px;
                right: 12px;
                width: 340px;
                max-width: calc(100vw - 24px);
            }

            .grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .welcome {
                padding: 22px 20px;
                border-radius: 15px;
            }

            .welcome h2 { font-size: 18px; }
            .welcome p { font-size: 11px; }

            .panel, .item-card {
                padding: 17px;
                border-radius: 13px;
            }

            .section-heading h2 { font-size: 16px; }
            th, td { padding: 10px; }
            .footer { padding-top: 19px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body>
@php
    $murid = auth()->user();

    $namaMurid = $murid->nama ?? 'Siswa';

    $inisialMurid = \Illuminate\Support\Str::upper(
        \Illuminate\Support\Str::substr($namaMurid, 0, 1)
    );

    $jumlahNotifikasi = $murid->unreadNotifications()->count();

    $daftarNotifikasi = $murid
        ->notifications()
        ->latest()
        ->take(8)
        ->get();
@endphp

<div class="mobile-overlay" id="mobileOverlay" aria-hidden="true"></div>

<aside class="sidebar" id="sidebar" aria-label="Navigasi siswa">
    <div class="brand">
        <img src="{{ asset('images/logo-smaknis.png') }}" alt="Logo SMAKNIS">
        <div>
            <h2>SURVEI <span>SMAKNIS</span></h2>
            <p>Sistem Informasi Survei Sekolah</p>
        </div>
    </div>

    <p class="menu-label">Menu Siswa</p>

    <nav aria-label="Menu utama siswa">
        <a href="{{ url('/murid') }}"
           class="nav-link {{ request()->is('murid') ? 'active' : '' }}"
           @if(request()->is('murid')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">⌂</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('murid.surveys.index') }}"
           class="nav-link {{ request()->routeIs('murid.surveys.index') || request()->routeIs('murid.surveys.show') ? 'active' : '' }}"
           @if(request()->routeIs('murid.surveys.index') || request()->routeIs('murid.surveys.show')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">▤</span>
            <span>Survei Tersedia</span>
        </a>

        <a href="{{ route('murid.surveys.index') }}"
           class="nav-link">
            <span class="nav-icon" aria-hidden="true">✎</span>
            <span>Mengisi Survei</span>
        </a>

        <a href="{{ route('murid.surveys.completed') }}"
           class="nav-link {{ request()->routeIs('murid.surveys.completed') ? 'active' : '' }}"
           @if(request()->routeIs('murid.surveys.completed')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">✓</span>
            <span>Survei Selesai</span>
        </a>

        <a href="{{ route('murid.surveys.history') }}"
           class="nav-link {{ request()->routeIs('murid.surveys.history') ? 'active' : '' }}"
           @if(request()->routeIs('murid.surveys.history')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">◷</span>
            <span>Riwayat Survei</span>
        </a>

        <a href="{{ route('saran-sarana.create') }}"
           class="nav-link {{ request()->routeIs('saran-sarana.*') ? 'active' : '' }}"
           @if(request()->routeIs('saran-sarana.*')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">✉</span>
            <span>Saran &amp; Sarana</span>
        </a>

        <a href="{{ route('murid.pelanggaran.index') }}"
           class="nav-link {{ request()->routeIs('murid.pelanggaran.*') ? 'active' : '' }}"
           @if(request()->routeIs('murid.pelanggaran.*')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">⚠</span>
            <span>Pelanggaran Saya</span>
        </a>
    </nav>

    <p class="menu-label">Pengaturan Akun</p>

    <nav aria-label="Pengaturan akun">
        <a href="{{ route('murid.profile.edit') }}"
           class="nav-link {{ request()->routeIs('murid.profile.*') ? 'active' : '' }}"
           @if(request()->routeIs('murid.profile.*')) aria-current="page" @endif>
            <span class="nav-icon" aria-hidden="true">♙</span>
            <span>Profil</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="account">
            <div class="account-avatar">{{ $inisialMurid }}</div>
            <div class="account-info">
                <strong title="{{ $namaMurid }}">{{ $namaMurid }}</strong>
                <small>Akun Siswa</small>
            </div>
        </div>

        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button class="logout" type="submit">↪ Keluar dari Akun</button>
        </form>
    </div>
</aside>

<main class="main" id="mainContent">

    <header class="topbar">
        <div class="topbar-left">
            <button type="button"
                    class="icon-button"
                    id="sidebarToggle"
                    aria-label="Buka atau tutup menu"
                    aria-controls="sidebar"
                    aria-expanded="false"
                    title="Menu navigasi">
                <span aria-hidden="true">☰</span>
            </button>

            <div class="page-heading">
                <h1>@yield('page-title')</h1>
                <p>@yield('page-description')</p>
            </div>
        </div>

        <div class="topbar-actions">

            <div class="notification-wrapper" id="notificationWrapper">
                <button type="button"
                        class="icon-button notification-button"
                        id="notificationToggle"
                        aria-label="Buka notifikasi"
                        aria-expanded="false"
                        aria-controls="notificationDropdown"
                        title="Notifikasi">

                    <span aria-hidden="true">🔔</span>

                    @if($jumlahNotifikasi > 0)
                        <span class="notification-badge">
                            {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                        </span>
                    @endif
                </button>

                <div class="notification-dropdown" id="notificationDropdown">

                    <div class="notification-header">
                        <div>
                            <strong>Notifikasi</strong>
                            <br>
                            <span>{{ $jumlahNotifikasi }} belum dibaca</span>
                        </div>
                        <span aria-hidden="true">🔔</span>
                    </div>

                    <div class="notification-list">
                        @forelse($daftarNotifikasi as $notif)
                            @php
                                $data = $notif->data;
                                $level = $data['level'] ?? 'ringan';

                                if (!in_array($level, ['ringan', 'sedang', 'besar'])) {
                                    $level = 'ringan';
                                }
                            @endphp

                            <a href="{{ route('murid.notifikasi.read', ['notification' => $notif->id]) }}"
                               class="notification-item {{ $notif->read_at ? '' : 'unread' }}">

                                <span class="notification-level level-{{ $level }}">
                                    {{ strtoupper($level) }}
                                </span>

                                <strong>
                                    {{ $data['judul'] ?? 'Notifikasi SMAKNIS' }}
                                </strong>

                                <p>
                                    {{ $data['pesan'] ?? 'Ada informasi baru untuk kamu.' }}
                                </p>

                                <small>{{ $notif->created_at->diffForHumans() }}</small>
                            </a>
                        @empty
                            <div class="notification-empty">
                                <div style="font-size:25px; margin-bottom:8px;">♧</div>
                                Belum ada notifikasi.
                            </div>
                        @endforelse
                    </div>

                    @if($daftarNotifikasi->whereNull('read_at')->isNotEmpty())
                        <div class="notification-footer">
                            <form method="POST" action="{{ route('murid.notifikasi.read-all') }}">
                                @csrf
                                <button type="submit">
                                    Tandai semua sudah dibaca
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <button type="button"
                    class="icon-button"
                    id="themeToggle"
                    aria-label="Ganti mode terang atau gelap"
                    aria-pressed="false"
                    title="Ganti tema">
                <span id="themeIcon" aria-hidden="true">☾</span>
            </button>

            <div class="user-box">
                <div class="avatar">{{ $inisialMurid }}</div>
                <div>
                    <strong title="{{ $namaMurid }}">{{ $namaMurid }}</strong>
                    <span>Siswa SMAKNIS</span>
                </div>
            </div>

        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

    <footer class="footer">
        &copy; {{ date('Y') }} Survei SMAKNIS. Seluruh hak cipta dilindungi.
    </footer>
</main>

@include('components.notifikasi')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const root = document.documentElement;

    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');

    const sidebarToggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('mobileOverlay');
    const sidebar = document.getElementById('sidebar');

    const notificationToggle = document.getElementById('notificationToggle');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationWrapper = document.getElementById('notificationWrapper');

    const mobileBreakpoint = 900;
    const isMobile = () => window.innerWidth <= mobileBreakpoint;

    /* NOTIFIKASI */
    function closeNotification() {
        if (!notificationToggle || !notificationDropdown) return;

        notificationDropdown.classList.remove('show');
        notificationToggle.setAttribute('aria-expanded', 'false');
    }

    function toggleNotification() {
        if (!notificationToggle || !notificationDropdown) return;

        const isOpen = notificationDropdown.classList.toggle('show');

        notificationToggle.setAttribute('aria-expanded', String(isOpen));
    }

    if (notificationToggle && notificationDropdown && notificationWrapper) {
        notificationToggle.addEventListener('click', function (event) {
            event.stopPropagation();
            toggleNotification();
        });

        notificationDropdown.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function (event) {
            if (!notificationWrapper.contains(event.target)) {
                closeNotification();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeNotification();
            }
        });
    }

    /* TEMA GELAP DAN TERANG */
    function applyTheme(theme) {
        const selectedTheme = theme === 'dark' ? 'dark' : 'light';

        root.setAttribute('data-theme', selectedTheme);

        try {
            localStorage.setItem('murid-theme', selectedTheme);
        } catch (error) {
            // Tema tetap diterapkan untuk sesi halaman ini.
        }

        if (themeIcon) {
            themeIcon.textContent = selectedTheme === 'dark' ? '☀' : '☾';
        }

        if (themeToggle) {
            themeToggle.setAttribute(
                'aria-pressed',
                String(selectedTheme === 'dark')
            );

            themeToggle.setAttribute(
                'aria-label',
                selectedTheme === 'dark'
                    ? 'Aktifkan mode terang'
                    : 'Aktifkan mode gelap'
            );

            themeToggle.title = selectedTheme === 'dark'
                ? 'Aktifkan mode terang'
                : 'Aktifkan mode gelap';
        }
    }

    if (themeToggle) {
        applyTheme(root.getAttribute('data-theme') || 'light');

        themeToggle.addEventListener('click', function () {
            const currentTheme = root.getAttribute('data-theme');

            applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
    }

    /* SIDEBAR */
    function closeMobileSidebar() {
        body.classList.remove('mobile-sidebar-open');

        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', 'false');
        }

        if (overlay) {
            overlay.setAttribute('aria-hidden', 'true');
        }
    }

    function openMobileSidebar() {
        body.classList.add('mobile-sidebar-open');

        if (sidebarToggle) {
            sidebarToggle.setAttribute('aria-expanded', 'true');
        }

        if (overlay) {
            overlay.setAttribute('aria-hidden', 'false');
        }
    }

    if (sidebarToggle && sidebar && overlay) {
        sidebarToggle.addEventListener('click', function () {
            if (isMobile()) {
                if (body.classList.contains('mobile-sidebar-open')) {
                    closeMobileSidebar();
                } else {
                    openMobileSidebar();
                }

                return;
            }

            body.classList.toggle('sidebar-collapsed');

            try {
                localStorage.setItem(
                    'murid-sidebar-collapsed',
                    body.classList.contains('sidebar-collapsed') ? '1' : '0'
                );
            } catch (error) {
                // Status sidebar tetap berlaku sampai halaman dimuat ulang.
            }
        });

        overlay.addEventListener('click', closeMobileSidebar);

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (isMobile()) {
                    closeMobileSidebar();
                }
            });
        });

        try {
            if (
                !isMobile() &&
                localStorage.getItem('murid-sidebar-collapsed') === '1'
            ) {
                body.classList.add('sidebar-collapsed');
            }
        } catch (error) {
            // Gunakan sidebar terbuka jika localStorage tidak tersedia.
        }

        window.addEventListener('resize', function () {
            if (isMobile()) {
                body.classList.remove('sidebar-collapsed');
            } else {
                closeMobileSidebar();
            }
        });
    }

    /* TOMBOL ESCAPE */
    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            body.classList.contains('mobile-sidebar-open')
        ) {
            closeMobileSidebar();

            if (sidebarToggle) {
                sidebarToggle.focus();
            }
        }
    });
});
</script>

</body>
</html>