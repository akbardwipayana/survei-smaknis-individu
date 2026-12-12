<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>Profil Administrator | SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @include('profile.shared-style')

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f3f6fb;
            color: #172b4d;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .main {
            min-height: 100vh;
            margin-left: 260px;
            padding: 32px;
            transition: .25s ease;
        }

        .profile-shell { max-width: 1250px; margin: auto; }

        .profile-page-heading {
            margin-bottom: 23px;
        }

        .profile-page-heading h1 {
            margin: 0 0 7px;
            color: var(--text, #172b4d);
            font-size: 25px;
            font-weight: 850;
        }

        .profile-page-heading p {
            margin: 0;
            color: var(--muted, #718096);
            font-size: 13px;
        }

        .profile-banner {
            background: linear-gradient(120deg, #102b50, #1d5590);
        }

        .profile-banner,
        .profile-card,
        .panel {
            min-width: 0;
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: inherit;
        }

        .profile-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 11px;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            transition: .2s ease;
        }

        .profile-edit:hover {
            color: #fff;
            background: var(--accent-dark);
            transform: translateY(-2px);
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        @media(max-width: 900px) {
            .main { margin-left: 0; padding: 88px 20px 25px; }
        }

        @media(max-width: 550px) {
            .main { padding: 82px 13px 20px; }
            .profile-page-heading h1 { font-size: 21px; }
        }
    </style>
</head>

<body>
@php
    $admin = $admin ?? auth()->user();

    $namaAdmin = $admin->nama ?? 'Administrator';
    $inisialAdmin = mb_strtoupper(mb_substr(trim($namaAdmin), 0, 1));
    $emailAdmin = $admin->email ?: 'Belum diisi';
    $nisAdmin = $admin->nis ?: 'Tidak tersedia';
    $teleponAdmin = $admin->no_hp ?: 'Belum diisi';
    $bioAdmin = $admin->bio ?: 'Belum ada deskripsi profil.';

    $alamatAdmin = collect([
        $admin->alamat_kampung,
        $admin->alamat_rt ? 'RT '.$admin->alamat_rt : null,
        $admin->alamat_rw ? 'RW '.$admin->alamat_rw : null,
        $admin->alamat_desa,
        $admin->alamat_kecamatan,
        $admin->alamat_kabupaten,
        $admin->alamat_provinsi,
        $admin->alamat_kode_pos
    ])->filter()->implode(', ');

    $tanggalBergabung = $admin->created_at
        ? $admin->created_at->translatedFormat('d F Y')
        : '-';

    $tanggalDiperbarui = $admin->updated_at
        ? $admin->updated_at->translatedFormat('d F Y')
        : '-';

    $emailTerverifikasi = !empty($admin->email_verified_at);
@endphp

@include('layouts.sidebar', ['active' => 'profile'])

<main class="main">
    <div class="profile-shell role-admin">

        <div class="profile-page-heading">
            <h1>Profil Administrator</h1>
            <p>Informasi identitas dan pengelolaan akun administrator SMAKNIS.</p>
        </div>

        <section class="profile-banner">
            <div class="profile-top">
                <div class="profile-photo">
                    @if($admin->foto_profil)
                        <img src="{{ asset('storage/'.$admin->foto_profil) }}" alt="Foto profil administrator">
                    @else
                        <div class="profile-initial">{{ $inisialAdmin }}</div>
                    @endif
                </div>

                <div class="profile-banner-info">
                    <h2>{{ $namaAdmin }}</h2>
                    <p>Administrator Sistem Survei SMAKNIS</p>
                    <span class="role-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        Administrator
                    </span>
                </div>
            </div>
        </section>

        @if(session('success'))
            <div class="profile-alert success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="profile-alert error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="profile-layout">

            <div class="profile-column">

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-user-shield"></i></div>
                        <div>
                            <h3 class="panel-title">Informasi Akun</h3>
                            <p class="panel-description">Identitas akun administrator.</p>
                        </div>
                    </div>

                    <div class="account-info">
                        <div class="account-item">
                            <span class="account-label">Nama Lengkap</span>
                            <strong class="account-value">{{ $namaAdmin }}</strong>
                        </div>
                        <div class="account-item">
                            <span class="account-label">Email</span>
                            <strong class="account-value">{{ $emailAdmin }}</strong>
                        </div>
                        <div class="account-item">
                            <span class="account-label">NIS / ID</span>
                            <strong class="account-value">{{ $nisAdmin }}</strong>
                        </div>
                        <div class="account-item">
                            <span class="account-label">Nomor Telepon</span>
                            <strong class="account-value">{{ $teleponAdmin }}</strong>
                        </div>
                        <div class="account-item">
                            <span class="account-label">Role Akun</span>
                            <strong class="account-value">Administrator</strong>
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-calendar-check"></i></div>
                        <div>
                            <h3 class="panel-title">Status Akun</h3>
                            <p class="panel-description">Informasi status dan riwayat akun.</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Status akun</span>
                        <strong class="status-active">Aktif</strong>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Verifikasi email</span>
                        <strong class="{{ $emailTerverifikasi ? 'status-active' : 'status-pending' }}">
                            {{ $emailTerverifikasi ? 'Terverifikasi' : 'Belum diverifikasi' }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Bergabung sejak</span>
                        <strong class="info-value">{{ $tanggalBergabung }}</strong>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Terakhir diperbarui</span>
                        <strong class="info-value">{{ $tanggalDiperbarui }}</strong>
                    </div>
                </section>

            </div>

            <div class="profile-column">

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-key"></i></div>
                        <div>
                            <h3 class="panel-title">Hak Akses Administrator</h3>
                            <p class="panel-description">Kewenangan pengelolaan sistem SMAKNIS.</p>
                        </div>
                    </div>

                    @foreach([
                        'Mengelola akun Admin, Guru, dan Murid',
                        'Mengelola kategori dan data survei',
                        'Mengelola pertanyaan dan opsi jawaban',
                        'Memantau hasil dan laporan survei',
                        'Mengelola saran, kritik, dan sarana',
                        'Mengelola pengaturan serta akses sistem',
                        'Memantau pelanggaran survei'
                    ] as $akses)
                        <div class="access-item">
                            <span class="access-check"><i class="fa-solid fa-check"></i></span>
                            <span>{{ $akses }}</span>
                        </div>
                    @endforeach

                    <p class="access-note">
                        Administrator memiliki kewenangan pengelolaan sistem sesuai aturan aplikasi.
                    </p>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-address-card"></i></div>
                        <div>
                            <h3 class="panel-title">Informasi Pribadi</h3>
                            <p class="panel-description">Kontak dan alamat administrator.</p>
                        </div>
                    </div>

                    <div class="details-grid">
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <strong class="info-value">{{ $emailAdmin }}</strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Nomor Telepon</span>
                            <strong class="info-value">{{ $teleponAdmin }}</strong>
                        </div>
                        <div class="info-item full">
                            <span class="info-label">Alamat</span>
                            <strong class="info-value">{{ $alamatAdmin ?: 'Belum diisi' }}</strong>
                        </div>
                        <div class="info-item full">
                            <span class="info-label">Bio</span>
                            <div class="bio-box">{{ $bioAdmin }}</div>
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-lock"></i></div>
                        <div>
                            <h3 class="panel-title">Keamanan Akun</h3>
                            <p class="panel-description">Pengaturan keamanan administrator.</p>
                        </div>
                    </div>

                    <div class="security-note">
                        <div class="security-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <strong>Jaga keamanan akun Anda</strong>
                            <p>Gunakan password yang kuat dan jangan membagikan informasi login kepada orang lain.</p>
                        </div>
                    </div>

                    <a href="{{ route('admin.profile.setting') }}" class="profile-edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit Profil dan Pengaturan Akun
                    </a>
                </section>

            </div>
        </div>

        <div class="profile-footer">
            <span>© {{ date('Y') }} SMAKNIS</span>
            <span>Halaman Profil Administrator</span>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>