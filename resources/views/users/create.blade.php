<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pengguna - Survei SMAKNIS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #263247;
            min-height: 100vh;
        }

        .main {
            margin-left: 260px;
            padding: 35px 38px;
            max-width: 1600px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #0f172a;
            margin-bottom: 7px;
        }

        .topbar p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 10px 17px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            font-weight: bold;
        }

        .profile-icon {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 50%;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 14px #00000008;
            max-width: 850px;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h2 {
            font-size: 19px;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .form-heading p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: bold;
            color: #334155;
        }

        .required {
            color: #dc2626;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            background: white;
            color: #334155;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #2563eb15;
        }

        .help-text {
            display: block;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px 18px;
            border-radius: 9px;
            border: 1px solid #fecaca;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .error-box ul {
            margin: 9px 0 0 20px;
            line-height: 1.8;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        .save-button, .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .save-button {
            background: #2563eb;
            color: white;
        }

        .save-button:hover {
            background: #1d4ed8;
        }

        .back-button {
            background: #e2e8f0;
            color: #334155;
        }

        .back-button:hover {
            background: #cbd5e1;
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar h1 {
                font-size: 23px;
            }

            .form-card {
                padding: 20px;
            }

            .buttons {
                flex-direction: column;
            }

            .save-button, .back-button {
                width: 100%;
            }
        }

        /* DARK MODE */

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .topbar h1 {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .topbar p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .profile {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .profile-icon {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .form-card {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
            box-shadow: 0 4px 15px rgba(0,0,0,.15);
        }

        html[data-guru-theme="dark"] .form-heading h2 {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .form-heading p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] label {
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] input,
        html[data-guru-theme="dark"] select {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] input::placeholder {
            color: #64748b;
        }

        html[data-guru-theme="dark"] select option {
            background: #1e293b;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] input:focus,
        html[data-guru-theme="dark"] select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.15);
        }

        html[data-guru-theme="dark"] .help-text {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .error-box {
            background: #451a1a;
            color: #fecaca;
            border-color: #7f1d1d;
        }

        html[data-guru-theme="dark"] .buttons {
            border-top-color: #334155;
        }

        html[data-guru-theme="dark"] .back-button {
            background: #334155;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .back-button:hover {
            background: #475569;
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'users'])

<main class="main">

    <header class="topbar">
        <div>
            <h1>Tambah Pengguna</h1>
            <p>Tambahkan akun Admin, Guru, atau Siswa ke dalam sistem.</p>
        </div>

        <div class="profile">
            <div class="profile-icon">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
            {{ auth()->user()->nama }}
        </div>
    </header>

    <section class="form-card">

        <div class="form-heading">
            <h2>Formulir Pengguna Baru</h2>
            <p>Lengkapi informasi berikut untuk membuat akun pengguna baru.</p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="form-group">
                <label for="nama">
                    Nama Lengkap <span class="required">*</span>
                </label>

                <input
                    id="nama"
                    name="nama"
                    type="text"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100"
                    required>
            </div>

            <div class="form-group">
                <label for="nis">
                    NIS <span class="required">*</span>
                </label>

                <input
                    id="nis"
                    name="nis"
                    type="text"
                    value="{{ old('nis') }}"
                    placeholder="Masukkan NIS"
                    maxlength="30"
                    required>
            </div>

            <div class="form-group">
                <label for="role">
                    Peran Pengguna <span class="required">*</span>
                </label>

                <select id="role" name="role" required>
                    <option value="">Pilih peran pengguna</option>
                    <option value="admin" @selected(old('role') === 'admin')>
                        Admin
                    </option>
                    <option value="guru" @selected(old('role') === 'guru')>
                        Guru
                    </option>
                    <option value="murid" @selected(old('role') === 'murid')>
                        Siswa
                    </option>
                </select>
            </div>

            {{-- DROPDOWN KELAS --}}
            <div class="form-group">
                <label for="kelas">Kelas</label>

                <select id="kelas" name="kelas">
                    <option value="">Pilih kelas siswa</option>

                    @forelse($kelas as $item)
                        <option
                            value="{{ $item->nama_kelas }}"
                            @selected(old('kelas') === $item->nama_kelas)>
                            {{ $item->nama_kelas }}
                            — {{ $item->jurusan->nama_jurusan ?? 'Tanpa Jurusan' }}
                        </option>
                    @empty
                        <option value="" disabled>
                            Belum ada data kelas
                        </option>
                    @endforelse
                </select>

                <span class="help-text">
                    Pilih kelas yang sudah terdaftar di menu Kelas & Jurusan.
                    Wajib diisi untuk akun Siswa, boleh dikosongkan untuk Admin dan Guru.
                </span>
            </div>

            <div class="form-group">
                <label for="password">
                    Kata Sandi <span class="required">*</span>
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required>

                <span class="help-text">
                    Gunakan kata sandi minimal 8 karakter.
                </span>
            </div>

            <div class="buttons">
                <button type="submit" class="save-button">
                    Simpan Pengguna
                </button>

                <a href="{{ route('admin.users.index') }}" class="back-button">
                    Kembali
                </a>
            </div>

        </form>

    </section>

</main>

</body>
</html>