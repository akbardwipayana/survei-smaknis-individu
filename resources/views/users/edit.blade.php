<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pengguna - Survei SMAKNIS</title>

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
            margin-left: 218px;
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
            gap: 10px;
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

        .description {
            color: #64748b;
            font-size: 13px;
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

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-content {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 25px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 15px 45px #00000025;
        }

        .modal-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #eaf1ff;
            color: #2563eb;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
            font-size: 24px;
        }

        .modal-content h2 {
            margin-bottom: 12px;
            font-size: 21px;
        }

        .modal-content p {
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .modal-actions button {
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .cancel-button {
            background: #e2e8f0;
            color: #334155;
        }

        .confirm-button {
            background: #2563eb;
            color: white;
        }

        .confirm-button:hover {
            background: #1d4ed8;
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
        }

        html[data-guru-theme="dark"] .form-heading h2,
        html[data-guru-theme="dark"] label {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .description,
        html[data-guru-theme="dark"] .help-text {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] input,
        html[data-guru-theme="dark"] select {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] select option {
            background: #1e293b;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .error-box {
            background: #451a1a;
            color: #fecaca;
            border-color: #7f1d1d;
        }

        html[data-guru-theme="dark"] .buttons {
            border-top-color: #334155;
        }

        html[data-guru-theme="dark"] .back-button,
        html[data-guru-theme="dark"] .cancel-button {
            background: #334155;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .modal-content {
            background: #1e293b;
            color: #f1f5f9;
            border: 1px solid #334155;
        }

        html[data-guru-theme="dark"] .modal-content p {
            color: #94a3b8;
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'users'])

<main class="main">

    <header class="topbar">
        <div>
            <h1>Edit Pengguna</h1>
            <p>Perbarui informasi akun pengguna SMAKNIS.</p>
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
            <h2>Formulir Edit Pengguna</h2>
            <p class="description">
                Perbarui informasi pengguna yang sudah terdaftar.
                Pastikan data yang dimasukkan sudah benar.
            </p>
        </div>

        @if(session('error'))
            <div class="error-box">
                {{ session('error') }}
            </div>
        @endif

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

        <form
            id="edit-user-form"
            action="{{ route('admin.users.update', $user->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Lengkap <span class="required">*</span></label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    value="{{ old('nama', $user->nama) }}"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100"
                    required>
            </div>

            <div class="form-group">
                <label for="nis">NIS <span class="required">*</span></label>
                <input
                    id="nis"
                    type="text"
                    name="nis"
                    value="{{ old('nis', $user->nis) }}"
                    placeholder="Masukkan NIS"
                    maxlength="30"
                    required>
            </div>

            <div class="form-group">
                <label for="role">Peran Pengguna <span class="required">*</span></label>

                <select id="role" name="role" required>
                    <option value="">Pilih peran pengguna</option>

                    <option value="admin"
                        {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="guru"
                        {{ old('role', $user->role) === 'guru' ? 'selected' : '' }}>
                        Guru
                    </option>

                    <option value="murid"
                        {{ old('role', $user->role) === 'murid' ? 'selected' : '' }}>
                        Siswa
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas</label>

                <select id="kelas" name="kelas">
                    <option value="">Pilih kelas siswa</option>

                    @if($user->kelas && !$kelas->contains('nama_kelas', $user->kelas))
                        <option value="{{ $user->kelas }}"
                            @selected(old('kelas', $user->kelas) === $user->kelas)>
                            {{ $user->kelas }} (Data kelas sebelumnya)
                        </option>
                    @endif

                    @foreach($kelas as $item)
                        <option
                            value="{{ $item->nama_kelas }}"
                            @selected(old('kelas', $user->kelas) === $item->nama_kelas)>
                            {{ $item->nama_kelas }}
                            — {{ $item->jurusan->nama_jurusan ?? 'Tanpa Jurusan' }}
                        </option>
                    @endforeach
                </select>

                <span class="help-text">
                    Pilih kelas yang sudah terdaftar di menu Kelas & Jurusan.
                    Kelas wajib dipilih untuk akun Siswa.
                </span>
            </div>

            <div class="buttons">
                <button
                    type="button"
                    class="save-button"
                    onclick="showConfirmation()">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.users.index') }}" class="back-button">
                    Batal
                </a>
            </div>

        </form>

    </section>

</main>

{{-- MODAL KONFIRMASI --}}
<div class="modal" id="confirmation-modal">
    <div class="modal-content">

        <div class="modal-icon">
            <i>✓</i>
        </div>

        <h2>Konfirmasi Perubahan</h2>

        <p>
            Apakah kamu yakin ingin menyimpan perubahan data pengguna ini?
        </p>

        <div class="modal-actions">
            <button
                type="button"
                class="cancel-button"
                onclick="closeConfirmation()">
                Batal
            </button>

            <button
                type="button"
                class="confirm-button"
                onclick="submitEditForm()">
                Ya, Simpan
            </button>
        </div>

    </div>
</div>

<script>
    function showConfirmation() {
        const form = document.getElementById('edit-user-form');

        if (!form.reportValidity()) {
            return;
        }

        document.getElementById('confirmation-modal').style.display = 'flex';
    }

    function closeConfirmation() {
        document.getElementById('confirmation-modal').style.display = 'none';
    }

    function submitEditForm() {
        HTMLFormElement.prototype.submit.call(
            document.getElementById('edit-user-form')
        );
    }

    document.getElementById('confirmation-modal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeConfirmation();
        }
    });
</script>

</body>
</html>