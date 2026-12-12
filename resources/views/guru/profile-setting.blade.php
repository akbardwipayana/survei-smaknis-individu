<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    <title>Pengaturan Profil Guru | SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --bg: #f4f7fb;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --text: #172033;
            --muted: #64748b;
            --border: #e5eaf2;
            --shadow: 0 12px 35px rgba(15, 23, 42, .06);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .profile-shell {
            max-width: 1180px;
            margin: 0 auto;
            padding: 32px 26px 50px;
        }

        .breadcrumb-line {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 22px;
        }

        .breadcrumb-line a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin: 0 0 7px;
        }

        .page-heading p {
            color: var(--muted);
            margin: 0;
            font-size: 14px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid var(--border);
            border-radius: 11px;
            color: var(--text);
            background: var(--surface);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-back:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }

        .profile-banner {
            position: relative;
            overflow: hidden;
            padding: 27px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(120deg, #1e3a8a, #2563eb 65%, #60a5fa);
            box-shadow: 0 14px 30px rgba(37, 99, 235, .18);
            margin-bottom: 24px;
        }

        .profile-banner::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -55px;
            top: -105px;
        }

        .banner-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 19px;
        }

        .banner-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            border-radius: 18px;
            background: rgba(255,255,255,.17);
            font-size: 29px;
        }

        .banner-content h2 {
            font-size: 20px;
            font-weight: 800;
            margin: 0 0 6px;
        }

        .banner-content p {
            margin: 0;
            font-size: 13px;
            color: rgba(255,255,255,.83);
        }

        .settings-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 21px 24px;
            border-bottom: 1px solid var(--border);
        }

        .heading-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: var(--primary);
            background: #eff6ff;
            font-size: 19px;
        }

        .card-heading h3 {
            margin: 0 0 4px;
            font-size: 15px;
            font-weight: 800;
        }

        .card-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .card-body-custom { padding: 24px; }

        .form-label {
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control {
            min-height: 45px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--surface-soft);
            color: var(--text);
            font-size: 13px;
            padding: 11px 13px;
        }

        textarea.form-control {
            min-height: 105px;
            resize: vertical;
        }

        .form-control:focus {
            background: var(--surface);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,.10);
        }

        .form-control:disabled,
        .form-control[readonly] {
            background: var(--bg);
            color: var(--muted);
        }

        .field-note {
            color: var(--muted);
            font-size: 11px;
            margin-top: 6px;
        }

        .photo-area {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .photo-preview {
            width: 104px;
            height: 104px;
            border-radius: 22px;
            object-fit: cover;
            border: 4px solid var(--surface);
            box-shadow: 0 0 0 1px var(--border), 0 7px 20px rgba(15,23,42,.09);
            background: var(--surface-soft);
        }

        .photo-placeholder {
            display: grid;
            place-items: center;
            color: var(--muted);
            font-size: 38px;
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 30px;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: 800;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 5px;
        }

        .btn-custom {
            border: 0;
            border-radius: 11px;
            padding: 12px 19px;
            font-size: 13px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-primary-custom {
            color: white;
            background: linear-gradient(120deg, #2563eb, #1d4ed8);
            box-shadow: 0 7px 15px rgba(37,99,235,.2);
        }

        .btn-primary-custom:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37,99,235,.25);
        }

        .btn-light-custom {
            color: var(--text);
            background: var(--surface);
            border: 1px solid var(--border);
            text-decoration: none;
        }

        .alert {
            border: 0;
            border-radius: 12px;
            font-size: 13px;
        }

        html[data-guru-theme="dark"] {
            --bg: #0f172a;
            --surface: #172338;
            --surface-soft: #1e293b;
            --text: #e5edf8;
            --muted: #9aabc2;
            --border: #2b3b52;
            --shadow: 0 12px 35px rgba(0,0,0,.15);
        }

        html[data-guru-theme="dark"] .heading-icon,
        html[data-guru-theme="dark"] .role-pill {
            background: #1e3a5f;
            color: #93c5fd;
        }

        html[data-guru-theme="dark"] .btn-light-custom {
            background: var(--surface);
            color: var(--text);
        }

        @media (max-width: 767px) {
            .profile-shell { padding: 23px 15px 35px; }
            .page-heading { flex-direction: column; }
            .page-heading h1 { font-size: 23px; }
            .profile-banner { padding: 21px; }
            .banner-icon { width: 54px; height: 54px; }
            .card-heading, .card-body-custom { padding: 18px; }
            .form-actions { flex-direction: column-reverse; }
            .form-actions .btn-custom { width: 100%; }
        }
    </style>
</head>

<body>
@include('layouts.sidebar', ['active' => 'profile'])

@php
    $guru = auth()->user();
    $foto = $guru->foto_profil
        ? asset('storage/' . $guru->foto_profil)
        : null;
@endphp

<main class="profile-shell">
    <div class="breadcrumb-line">
        <a href="{{ route('guru.profile') }}">Profil</a>
        <i class="bi bi-chevron-right"></i>
        <span>Pengaturan Profil</span>
    </div>

    <div class="page-heading">
        <div>
            <h1>Pengaturan Profil</h1>
            <p>Kelola informasi pribadi dan data akun guru Anda.</p>
        </div>
        <a href="{{ route('guru.profile') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Profil
        </a>
    </div>

    <div class="profile-banner">
        <div class="banner-content">
            <div class="banner-icon"><i class="bi bi-person-gear"></i></div>
            <div>
                <h2>Personalisasi Akun Guru</h2>
                <p>Pastikan informasi profil Anda selalu benar dan terbaru.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.profile.setting.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="settings-card">
            <div class="card-heading">
                <div class="heading-icon"><i class="bi bi-person-bounding-box"></i></div>
                <div>
                    <h3>Foto dan Identitas</h3>
                    <p>Informasi utama yang digunakan pada akun guru.</p>
                </div>
            </div>

            <div class="card-body-custom">
                <div class="photo-area mb-4">
                    <img
                        src="{{ $foto ?? 'https://ui-avatars.com/api/?name=' . urlencode($guru->nama ?? $guru->name) . '&background=eaf1ff&color=2563eb&size=160' }}"
                        id="previewFoto"
                        class="photo-preview"
                        alt="Foto profil">

                    <div>
                        <label class="form-label">Foto Profil</label>
                        <input type="file" name="foto_profil" id="foto_profil"
                               class="form-control" accept="image/jpeg,image/png,image/webp">
                        <div class="field-note">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('foto_profil')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               value="{{ old('nama', $guru->nama ?? $guru->name) }}" required>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">Nomor Induk Siswa / Pegawai</label>
                        <input type="text" class="form-control"
                               value="{{ $guru->nis ?? '-' }}" readonly>
                        <div class="field-note">NIS tidak dapat diubah melalui halaman ini.</div>
                    </div>

                    <div class="col-md-7">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $guru->email) }}">
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">Jenis Akun</label>
                        <div class="pt-2">
                            <span class="role-pill"><i class="bi bi-mortarboard-fill"></i> Guru</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="settings-card">
            <div class="card-heading">
                <div class="heading-icon"><i class="bi bi-geo-alt"></i></div>
                <div>
                    <h3>Informasi Alamat</h3>
                    <p>Lengkapi alamat tempat tinggal Anda.</p>
                </div>
            </div>

            <div class="card-body-custom">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kampung / Jalan</label>
                        <input type="text" name="alamat_kampung" class="form-control"
                               value="{{ old('alamat_kampung', $guru->alamat_kampung) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">RT</label>
                        <input type="text" name="alamat_rt" class="form-control"
                               value="{{ old('alamat_rt', $guru->alamat_rt) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">RW</label>
                        <input type="text" name="alamat_rw" class="form-control"
                               value="{{ old('alamat_rw', $guru->alamat_rw) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Desa / Kelurahan</label>
                        <input type="text" name="alamat_desa" class="form-control"
                               value="{{ old('alamat_desa', $guru->alamat_desa) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="alamat_kecamatan" class="form-control"
                               value="{{ old('alamat_kecamatan', $guru->alamat_kecamatan) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kabupaten / Kota</label>
                        <input type="text" name="alamat_kabupaten" class="form-control"
                               value="{{ old('alamat_kabupaten', $guru->alamat_kabupaten) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Provinsi</label>
                        <input type="text" name="alamat_provinsi" class="form-control"
                               value="{{ old('alamat_provinsi', $guru->alamat_provinsi) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="alamat_kode_pos" class="form-control"
                               value="{{ old('alamat_kode_pos', $guru->alamat_kode_pos) }}">
                    </div>
                </div>
            </div>
        </section>

        <section class="settings-card">
            <div class="card-heading">
                <div class="heading-icon"><i class="bi bi-chat-square-text"></i></div>
                <div>
                    <h3>Biografi</h3>
                    <p>Ceritakan sedikit informasi mengenai diri Anda.</p>
                </div>
            </div>
            <div class="card-body-custom">
                <label class="form-label">Tentang Saya</label>
                <textarea name="bio" class="form-control"
                          placeholder="Tuliskan biografi singkat...">{{ old('bio', $guru->bio) }}</textarea>
            </div>
        </section>

        <div class="form-actions">
            <a href="{{ route('guru.profile') }}" class="btn-custom btn-light-custom">
                Batal
            </a>
            <button type="submit" class="btn-custom btn-primary-custom">
                <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</main>

<script>
    const inputFoto = document.getElementById('foto_profil');
    const previewFoto = document.getElementById('previewFoto');

    inputFoto?.addEventListener('change', function () {
        const file = this.files?.[0];

        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            return;
        }

        previewFoto.src = URL.createObjectURL(file);
    });

    const savedTheme = localStorage.getItem('guru-theme');
    if (savedTheme === 'dark' || savedTheme === 'light') {
        document.documentElement.setAttribute('data-guru-theme', savedTheme);
    }
</script>
</body>
</html>