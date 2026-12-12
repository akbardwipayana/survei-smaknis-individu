@extends('layouts.murid')

@section('title', 'Profil Siswa')
@section('page-title', 'Profil Siswa')
@section('page-description', 'Informasi akun siswa SMAKNIS')

@section('content')

@php
    $user = auth()->user();
    $nama = $user->nama ?? 'Siswa';
    $inisial = mb_strtoupper(mb_substr(trim($nama), 0, 1));

    $alamat = collect([
        $user->alamat_kampung,
        $user->alamat_rt ? 'RT '.$user->alamat_rt : null,
        $user->alamat_rw ? 'RW '.$user->alamat_rw : null,
        $user->alamat_desa,
        $user->alamat_kecamatan,
        $user->alamat_kabupaten,
        $user->alamat_provinsi,
        $user->alamat_kode_pos,
    ])->filter()->implode(', ');
@endphp

@include('profile.shared-style')

<style>
    .profile-shell.role-murid {
        --page-bg: var(--bg);
        --card-bg: var(--surface);
        --surface-bg: var(--surface-soft);
        --text-main: var(--text);
        --text-muted: var(--muted);
        --border-color: var(--border);
        --accent: var(--primary);
        --accent-dark: var(--primary-hover);
    }

    .profile-shell.role-murid .profile-banner {
        background: linear-gradient(120deg, #174a78, #1686a5, #25a6a0);
    }

    .profile-shell.role-murid .profile-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: inherit;
    }

    .profile-shell.role-murid .profile-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .profile-shell.role-murid .profile-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 11px 17px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .2s ease;
    }

    .profile-shell.role-murid .profile-action-primary {
        background: var(--accent);
        color: #fff;
    }

    .profile-shell.role-murid .profile-action-primary:hover {
        background: var(--accent-dark);
        color: #fff;
        transform: translateY(-2px);
    }

    .profile-shell.role-murid .profile-action-secondary {
        background: var(--card-bg);
        color: var(--text-main);
        border: 1px solid var(--border-color);
    }

    .profile-shell.role-murid .profile-action-secondary:hover {
        border-color: var(--accent);
        color: var(--accent);
    }

    .profile-shell.role-murid .profile-detail {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .profile-shell.role-murid .profile-detail-item {
        min-width: 0;
        padding: 14px;
        border: 1px solid var(--border-color);
        border-radius: 11px;
        background: var(--surface-bg);
    }

    .profile-shell.role-murid .profile-detail-label {
        display: block;
        margin-bottom: 7px;
        color: var(--text-muted);
        font-size: 10px;
        font-weight: 800;
    }

    .profile-shell.role-murid .profile-detail-value {
        display: block;
        color: var(--text-main);
        font-size: 13px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .profile-shell.role-murid .profile-message {
        padding: 13px 16px;
        margin-bottom: 16px;
        border-radius: 10px;
        font-size: 13px;
    }

    .profile-shell.role-murid .profile-message.success {
        background: #dcfce7;
        color: #166534;
    }

    .profile-shell.role-murid .profile-message.error {
        background: #fee2e2;
        color: #991b1b;
    }

    html[data-theme="dark"] .profile-shell.role-murid .profile-message.success {
        background: #123b2b;
        color: #a7f3c0;
    }

    html[data-theme="dark"] .profile-shell.role-murid .profile-message.error {
        background: #451d27;
        color: #fecaca;
    }

    @media(max-width: 600px) {
        .profile-shell.role-murid .profile-detail {
            grid-template-columns: 1fr;
        }

        .profile-shell.role-murid .profile-actions,
        .profile-shell.role-murid .profile-action-btn {
            width: 100%;
        }
    }
</style>

<div class="profile-shell role-murid">

    @if(session('success'))
        <div class="profile-message success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="profile-message error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="profile-message error">
            <strong>Terjadi kesalahan:</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="profile-banner">
        <div class="profile-top">
            <div class="profile-photo">
                @if($user->foto_profil)
                    <img src="{{ asset('storage/'.$user->foto_profil) }}"
                         alt="Foto profil siswa">
                @else
                    <div class="profile-initial">{{ $inisial }}</div>
                @endif
            </div>

            <div class="profile-banner-info">
                <h2>{{ $nama }}</h2>
                <p class="profile-subtitle">Profil akun siswa SMAKNIS</p>

                <span class="role-badge">
                    <i class="fa-solid fa-graduation-cap"></i>
                    SISWA SMAKNIS
                </span>

                <div class="profile-status">
                    <span></span> Akun Siswa
                </div>
            </div>
        </div>

        <div class="banner-label">STUDENT PROFILE</div>
    </section>

    <div class="profile-actions">
        <a href="{{ route('murid.profile.setting') }}"
           class="profile-action-btn profile-action-primary">
            <i class="fa-solid fa-gear"></i>
            Pengaturan Akun
        </a>

        <a href="{{ route('murid.profile.edit') }}"
           class="profile-action-btn profile-action-secondary">
            <i class="fa-solid fa-rotate"></i>
            Muat Ulang Profil
        </a>
    </div>

    <div class="profile-layout">

        <div class="profile-column">

            <section class="panel">
                <div class="panel-heading">
                    <div class="panel-icon">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <h3 class="panel-title">Informasi Akun</h3>
                        <p class="panel-description">
                            Identitas akun siswa yang terdaftar.
                        </p>
                    </div>
                </div>

                <div class="profile-detail">
                    <div class="profile-detail-item">
                        <span class="profile-detail-label">Nama Lengkap</span>
                        <strong class="profile-detail-value">{{ $nama }}</strong>
                    </div>

                    <div class="profile-detail-item">
                        <span class="profile-detail-label">NIS</span>
                        <strong class="profile-detail-value">
                            {{ $user->nis ?: 'Belum tersedia' }}
                        </strong>
                    </div>

                    <div class="profile-detail-item">
                        <span class="profile-detail-label">Kelas</span>
                        <strong class="profile-detail-value">
                            {{ $user->kelas ?: 'Belum diisi' }}
                        </strong>
                    </div>

                    <div class="profile-detail-item">
                        <span class="profile-detail-label">Email</span>
                        <strong class="profile-detail-value">
                            {{ $user->email ?: 'Belum diisi' }}
                        </strong>
                    </div>

                    <div class="profile-detail-item">
                        <span class="profile-detail-label">Nomor HP</span>
                        <strong class="profile-detail-value">
                            {{ $user->no_hp ?: 'Belum diisi' }}
                        </strong>
                    </div>

                    <div class="profile-detail-item">
                        <span class="profile-detail-label">Role</span>
                        <strong class="profile-detail-value">Murid</strong>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <div class="panel-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3 class="panel-title">Keamanan Akun</h3>
                        <p class="panel-description">
                            Lindungi informasi akun siswa.
                        </p>
                    </div>
                </div>

                <div class="security-note">
                    <div class="security-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div>
                        <strong>Jaga keamanan akun.</strong>
                        Jangan membagikan kata sandi kepada orang lain.
                    </div>
                </div>

                <div class="security-note">
                    <div class="security-icon">
                        <i class="fa-solid fa-gear"></i>
                    </div>
                    <div>
                        <strong>Pengaturan akun.</strong>
                        Kelola informasi pribadi, alamat, foto profil,
                        notifikasi, dan kata sandi melalui menu Pengaturan Akun.
                    </div>
                </div>
            </section>

        </div>

        <div class="profile-column">

            <section class="panel">
                <div class="panel-heading">
                    <div class="panel-icon">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h3 class="panel-title">Alamat Tempat Tinggal</h3>
                        <p class="panel-description">
                            Informasi alamat yang tersimpan pada akun.
                        </p>
                    </div>
                </div>

                <div class="bio-box">
                    {{ $alamat ?: 'Alamat belum dilengkapi. Silakan lengkapi melalui Pengaturan Akun.' }}
                </div>

                <div style="margin-top:16px;">
                    <a href="{{ route('murid.profile.setting') }}"
                       class="profile-action-btn profile-action-primary">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Lengkapi Alamat
                    </a>
                </div>
            </section>

        </div>

    </div>

    <div class="profile-footer">
        © {{ date('Y') }} SMAKNIS — Halaman Profil Siswa
    </div>

</div>

@endsection