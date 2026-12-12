<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>Profil Guru | SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @include('profile.shared-style')

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f3f6fb;
            color: #263247;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .main {
            min-height: 100vh;
            margin-left: 260px;
            padding: 32px;
        }

        .profile-shell { max-width: 1250px; margin: auto; }

        .profile-page-heading { margin-bottom: 23px; }

        .profile-page-heading h1 {
            margin: 0 0 7px;
            font-size: 25px;
            font-weight: 850;
            color: var(--text, #172b4d);
        }

        .profile-page-heading p {
            margin: 0;
            color: var(--muted, #718096);
            font-size: 13px;
        }

        .profile-banner {
            background: linear-gradient(120deg, #103b55, #087e75, #249caa);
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
    $guru = $guru ?? auth()->user();

    $namaGuru = $guru->nama ?? $guru->name ?? 'Guru';
    $inisialGuru = mb_strtoupper(mb_substr(trim($namaGuru), 0, 1));

    $emailGuru = $guru->email ?: 'Belum diisi';
    $nisGuru = $guru->nis ?: 'Belum tersedia';
    $teleponGuru = $guru->no_hp ?: 'Belum diisi';
    $kelasGuru = $guru->kelas ?: 'Belum diisi';
    $bioGuru = $guru->bio ?: 'Belum ada deskripsi profil.';

    $alamatGuru = collect([
        $guru->alamat_kampung,
        $guru->alamat_rt ? 'RT '.$guru->alamat_rt : null,
        $guru->alamat_rw ? 'RW '.$guru->alamat_rw : null,
        $guru->alamat_desa,
        $guru->alamat_kecamatan,
        $guru->alamat_kabupaten,
        $guru->alamat_provinsi,
        $guru->alamat_kode_pos
    ])->filter()->implode(', ');

    $tanggalBergabung = $guru->created_at
        ? $guru->created_at->translatedFormat('d F Y')
        : '-';

    $tanggalUpdate = $guru->updated_at
        ? $guru->updated_at->translatedFormat('d F Y')
        : '-';

    $emailTerverifikasi = !empty($guru->email_verified_at);
@endphp

@include('layouts.sidebar', ['active' => 'profile'])

<main class="main">
    <div class="profile-shell role-guru">

        <div class="profile-page-heading">
            <h1>Profil Guru</h1>
            <p>Kelola informasi identitas dan pantau kewenangan akun Guru SMAKNIS.</p>
        </div>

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

        @if($errors->any())
            <div class="profile-alert error">
                <strong>Periksa kembali data berikut:</strong>
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="profile-banner">
            <div class="profile-top">
                <div class="profile-photo">
                    @if($guru->foto_profil)
                        <img src="{{ asset('storage/'.$guru->foto_profil) }}" alt="Foto profil Guru">
                    @else
                        <div class="profile-initial">{{ $inisialGuru }}</div>
                    @endif
                </div>

                <div class="profile-banner-info">
                    <h2>{{ $namaGuru }}</h2>
                    <p>Tenaga Pendidik SMAKNIS</p>
                    <span class="role-badge">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        GURU SMAKNIS
                    </span>
                </div>
            </div>
        </section>

        <div class="profile-layout">

            <div class="profile-column">

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-user"></i></div>
                        <div>
                            <h3 class="panel-title">Informasi Akun</h3>
                            <p class="panel-description">Identitas akun Guru yang terdaftar.</p>
                        </div>
                    </div>

                    <div class="account-info">
                        <div class="account-item">
                            <span class="account-label">NAMA LENGKAP</span>
                            <strong class="account-value">{{ $namaGuru }}</strong>
                        </div>
                        <div class="account-item">
                            <span class="account-label">NIS / NOMOR INDUK</span>
                            <strong class="account-value">{{ $nisGuru }}</strong>
                        </div>
                        <div class="account-item">
                            <span class="account-label">EMAIL</span>
                            <strong class="account-value">{{ $emailGuru }}</strong>
                        </div>
                        <div class="account-item">
                            <span class="account-label">NOMOR TELEPON</span>
                            <strong class="account-value">{{ $teleponGuru }}</strong>
                        </div>
                        <div class="account-item">
                            <span class="account-label">ROLE</span>
                            <strong class="account-value">Guru</strong>
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-key"></i></div>
                        <div>
                            <h3 class="panel-title">Kewenangan Guru</h3>
                            <p class="panel-description">Hak akses berdasarkan penetapan Administrator.</p>
                        </div>
                    </div>

                    @foreach([
                        'Mengakses dashboard Guru',
                        'Melihat survei sesuai kategori yang diberikan Admin',
                        'Melihat hasil survei sesuai hak akses',
                        'Melihat statistik dan rekapitulasi penilaian',
                        'Mengelola informasi profil akun sendiri'
                    ] as $akses)
                        <div class="access-item">
                            <span class="access-check"><i class="fa-solid fa-check"></i></span>
                            <span>{{ $akses }}</span>
                        </div>
                    @endforeach

                    <div class="access-note">
                        <strong><i class="fa-solid fa-circle-info"></i> Informasi hak akses</strong><br>
                        Kategori survei yang dapat diakses Guru ditentukan oleh Administrator.
                        Perubahan kategori hanya dapat dilakukan melalui pengaturan hak akses oleh Admin.
                    </div>
                </section>

            </div>

            <div class="profile-column">

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-id-card"></i></div>
                        <div>
                            <h3 class="panel-title">Identitas Guru</h3>
                            <p class="panel-description">Data utama tenaga pendidik.</p>
                        </div>
                    </div>

                    <div class="details-grid">
                        <div class="info-item">
                            <span class="info-label">Nama Lengkap</span>
                            <strong class="info-value">{{ $namaGuru }}</strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">NIS / Nomor Induk</span>
                            <strong class="info-value">{{ $nisGuru }}</strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Kelas</span>
                            <strong class="info-value">{{ $kelasGuru }}</strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Jenis Akun</span>
                            <strong class="info-value">Tenaga Pendidik</strong>
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-address-book"></i></div>
                        <div>
                            <h3 class="panel-title">Kontak dan Alamat</h3>
                            <p class="panel-description">Informasi komunikasi dan alamat Guru.</p>
                        </div>
                    </div>

                    <div class="details-grid">
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <strong class="info-value">{{ $emailGuru }}</strong>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Nomor Telepon</span>
                            <strong class="info-value">{{ $teleponGuru }}</strong>
                        </div>
                        <div class="info-item full">
                            <span class="info-label">Alamat Lengkap</span>
                            <strong class="info-value">{{ $alamatGuru ?: 'Belum diisi' }}</strong>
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
                        <span class="info-label">Status Akun</span>
                        <strong class="status-active">Aktif terdaftar</strong>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Verifikasi Email</span>
                        <strong class="{{ $emailTerverifikasi ? 'status-active' : 'status-pending' }}">
                            {{ $emailTerverifikasi ? 'Terverifikasi' : 'Belum diverifikasi' }}
                        </strong>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tanggal Bergabung</span>
                        <strong class="info-value">{{ $tanggalBergabung }}</strong>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Terakhir Diperbarui</span>
                        <strong class="info-value">{{ $tanggalUpdate }}</strong>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-user-pen"></i></div>
                        <div>
                            <h3 class="panel-title">Tentang Saya</h3>
                            <p class="panel-description">Deskripsi singkat profil Guru.</p>
                        </div>
                    </div>

                    <div class="bio-box">{{ $bioGuru }}</div>
                </section>

                <section class="panel">
                    <div class="panel-heading">
                        <div class="panel-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <h3 class="panel-title">Keamanan Akun</h3>
                            <p class="panel-description">Jaga keamanan informasi login Anda.</p>
                        </div>
                    </div>

                    <div class="security-note">
                        <div class="security-icon"><i class="fa-solid fa-lock"></i></div>
                        <div>
                            <strong>Lindungi akun Guru.</strong>
                            Jangan membagikan kata sandi kepada orang lain dan gunakan kata sandi yang kuat.
                        </div>
                    </div>

                    <a href="{{ route('guru.profile.setting') }}" class="profile-edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit Profil dan Pengaturan Akun
                    </a>
                </section>

            </div>
        </div>

        <div class="profile-footer">
            © {{ date('Y') }} SMAKNIS — Halaman Profil Guru
        </div>

    </div>
</main>
</body>
</html>