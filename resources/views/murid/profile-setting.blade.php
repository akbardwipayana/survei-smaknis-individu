<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>Pengaturan Akun Murid | SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f3f6fc;
            color: #17243b;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .main {
            margin-left: 260px;
            padding: 35px;
            min-height: 100vh;
        }

        .wrapper {
            width: 100%;
            max-width: 1100px;
            margin: auto;
        }

        .breadcrumb-text {
            color: #718096;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 27px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .page-heading p {
            color: #718096;
            margin: 0;
            font-size: 14px;
        }

        .back-link {
            text-decoration: none;
            color: #2563eb;
            font-weight: 700;
            font-size: 14px;
            white-space: nowrap;
        }

        .banner {
            padding: 25px 28px;
            border-radius: 17px;
            color: white;
            background: linear-gradient(120deg, #123b83, #2878df);
            margin-bottom: 23px;
        }

        .banner h2 {
            font-size: 21px;
            font-weight: 800;
            margin: 0 0 7px;
        }

        .banner p {
            margin: 0;
            opacity: .9;
            font-size: 14px;
        }

        .settings-card {
            background: white;
            border: 1px solid #e7edf5;
            border-radius: 16px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(25, 45, 80, .045);
        }

        .card-heading {
            padding: 20px 24px;
            border-bottom: 1px solid #edf1f6;
        }

        .card-heading h3 {
            font-size: 16px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .card-heading p {
            font-size: 13px;
            color: #718096;
            margin: 0;
        }

        .card-body {
            padding: 24px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #34445c;
            margin-bottom: 7px;
        }

        .form-control {
            min-height: 43px;
            border: 1px solid #dce4ef;
            border-radius: 9px;
            font-size: 14px;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: #4386e8;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-text {
            font-size: 12px;
            color: #8793a5;
        }

        .photo-panel {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .profile-preview {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e7efff;
            background: #e8f0ff;
        }

        .profile-initial {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e40af, #60a5fa);
            color: white;
            font-size: 37px;
            font-weight: 800;
        }

        .photo-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 9px;
        }

        .upload-label {
            display: inline-block;
            background: #eaf2ff;
            color: #1d4ed8;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .upload-input {
            display: none;
        }

        .remove-photo {
            font-size: 12px;
            color: #dc3545;
        }

        .info-value {
            background: #f3f6fa;
            border: 1px solid #e4eaf2;
            border-radius: 9px;
            padding: 11px 13px;
            min-height: 43px;
            color: #64748b;
            font-size: 14px;
        }

        .notification-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #edf1f6;
        }

        .notification-item:last-child {
            border-bottom: 0;
        }

        .notification-item strong {
            display: block;
            font-size: 14px;
            margin-bottom: 3px;
        }

        .notification-item small {
            color: #8491a4;
            font-size: 12px;
        }

        .form-check-input {
            width: 40px;
            height: 21px;
            cursor: pointer;
        }

        .security-note {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 10px;
            padding: 13px 15px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .card-footer-custom {
            padding: 18px 24px;
            border-top: 1px solid #edf1f6;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-save {
            background: #2563eb;
            color: white;
            border: 0;
            border-radius: 9px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 700;
        }

        .btn-save:hover {
            background: #1d4ed8;
            color: white;
        }

        .btn-cancel {
            background: #eef2f7;
            color: #475569;
            border: 0;
            border-radius: 9px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .alert {
            border-radius: 10px;
            font-size: 14px;
        }

        html[data-guru-theme="dark"] body {
            background: #101827;
            color: #e5edf8;
        }

        html[data-guru-theme="dark"] .settings-card {
            background: #192538;
            border-color: #2b3a50;
            box-shadow: none;
        }

        html[data-guru-theme="dark"] .card-heading,
        html[data-guru-theme="dark"] .card-footer-custom,
        html[data-guru-theme="dark"] .notification-item {
            border-color: #2b3a50;
        }

        html[data-guru-theme="dark"] .card-heading p,
        html[data-guru-theme="dark"] .page-heading p,
        html[data-guru-theme="dark"] .breadcrumb-text {
            color: #9aabc2;
        }

        html[data-guru-theme="dark"] .form-label {
            color: #d6e1f0;
        }

        html[data-guru-theme="dark"] .form-control {
            background: #111d2e;
            color: #e5edf8;
            border-color: #394a62;
        }

        html[data-guru-theme="dark"] .form-control::placeholder {
            color: #8292a9;
        }

        html[data-guru-theme="dark"] .info-value {
            background: #111d2e;
            border-color: #394a62;
            color: #9aabc2;
        }

        html[data-guru-theme="dark"] .notification-item small {
            color: #9aabc2;
        }

        html[data-guru-theme="dark"] .security-note {
            background: #172f50;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .btn-cancel {
            background: #2b3a50;
            color: #e5edf8;
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 0;
                padding: 85px 20px 25px;
            }
        }

        @media (max-width: 576px) {
            .main { padding: 80px 14px 20px; }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 { font-size: 23px; }

            .card-body,
            .card-heading {
                padding: 18px;
            }

            .card-footer-custom {
                padding: 15px 18px;
            }

            .banner { padding: 21px; }

            .card-footer-custom button,
            .card-footer-custom a {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'profile'])

@php
    $namaMurid = $murid->nama ?? 'Siswa';
    $inisialMurid = mb_strtoupper(mb_substr($namaMurid, 0, 1));
    $fotoMurid = $murid->foto_profil
        ? asset('storage/' . $murid->foto_profil)
        : null;
@endphp

<main class="main">
    <div class="wrapper">

        <div class="breadcrumb-text">
            Dashboard / Profil / Pengaturan Akun
        </div>

        <div class="page-heading">
            <div>
                <h1>Pengaturan Akun</h1>
                <p>Kelola informasi pribadi dan keamanan akun siswa.</p>
            </div>

            <a href="{{ route('murid.profile.edit') }}" class="back-link">
                ← Kembali ke Profil
            </a>
        </div>

        <div class="banner">
            <h2>Pengaturan Akun Siswa SMAKNIS</h2>
            <p>Pastikan informasi akun dan data pribadi kamu selalu benar dan terbaru.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('murid.profile.setting.update') }}"
            method="POST"
            enctype="multipart/form-data"
            id="formPengaturan"
        >
            @csrf
            @method('PUT')

            {{-- FOTO PROFIL --}}
            <section class="settings-card">
                <div class="card-heading">
                    <h3>Foto Profil</h3>
                    <p>Atur foto yang digunakan pada akun siswa.</p>
                </div>

                <div class="card-body">
                    <div class="photo-panel">
                        <div>
                            @if($fotoMurid)
                                <img
                                    src="{{ $fotoMurid }}"
                                    class="profile-preview"
                                    id="previewFoto"
                                    alt="Foto profil"
                                >
                                <div class="profile-initial d-none" id="fotoAwal">
                                    {{ $inisialMurid }}
                                </div>
                            @else
                                <div class="profile-initial" id="fotoAwal">
                                    {{ $inisialMurid }}
                                </div>
                                <img
                                    src=""
                                    class="profile-preview d-none"
                                    id="previewFoto"
                                    alt="Pratinjau foto"
                                >
                            @endif
                        </div>

                        <div class="photo-actions">
                            <label for="foto_profil" class="upload-label">
                                Pilih Foto
                            </label>

                            <input
                                type="file"
                                name="foto_profil"
                                id="foto_profil"
                                class="upload-input"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <small class="form-text" id="namaFile">
                                JPG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>

                            @if($murid->foto_profil)
                                <label class="remove-photo">
                                    <input
                                        type="checkbox"
                                        name="hapus_foto"
                                        value="1"
                                        id="hapus_foto"
                                    >
                                    Hapus foto profil saat ini
                                </label>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            {{-- IDENTITAS --}}
            <section class="settings-card">
                <div class="card-heading">
                    <h3>Informasi Identitas</h3>
                    <p>Informasi dasar akun siswa SMAKNIS.</p>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="{{ old('nama', $murid->nama) }}"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">NIS</label>
                            <div class="info-value">
                                {{ $murid->nis ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Role Akun</label>
                            <div class="info-value">Murid</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kelas</label>
                            <div class="info-value">
                                {{ $murid->kelas ?? '-' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Bio</label>
                            <textarea
                                name="bio"
                                class="form-control"
                                maxlength="500"
                                id="bio"
                                placeholder="Ceritakan sedikit tentang dirimu..."
                            >{{ old('bio', $murid->bio) }}</textarea>
                            <div class="form-text text-end">
                                <span id="bioCounter">{{ mb_strlen($murid->bio ?? '') }}</span>/500 karakter
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- KONTAK --}}
            <section class="settings-card">
                <div class="card-heading">
                    <h3>Informasi Kontak dan Alamat</h3>
                    <p>Perbarui informasi yang dapat digunakan untuk menghubungi kamu.</p>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email', $murid->email) }}"
                                placeholder="nama@email.com"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor HP</label>
                            <input
                                type="text"
                                name="no_hp"
                                class="form-control"
                                value="{{ old('no_hp', $murid->no_hp) }}"
                                placeholder="08xxxxxxxxxx"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kampung / Dusun</label>
                            <input
                                type="text"
                                name="alamat_kampung"
                                class="form-control"
                                value="{{ old('alamat_kampung', $murid->alamat_kampung) }}"
                            >
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">RT</label>
                            <input
                                type="text"
                                name="alamat_rt"
                                class="form-control"
                                value="{{ old('alamat_rt', $murid->alamat_rt) }}"
                            >
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">RW</label>
                            <input
                                type="text"
                                name="alamat_rw"
                                class="form-control"
                                value="{{ old('alamat_rw', $murid->alamat_rw) }}"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Desa / Kelurahan</label>
                            <input
                                type="text"
                                name="alamat_desa"
                                class="form-control"
                                value="{{ old('alamat_desa', $murid->alamat_desa) }}"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kecamatan</label>
                            <input
                                type="text"
                                name="alamat_kecamatan"
                                class="form-control"
                                value="{{ old('alamat_kecamatan', $murid->alamat_kecamatan) }}"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kabupaten / Kota</label>
                            <input
                                type="text"
                                name="alamat_kabupaten"
                                class="form-control"
                                value="{{ old('alamat_kabupaten', $murid->alamat_kabupaten) }}"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Provinsi</label>
                            <input
                                type="text"
                                name="alamat_provinsi"
                                class="form-control"
                                value="{{ old('alamat_provinsi', $murid->alamat_provinsi) }}"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kode Pos</label>
                            <input
                                type="text"
                                name="alamat_kode_pos"
                                class="form-control"
                                value="{{ old('alamat_kode_pos', $murid->alamat_kode_pos) }}"
                            >
                        </div>
                    </div>
                </div>
            </section>

            {{-- NOTIFIKASI --}}
            <section class="settings-card">
                <div class="card-heading">
                    <h3>Preferensi Notifikasi</h3>
                    <p>Atur jenis pemberitahuan yang ingin kamu terima.</p>
                </div>

                <div class="card-body">
                    @php
                        $notifKeamanan = old('notif_keamanan', $murid->notif_keamanan ?? true);
                        $notifAktivitas = old('notif_aktivitas', $murid->notif_aktivitas ?? true);
                        $notifSurvei = old('notif_survei', $murid->notif_survei ?? true);
                    @endphp

                    <div class="notification-item">
                        <div>
                            <strong>Notifikasi Keamanan</strong>
                            <small>Pemberitahuan terkait keamanan akun.</small>
                        </div>
                        <div class="form-check form-switch">
                            <input type="hidden" name="notif_keamanan" value="0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="notif_keamanan"
                                value="1"
                                @checked($notifKeamanan)
                            >
                        </div>
                    </div>

                    <div class="notification-item">
                        <div>
                            <strong>Notifikasi Aktivitas</strong>
                            <small>Pemberitahuan terkait aktivitas akun.</small>
                        </div>
                        <div class="form-check form-switch">
                            <input type="hidden" name="notif_aktivitas" value="0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="notif_aktivitas"
                                value="1"
                                @checked($notifAktivitas)
                            >
                        </div>
                    </div>

                    <div class="notification-item">
                        <div>
                            <strong>Notifikasi Survei</strong>
                            <small>Pemberitahuan informasi dan kegiatan survei.</small>
                        </div>
                        <div class="form-check form-switch">
                            <input type="hidden" name="notif_survei" value="0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="notif_survei"
                                value="1"
                                @checked($notifSurvei)
                            >
                        </div>
                    </div>
                </div>
            </section>

            {{-- KEAMANAN --}}
            <section class="settings-card">
                <div class="card-heading">
                    <h3>Keamanan Akun</h3>
                    <p>Ganti password jika ingin meningkatkan keamanan akun.</p>
                </div>

                <div class="card-body">
                    <div class="security-note">
                        Kosongkan seluruh kolom password jika kamu tidak ingin mengganti password.
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Password Saat Ini</label>
                            <input
                                type="password"
                                name="password_lama"
                                class="form-control"
                                autocomplete="current-password"
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password Baru</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                            >
                            <div class="form-text">Minimal 8 karakter.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                            >
                        </div>
                    </div>
                </div>
            </section>

            {{-- TANGGAL AKUN --}}
            <section class="settings-card">
                <div class="card-heading">
                    <h3>Informasi Akun</h3>
                    <p>Informasi waktu pembuatan dan pembaruan akun.</p>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Bergabung</label>
                            <div class="info-value">
                                {{ $murid->created_at?->format('d M Y, H:i') ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Terakhir Diperbarui</label>
                            <div class="info-value">
                                {{ $murid->updated_at?->format('d M Y, H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="settings-card">
                <div class="card-footer-custom">
                    <a href="{{ route('murid.profile.edit') }}" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-save" id="btnSimpan">
                        Simpan Perubahan
                    </button>
                </div>
            </div>

        </form>
    </div>
</main>

<script>
    // Pratinjau foto profil.
    const inputFoto = document.getElementById('foto_profil');
    const previewFoto = document.getElementById('previewFoto');
    const fotoAwal = document.getElementById('fotoAwal');
    const namaFile = document.getElementById('namaFile');
    const hapusFoto = document.getElementById('hapus_foto');

    if (inputFoto) {
        inputFoto.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                return;
            }

            if (previewFoto) {
                previewFoto.src = URL.createObjectURL(file);
                previewFoto.classList.remove('d-none');
            }

            if (fotoAwal) {
                fotoAwal.classList.add('d-none');
            }

            if (namaFile) {
                namaFile.textContent = file.name;
            }

            if (hapusFoto) {
                hapusFoto.checked = false;
            }
        });
    }

    if (hapusFoto) {
        hapusFoto.addEventListener('change', function () {
            if (this.checked) {
                if (previewFoto) previewFoto.classList.add('d-none');
                if (fotoAwal) fotoAwal.classList.remove('d-none');
                if (inputFoto) inputFoto.value = '';
            }
        });
    }

    // Penghitung karakter bio.
    const bio = document.getElementById('bio');
    const bioCounter = document.getElementById('bioCounter');

    if (bio && bioCounter) {
        bio.addEventListener('input', function () {
            bioCounter.textContent = this.value.length;
        });
    }

    // Mencegah tombol diklik berulang saat form dikirim.
    const form = document.getElementById('formPengaturan');
    const btnSimpan = document.getElementById('btnSimpan');

    if (form && btnSimpan) {
        form.addEventListener('submit', function () {
            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';
        });
    }
</script>

</body>
</html>