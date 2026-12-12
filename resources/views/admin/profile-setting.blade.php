<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Admin | SMAKNIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f3f6fc;
            color: #26364f;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .main {
            margin-left: 260px;
            padding: 35px;
            min-height: 100vh;
        }

        .wrapper { max-width: 1100px; margin: auto; }

        .breadcrumb-text {
            color: #91a0b5;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-title {
            color: #17365f;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-description {
            color: #8492a8;
            font-size: 13px;
            margin: 0;
        }

        .back-link {
            background: white;
            border: 1px solid #dce6f3;
            color: #315d9c;
            border-radius: 10px;
            padding: 11px 15px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .banner {
            background: linear-gradient(115deg, #102b55, #1d559e, #347bd0);
            color: white;
            border-radius: 17px;
            padding: 26px;
            margin-bottom: 23px;
            box-shadow: 0 9px 24px rgba(30,75,140,.12);
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .banner-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        .banner h5 { font-size: 17px; font-weight: 800; margin-bottom: 7px; }
        .banner p { color: #d8e9ff; font-size: 12px; line-height: 1.7; margin: 0; }

        .settings-card {
            background: white;
            border: 1px solid #e7edf6;
            border-radius: 17px;
            margin-bottom: 22px;
            overflow: hidden;
            box-shadow: 0 7px 25px rgba(30,64,120,.04);
        }

        .card-heading { padding: 22px 26px; border-bottom: 1px solid #edf1f7; }
        .card-heading h5 { font-size: 16px; color: #203b60; font-weight: 800; margin-bottom: 5px; }
        .card-heading p { font-size: 11px; color: #91a0b5; margin: 0; }
        .card-body-custom { padding: 27px; }

        .section-title { color: #203c61; font-size: 15px; font-weight: 800; margin-bottom: 5px; }
        .section-subtitle { color: #94a1b4; font-size: 11px; margin-bottom: 19px; }
        .section-divider { border: 0; border-top: 1px solid #edf1f7; margin: 29px 0; }

        .photo-panel {
            display: flex;
            align-items: center;
            gap: 22px;
            padding: 20px;
            background: #f9fbff;
            border: 1px solid #e7edf6;
            border-radius: 14px;
        }

        .profile-preview, .profile-initial {
            width: 110px;
            height: 110px;
            border-radius: 19px;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 15px rgba(30,64,120,.12);
            flex-shrink: 0;
        }

        .profile-initial {
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg,#174b91,#60a5fa);
            color: white;
            font-size: 38px;
            font-weight: 800;
        }

        .photo-info h6 { color: #263e60; font-size: 14px; font-weight: 800; margin-bottom: 6px; }
        .photo-info p { color: #8a98ad; font-size: 11px; margin-bottom: 12px; }
        .upload-label {
            display: inline-block;
            background: #eaf2ff;
            color: #245bb0;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .upload-input { display: none; }
        .remove-photo { display: block; margin-top: 12px; color: #dc3545; font-size: 11px; }
        .file-name { display: block; color: #2563eb; font-size: 11px; margin-top: 8px; overflow-wrap: anywhere; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 19px;
        }

        .form-full { grid-column: 1 / -1; }
        .form-label { display: block; color: #40516a; font-size: 12px; font-weight: 700; margin-bottom: 8px; }

        .form-control {
            padding: 12px 14px;
            border: 1px solid #e0e7f1;
            border-radius: 10px;
            background: #fbfcff;
            color: #26364f;
            font-size: 13px;
        }

        .form-control:focus { border-color: #6a9af0; box-shadow: 0 0 0 4px rgba(37,99,235,.08); }
        textarea.form-control { min-height: 105px; resize: vertical; }
        .form-hint { color: #9aa6b8; font-size: 10px; margin-top: 7px; }

        .info-value {
            background: #f6f8fc;
            border: 1px solid #e7edf6;
            border-radius: 10px;
            padding: 12px 14px;
            color: #52647d;
            font-size: 12px;
            min-height: 43px;
        }

        .security-box, .email-info {
            padding: 17px;
            border: 1px solid #dce9fb;
            border-radius: 12px;
            background: #f2f7ff;
            margin-bottom: 20px;
        }

        .security-box strong, .email-info strong { color: #2c4c78; font-size: 12px; }
        .security-box p, .email-info p { color: #7187a5; font-size: 11px; line-height: 1.7; margin: 6px 0 0; }

        .notification-list { display: grid; gap: 12px; }

        .notification-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 17px;
            border: 1px solid #e7edf6;
            border-radius: 13px;
            background: #fbfcff;
        }

        .notification-item strong { display: block; color: #304766; font-size: 13px; margin-bottom: 5px; }
        .notification-item small { display: block; color: #8998ad; font-size: 11px; line-height: 1.6; }

        .form-check-input {
            width: 42px;
            height: 22px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .form-check-input:checked { background-color: #2563eb; border-color: #2563eb; }

        .card-footer-custom {
            padding: 19px 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #fbfcff;
            border-top: 1px solid #edf1f7;
        }

        .footer-hint { color: #98a4b6; font-size: 10px; }
        .footer-actions { display: flex; gap: 10px; }

        .btn-cancel, .btn-save {
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-cancel { background: white; border: 1px solid #dfe6f0; color: #66758c; }
        .btn-save { background: linear-gradient(135deg,#2867cb,#174baf); border: none; color: white; }
        .btn-save:disabled { opacity: .65; cursor: not-allowed; }
        .page-footer { text-align: center; color: #a0aabd; font-size: 10px; padding: 13px 0; }
        .alert { border-radius: 11px; font-size: 13px; }
        .required-mark { color: #dc3545; }

        html[data-guru-theme="dark"] body { background: #0b1220; color: #e2e8f0; }

        html[data-guru-theme="dark"] .page-title,
        html[data-guru-theme="dark"] .section-title,
        html[data-guru-theme="dark"] .card-heading h5,
        html[data-guru-theme="dark"] .photo-info h6,
        html[data-guru-theme="dark"] .notification-item strong { color: #f1f5f9; }

        html[data-guru-theme="dark"] .settings-card { background: #111c2e; border-color: #29384e; }
        html[data-guru-theme="dark"] .card-heading,
        html[data-guru-theme="dark"] .card-footer-custom { border-color: #334155; }
        html[data-guru-theme="dark"] .card-footer-custom { background: #172337; }

        html[data-guru-theme="dark"] .photo-panel,
        html[data-guru-theme="dark"] .info-value,
        html[data-guru-theme="dark"] .notification-item {
            background: #172337;
            border-color: #334155;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .form-control {
            background: #172337;
            border-color: #334155;
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .form-label { color: #cbd5e1; }

        html[data-guru-theme="dark"] .section-subtitle,
        html[data-guru-theme="dark"] .page-description,
        html[data-guru-theme="dark"] .photo-info p,
        html[data-guru-theme="dark"] .form-hint,
        html[data-guru-theme="dark"] .notification-item small { color: #94a3b8; }

        html[data-guru-theme="dark"] .security-box,
        html[data-guru-theme="dark"] .email-info {
            background: #142b49;
            border-color: #294c77;
        }

        html[data-guru-theme="dark"] .security-box strong,
        html[data-guru-theme="dark"] .email-info strong { color: #bfdbfe; }

        html[data-guru-theme="dark"] .security-box p,
        html[data-guru-theme="dark"] .email-info p { color: #a8c0df; }

        html[data-guru-theme="dark"] .btn-cancel { background: #273449; border-color: #475569; color: #cbd5e1; }
        html[data-guru-theme="dark"] .upload-label { background: #263d61; color: #bfdbfe; }
        html[data-guru-theme="dark"] .alert-success { background: #143b32; color: #a7f3d0; }
        html[data-guru-theme="dark"] .alert-danger { background: #451f2a; color: #fecaca; }

        @media(max-width:900px) { .main { padding: 28px; } }

        @media(max-width:768px) {
            .main { margin-left: 0; padding: 76px 16px 25px; }
            .page-header { align-items: flex-start; }
            .page-title { font-size: 23px; }
            .card-body-custom { padding: 20px; }
        }

        @media(max-width:560px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-full { grid-column: auto; }
            .photo-panel { align-items: flex-start; flex-direction: column; }
            .card-footer-custom { align-items: stretch; flex-direction: column; }
            .footer-actions { display: grid; grid-template-columns: 1fr 1fr; }
            .btn-cancel, .btn-save { text-align: center; }
            .notification-item { align-items: flex-start; }
        }

        @media(max-width:390px) {
            .page-header { flex-direction: column; }
            .footer-actions { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'profile'])

@php
    $namaAdmin = $admin->nama ?? 'Administrator';
    $inisialAdmin = mb_strtoupper(mb_substr($namaAdmin, 0, 1));
    $namaJurusan = $admin->jurusan->nama
        ?? $admin->jurusan->nama_jurusan
        ?? '-';
@endphp

<main class="main">
<div class="wrapper">

    <div class="breadcrumb-text">Dashboard Admin / Profil / Pengaturan</div>

    <header class="page-header">
        <div>
            <h1 class="page-title">Pengaturan Akun</h1>
            <p class="page-description">Kelola profil, kontak, notifikasi, dan keamanan akun administrator.</p>
        </div>
        <a href="{{ route('admin.profile') }}" class="back-link">&#8592; Kembali ke Profil</a>
    </header>

    <section class="banner">
        <div class="banner-icon">&#9881;</div>
        <div>
            <h5>Pengaturan Administrator SMAKNIS</h5>
            <p>Atur informasi akun dan preferensi pemberitahuan agar pengalaman menggunakan sistem lebih nyaman.</p>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Perubahan belum berhasil disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="profileForm"
          action="{{ route('admin.profile.setting.update') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="settings-card">
            <div class="card-heading">
                <h5>Profil dan Identitas</h5>
                <p>Informasi dasar akun administrator.</p>
            </div>

            <div class="card-body-custom">

                
<section>
    <h3 class="section-title">Informasi Kontak</h3>
    <p class="section-subtitle">Lengkapi nomor kontak dan alamat lengkap administrator.</p>

    <div class="form-grid">
        <div>
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" name="email" id="email" class="form-control"
                   value="{{ old('email', $admin->email) }}"
                   maxlength="255" placeholder="contoh@email.com">
            <div class="form-hint">Gunakan email aktif dan belum digunakan akun lain.</div>
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="tel" name="no_hp" id="no_hp" class="form-control"
                   value="{{ old('no_hp', $admin->no_hp) }}"
                   maxlength="20" placeholder="08xxxxxxxxxx">
            @error('no_hp') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
    </div>

    <hr class="section-divider">

    <h3 class="section-title">Alamat Lengkap</h3>
    <p class="section-subtitle">Isi alamat sesuai domisili tempat tinggal Anda.</p>

    <div class="form-grid">
        <div>
            <label for="alamat_kampung" class="form-label">Kampung / Dusun</label>
            <input type="text" name="alamat_kampung" id="alamat_kampung"
                   class="form-control"
                   value="{{ old('alamat_kampung', $admin->alamat_kampung) }}"
                   placeholder="Contoh: Cibogo">
            @error('alamat_kampung') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="form-grid">
            <div>
                <label for="alamat_rt" class="form-label">RT</label>
                <input type="text" name="alamat_rt" id="alamat_rt"
                       class="form-control"
                       value="{{ old('alamat_rt', $admin->alamat_rt) }}"
                       maxlength="10" placeholder="002">
                @error('alamat_rt') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="alamat_rw" class="form-label">RW</label>
                <input type="text" name="alamat_rw" id="alamat_rw"
                       class="form-control"
                       value="{{ old('alamat_rw', $admin->alamat_rw) }}"
                       maxlength="10" placeholder="005">
                @error('alamat_rw') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label for="alamat_desa" class="form-label">Desa / Kelurahan</label>
            <input type="text" name="alamat_desa" id="alamat_desa"
                   class="form-control"
                   value="{{ old('alamat_desa', $admin->alamat_desa) }}"
                   placeholder="Contoh: Ciranjang">
            @error('alamat_desa') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="alamat_kecamatan" class="form-label">Kecamatan</label>
            <input type="text" name="alamat_kecamatan" id="alamat_kecamatan"
                   class="form-control"
                   value="{{ old('alamat_kecamatan', $admin->alamat_kecamatan) }}"
                   placeholder="Contoh: Ciranjang">
            @error('alamat_kecamatan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="alamat_kabupaten" class="form-label">Kabupaten / Kota</label>
            <input type="text" name="alamat_kabupaten" id="alamat_kabupaten"
                   class="form-control"
                   value="{{ old('alamat_kabupaten', $admin->alamat_kabupaten) }}"
                   placeholder="Contoh: Cianjur">
            @error('alamat_kabupaten') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="alamat_provinsi" class="form-label">Provinsi</label>
            <input type="text" name="alamat_provinsi" id="alamat_provinsi"
                   class="form-control"
                   value="{{ old('alamat_provinsi', $admin->alamat_provinsi) }}"
                   placeholder="Contoh: Jawa Barat">
            @error('alamat_provinsi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="alamat_kode_pos" class="form-label">Kode Pos</label>
            <input type="text" name="alamat_kode_pos" id="alamat_kode_pos"
                   class="form-control"
                   value="{{ old('alamat_kode_pos', $admin->alamat_kode_pos) }}"
                   maxlength="10" placeholder="43282">
            @error('alamat_kode_pos') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
    </div>
</section>

                <hr class="section-divider">

                <section>
                    <h3 class="section-title">Identitas Pribadi</h3>
                    <p class="section-subtitle">Informasi dasar administrator.</p>

                    <div class="form-grid">
                        <div class="form-full">
                            <label class="form-label" for="nama">Nama Lengkap <span class="required-mark">*</span></label>
                            <input type="text" name="nama" id="nama" class="form-control"
                                   value="{{ old('nama', $namaAdmin) }}" maxlength="100" required>
                            @error('nama') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="form-label">NIS</label>
                            <div class="info-value">{{ $admin->nis ?? '-' }}</div>
                            <div class="form-hint">NIS dikelola melalui Manajemen Pengguna.</div>
                        </div>

                        <div>
                            <label class="form-label">Hak Akses</label>
                            <div class="info-value">Administrator</div>
                            <div class="form-hint">Hak akses ditentukan oleh sistem.</div>
                        </div>

                        <div>
                            <label class="form-label">Kelas</label>
                            <div class="info-value">{{ $admin->kelas ?? '-' }}</div>
                        </div>

                        <div>
                            <label class="form-label">Jurusan</label>
                            <div class="info-value">{{ $namaJurusan }}</div>
                        </div>
                    </div>
                </section>

                <hr class="section-divider">

                <section>
                    <h3 class="section-title">Informasi Kontak</h3>
                    <p class="section-subtitle">Lengkapi informasi kontak administrator.</p>

                    <div class="form-grid">
                        <div>
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                   value="{{ old('email', $admin->email) }}"
                                   maxlength="255" placeholder="contoh@email.com">
                            <div class="form-hint">Gunakan email aktif dan belum digunakan akun lain.</div>
                            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label for="no_hp" class="form-label">Nomor HP</label>
                            <input type="tel" name="no_hp" id="no_hp" class="form-control"
                                   value="{{ old('no_hp', $admin->no_hp) }}"
                                   maxlength="20" placeholder="08xxxxxxxxxx">
                            @error('no_hp') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-full">
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" id="alamat" class="form-control"
                                      maxlength="2000" placeholder="Masukkan alamat lengkap...">{{ old('alamat', $admin->alamat) }}</textarea>
                            @error('alamat') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </section>

                <hr class="section-divider">

                <section>
                    <h3 class="section-title">Tentang Saya</h3>
                    <p class="section-subtitle">Tuliskan deskripsi singkat mengenai diri Anda.</p>

                    <label for="bio" class="form-label">Bio / Deskripsi Profil</label>
                    <textarea name="bio" id="bio" class="form-control"
                              maxlength="500" placeholder="Tuliskan deskripsi singkat...">{{ old('bio', $admin->bio) }}</textarea>

                    <div class="d-flex justify-content-between mt-2">
                        <span class="form-hint">Maksimal 500 karakter.</span>
                        <span class="form-hint"><strong id="bioCount">0</strong>/500</span>
                    </div>
                    @error('bio') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </section>

                <hr class="section-divider">

                <!-- PREFERENSI EMAIL -->
                <section>
                    <h3 class="section-title">Preferensi Notifikasi Email</h3>
                    <p class="section-subtitle">Pilih jenis pemberitahuan yang ingin diaktifkan untuk akun ini.</p>

                    <div class="email-info">
                        <strong>&#9993; Informasi notifikasi</strong>
                        <p>
                            Preferensi ini menyimpan pilihan pemberitahuan akun.
                            Pengiriman email memerlukan konfigurasi layanan email dan proses notifikasi pada aplikasi.
                        </p>
                    </div>

                    <div class="notification-list">
                        <label class="notification-item" for="notif_keamanan">
                            <span>
                                <strong>Notifikasi Keamanan</strong>
                                <small>Pemberitahuan terkait perubahan password dan informasi keamanan akun.</small>
                            </span>
                            <input class="form-check-input" type="checkbox"
                                   name="notif_keamanan" id="notif_keamanan" value="1"
                                   @checked(old('notif_keamanan', $admin->notif_keamanan ?? true))>
                        </label>

                        <label class="notification-item" for="notif_aktivitas">
                            <span>
                                <strong>Notifikasi Aktivitas Akun</strong>
                                <small>Pemberitahuan ketika informasi profil akun diperbarui.</small>
                            </span>
                            <input class="form-check-input" type="checkbox"
                                   name="notif_aktivitas" id="notif_aktivitas" value="1"
                                   @checked(old('notif_aktivitas', $admin->notif_aktivitas ?? true))>
                        </label>

                        <label class="notification-item" for="notif_survei">
                            <span>
                                <strong>Informasi Survei</strong>
                                <small>Pemberitahuan terkait informasi dan pembaruan survei sekolah.</small>
                            </span>
                            <input class="form-check-input" type="checkbox"
                                   name="notif_survei" id="notif_survei" value="1"
                                   @checked(old('notif_survei', $admin->notif_survei ?? true))>
                        </label>
                    </div>
                </section>

                <hr class="section-divider">

                <!-- KEAMANAN -->
                <section>
                    <h3 class="section-title">Keamanan Akun</h3>
                    <p class="section-subtitle">Ganti password jika diperlukan.</p>

                    <div class="security-box">
                        <strong>&#128274; Perlindungan akun</strong>
                        <p>
                            Isi ketiga kolom password jika ingin mengganti password.
                            Jika tidak ingin menggantinya, biarkan semua kolom kosong.
                        </p>
                    </div>

                    <div class="form-grid">
                        <div class="form-full">
                            <label for="password_lama" class="form-label">Password Saat Ini</label>
                            <input type="password" name="password_lama" id="password_lama"
                                   class="form-control" autocomplete="current-password"
                                   placeholder="Masukkan password saat ini">
                            @error('password_lama') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" name="password" id="password"
                                   class="form-control" autocomplete="new-password"
                                   minlength="8" placeholder="Minimal 8 karakter">
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation"
                                   id="password_confirmation" class="form-control"
                                   autocomplete="new-password" placeholder="Ulangi password baru">
                        </div>
                    </div>
                    <div class="form-hint">Password baru minimal 8 karakter.</div>
                </section>

                <hr class="section-divider">

                <section>
                    <h3 class="section-title">Informasi Akun</h3>
                    <p class="section-subtitle">Informasi pencatatan akun administrator.</p>

                    <div class="form-grid">
                        <div>
                            <label class="form-label">Tanggal Bergabung</label>
                            <div class="info-value">{{ $admin->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</div>
                        </div>
                        <div>
                            <label class="form-label">Terakhir Diperbarui</label>
                            <div class="info-value">{{ $admin->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</div>
                        </div>
                    </div>
                </section>

            </div>

            <div class="card-footer-custom">
                <div class="footer-hint">&#9432; Periksa kembali data sebelum menyimpan.</div>
                <div class="footer-actions">
                    <a href="{{ route('admin.profile') }}" class="btn-cancel">Batal</a>
                    <button type="submit" id="saveButton" class="btn-save">&#10003; Simpan Perubahan</button>
                </div>
            </div>
        </section>
    </form>

    <footer class="page-footer">
        &copy; {{ date('Y') }} Sistem Informasi Survei SMAKNIS. Seluruh hak cipta dilindungi.
    </footer>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const inputFoto = document.getElementById('foto_profil');
    const previewFoto = document.getElementById('previewFoto');
    const fotoAwal = document.getElementById('fotoAwal');
    const namaFile = document.getElementById('namaFile');
    const hapusFoto = document.getElementById('hapus_foto');

    inputFoto.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            namaFile.textContent = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            namaFile.textContent = '';
            return;
        }

        previewFoto.src = URL.createObjectURL(file);
        previewFoto.classList.remove('d-none');

        if (fotoAwal) fotoAwal.classList.add('d-none');
        if (hapusFoto) hapusFoto.checked = false;

        namaFile.textContent = 'Foto dipilih: ' + file.name;
    });

    if (hapusFoto) {
        hapusFoto.addEventListener('change', function () {
            if (this.checked) {
                inputFoto.value = '';
                namaFile.textContent = '';
            }
        });
    }

    const bioInput = document.getElementById('bio');
    const bioCount = document.getElementById('bioCount');

    function updateBioCount() {
        bioCount.textContent = bioInput.value.length;
    }

    bioInput.addEventListener('input', updateBioCount);
    updateBioCount();

    const form = document.getElementById('profileForm');
    const saveButton = document.getElementById('saveButton');

    form.addEventListener('submit', function (event) {
        const lama = document.getElementById('password_lama').value;
        const baru = document.getElementById('password').value;
        const konfirmasi = document.getElementById('password_confirmation').value;

        if (lama || baru || konfirmasi) {
            if (!lama || !baru || !konfirmasi) {
                event.preventDefault();
                alert('Isi ketiga kolom password untuk mengganti password.');
                return;
            }

            if (baru !== konfirmasi) {
                event.preventDefault();
                alert('Konfirmasi password baru tidak cocok.');
                return;
            }

            if (baru.length < 8) {
                event.preventDefault();
                alert('Password baru minimal 8 karakter.');
                return;
            }
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';
    });
</script>

</body>
</html>