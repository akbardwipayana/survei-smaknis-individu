@extends('layouts.murid')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')
@section('page-description', 'Ringkasan aktivitas survei siswa SMAKNIS')

@section('content')
@php
    $nama = auth()->user()->nama ?? 'Siswa';
@endphp

<style>
    .murid-dashboard {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .dashboard-welcome {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(120deg, #102d55, #1761a8);
        box-shadow: 0 12px 30px rgba(16, 45, 85, .14);
    }

    .dashboard-welcome::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: -65px;
        top: -100px;
        border: 35px solid rgba(255,255,255,.08);
        border-radius: 50%;
    }

    .dashboard-welcome h2 {
        position: relative;
        z-index: 1;
        margin: 0 0 9px;
        font-size: clamp(23px, 3vw, 30px);
        font-weight: 800;
    }

    .dashboard-welcome p {
        position: relative;
        z-index: 1;
        max-width: 620px;
        margin: 0;
        color: rgba(255,255,255,.82);
        line-height: 1.7;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .dashboard-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        padding: 21px;
        border: 1px solid var(--border, #e5eaf1);
        border-radius: 18px;
        background: var(--card, #fff);
    }

    .stat-icon {
        display: grid;
        flex: 0 0 48px;
        width: 48px;
        height: 48px;
        place-items: center;
        border-radius: 15px;
        font-size: 21px;
    }

    .stat-icon.blue {
        color: #2563eb;
        background: #eff6ff;
    }

    .stat-icon.green {
        color: #059669;
        background: #ecfdf5;
    }

    .stat-icon.purple {
        color: #7c3aed;
        background: #f5f3ff;
    }

    .stat-label {
        margin-bottom: 5px;
        color: var(--text-secondary, #718096);
        font-size: 12px;
        font-weight: 600;
    }

    .stat-value {
        color: var(--text, #172b4d);
        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
    }

    .dashboard-section-title {
        margin: 0 0 15px;
        color: var(--text, #172b4d);
        font-size: 19px;
        font-weight: 800;
    }

    .dashboard-menu {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .dashboard-menu-card {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 22px;
        border: 1px solid var(--border, #e5eaf1);
        border-radius: 18px;
        background: var(--card, #fff);
        color: inherit;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .dashboard-menu-card:hover {
        transform: translateY(-3px);
        border-color: #93c5fd;
        box-shadow: 0 12px 25px rgba(15, 50, 90, .08);
    }

    .menu-icon {
        display: grid;
        flex: 0 0 48px;
        width: 48px;
        height: 48px;
        place-items: center;
        border-radius: 15px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 21px;
    }

    .menu-content {
        flex: 1;
        min-width: 0;
    }

    .menu-content h3 {
        margin: 2px 0 7px;
        color: var(--text, #172b4d);
        font-size: 16px;
        font-weight: 750;
    }

    .menu-content p {
        margin: 0;
        color: var(--text-secondary, #718096);
        font-size: 13px;
        line-height: 1.6;
    }

    .menu-arrow {
        color: var(--text-secondary, #718096);
        font-size: 20px;
    }

    .dashboard-note {
        padding: 18px 20px;
        border: 1px solid #bfdbfe;
        border-radius: 16px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 13px;
        line-height: 1.7;
    }

    .dashboard-note strong {
        display: block;
        margin-bottom: 4px;
    }

    @media (max-width: 760px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .dashboard-menu {
            grid-template-columns: 1fr;
        }

        .dashboard-welcome {
            padding: 24px;
        }
    }

    @media (max-width: 420px) {
        .dashboard-stat,
        .dashboard-menu-card {
            padding: 17px;
        }

        .stat-icon,
        .menu-icon {
            flex-basis: 43px;
            width: 43px;
            height: 43px;
        }
    }
</style>

<div class="murid-dashboard">

    <section class="dashboard-welcome">
        <h2>Selamat datang, {{ $nama }}!</h2>
        <p>
            Selamat datang di Sistem Survei SMAKNIS. Sampaikan pendapat,
            penilaian, dan masukan melalui survei yang tersedia untuk
            membantu meningkatkan kualitas sekolah.
        </p>
    </section>

    <section>
        <h3 class="dashboard-section-title">Ringkasan Aktivitas</h3>

        <div class="dashboard-stats">
            <div class="dashboard-stat">
                <div class="stat-icon blue">📋</div>
                <div>
                    <div class="stat-label">Survei Tersedia</div>
                    <div class="stat-value">{{ $surveiTersedia ?? 0 }}</div>
                </div>
            </div>

            <div class="dashboard-stat">
                <div class="stat-icon green">✓</div>
                <div>
                    <div class="stat-label">Survei Selesai</div>
                    <div class="stat-value">{{ $surveiSelesai ?? 0 }}</div>
                </div>
            </div>

            <div class="dashboard-stat">
                <div class="stat-icon purple">↗</div>
                <div>
                    <div class="stat-label">Total Riwayat</div>
                    <div class="stat-value">{{ $totalRiwayat ?? 0 }}</div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <h3 class="dashboard-section-title">Menu Siswa</h3>

        <div class="dashboard-menu">
            <a href="{{ route('murid.surveys.index') }}" class="dashboard-menu-card">
                <div class="menu-icon">📝</div>
                <div class="menu-content">
                    <h3>Survei Tersedia</h3>
                    <p>Lihat dan isi survei sekolah yang masih aktif dan belum pernah kamu kerjakan.</p>
                </div>
                <span class="menu-arrow">›</span>
            </a>

            <a href="{{ route('murid.surveys.completed') }}" class="dashboard-menu-card">
                <div class="menu-icon">✓</div>
                <div class="menu-content">
                    <h3>Survei Selesai</h3>
                    <p>Lihat daftar survei yang sudah berhasil kamu kirimkan.</p>
                </div>
                <span class="menu-arrow">›</span>
            </a>

            <a href="{{ route('murid.surveys.history') }}" class="dashboard-menu-card">
                <div class="menu-icon">🕘</div>
                <div class="menu-content">
                    <h3>Riwayat Survei</h3>
                    <p>Periksa catatan aktivitas dan waktu pengisian survei sebelumnya.</p>
                </div>
                <span class="menu-arrow">›</span>
            </a>

            <a href="{{ route('murid.profile.edit') }}" class="dashboard-menu-card">
                <div class="menu-icon">👤</div>
                <div class="menu-content">
                    <h3>Profil Saya</h3>
                    <p>Periksa dan perbarui informasi akun siswa milikmu.</p>
                </div>
                <span class="menu-arrow">›</span>
            </a>
        </div>
    </section>

    <div class="dashboard-note">
        <strong>Informasi Survei</strong>
        Kamu hanya dapat mengisi survei yang berstatus aktif, masih dalam
        periode pengisian, dan belum pernah kamu kirimkan sebelumnya.
    </div>

</div>
@endsection