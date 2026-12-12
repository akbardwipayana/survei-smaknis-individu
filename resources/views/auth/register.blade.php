<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Siswa | SMAKNIS</title>

    <script>
        try {
            document.documentElement.setAttribute(
                'data-theme',
                localStorage.getItem('smaknis-theme') || 'light'
            );
        } catch (e) {}
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        :root {
            color-scheme: light;
            --page-bg: #eef4ff;
            --card-bg: #fff;
            --text: #172554;
            --muted: #64748b;
            --border: #dbe5f3;
            --input-bg: #f8faff;
            --soft-bg: #eff6ff;
            --soft-border: #bfdbfe;
            --primary: #2563eb;
            --shadow: 0 25px 80px rgba(30, 64, 175, .13);
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --page-bg: #080f20;
            --card-bg: #111c31;
            --text: #e5edff;
            --muted: #9aabc5;
            --border: #293a56;
            --input-bg: #0c172a;
            --soft-bg: #172b4b;
            --soft-border: #294b7c;
            --primary: #4b8bff;
            --shadow: 0 25px 80px rgba(0, 0, 0, .35);
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
            background:
                radial-gradient(circle at 10% 10%, rgba(59,130,246,.15), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(37,99,235,.13), transparent 30%),
                var(--page-bg);
            color: var(--text);
            transition: .3s;
        }

        .register-wrapper {
            width: 100%;
            max-width: 1050px;
            display: grid;
            grid-template-columns: .88fr 1.12fr;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .brand-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 45px 32px;
            color: white;
            background: linear-gradient(145deg, #173da9, #2563eb 55%, #60a5fa);
        }

        .brand-content {
            max-width: 340px;
        }

        .school-logo {
            width: 125px;
            height: 125px;
            object-fit: contain;
            margin-bottom: 20px;
            filter: drop-shadow(0 10px 18px rgba(0,0,0,.2));
        }

        .brand-panel h1 {
            font-size: 35px;
            font-weight: 850;
            letter-spacing: 2px;
        }

        .brand-panel h1 span {
            color: #bfdbfe;
        }

        .brand-line {
            width: 55px;
            height: 4px;
            background: white;
            border-radius: 10px;
            margin: 18px auto;
        }

        .brand-panel p {
            color: #e0edff;
            font-size: 13px;
            line-height: 1.9;
        }

        .brand-caption {
            margin-top: 18px;
            color: #dbeafe;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .brand-badge {
            display: inline-block;
            margin-top: 28px;
            padding: 9px 15px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 30px;
            background: rgba(255,255,255,.1);
            font-size: 10px;
        }

        .form-panel {
            padding: 32px 48px;
        }

        .top-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 22px;
        }

        .theme-toggle {
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: var(--input-bg);
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-heading {
            margin-bottom: 20px;
        }

        .tag {
            display: inline-block;
            padding: 7px 12px;
            margin-bottom: 12px;
            border-radius: 20px;
            background: var(--soft-bg);
            color: var(--primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .form-heading h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .role-box {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 15px;
            margin-bottom: 18px;
            border: 1px solid var(--soft-border);
            border-radius: 13px;
            background: var(--soft-bg);
        }

        .role-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: rgba(59,130,246,.15);
            color: var(--primary);
            font-size: 20px;
        }

        .role-info small {
            display: block;
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .role-info strong {
            color: var(--primary);
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 15px;
        }

        .form-group {
            min-width: 0;
            margin-bottom: 15px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: 700;
        }

        .input-wrapper {
            position: relative;
        }

        input, select {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            background: var(--input-bg);
            color: var(--text);
            font-size: 13px;
            transition: .2s;
        }

        input::placeholder {
            color: var(--muted);
            opacity: .75;
        }

        input:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(59,130,246,.12);
        }

        select:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .password-input {
            padding-right: 85px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .error {
            margin-top: 6px;
            color: #ef4444;
            font-size: 11px;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 16px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fef2f2;
            color: #991b1b;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert ul {
            padding-left: 18px;
            margin-top: 5px;
        }

        .submit-btn {
            width: 100%;
            height: 49px;
            margin-top: 5px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(120deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(37,99,235,.22);
            transition: .2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .login-link, .back-link, .footer-note {
            text-align: center;
            font-size: 12px;
        }

        .login-link {
            margin-top: 19px;
            color: var(--muted);
        }

        .login-link a {
            color: var(--primary);
            font-weight: 800;
            text-decoration: none;
        }

        .back-link {
            display: block;
            margin-top: 15px;
            color: var(--muted);
            text-decoration: none;
        }

        .footer-note {
            margin-top: 20px;
            color: var(--muted);
            font-size: 10px;
        }

        @media (max-width: 850px) {
            .register-wrapper {
                max-width: 570px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 28px 20px;
            }

            .school-logo {
                width: 85px;
                height: 85px;
                margin-bottom: 8px;
            }

            .brand-panel h1 {
                font-size: 27px;
            }

            .brand-line {
                margin: 10px auto;
            }

            .brand-badge {
                margin-top: 13px;
            }

            .form-panel {
                padding: 28px 32px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
                align-items: flex-start;
            }

            .register-wrapper {
                border-radius: 18px;
            }

            .form-panel {
                padding: 23px 19px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full {
                grid-column: auto;
            }

            .form-heading h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    <section class="brand-panel">
        <div class="brand-content">
            <img
                src="{{ asset('images/logo-smaknis.png') }}"
                alt="Logo SMAKNIS"
                class="school-logo"
            >

            <h1>SMAK<span>NIS</span></h1>
            <div class="brand-line"></div>

            <p>
                Sistem Informasi Survei Siswa.
                Bergabunglah dan sampaikan pendapatmu
                untuk mendukung sekolah yang lebih baik.
            </p>

            <div class="brand-caption">
                SUARA SISWA, PERUBAHAN SEKOLAH
            </div>

            <div class="brand-badge">
                SISTEM INFORMASI SURVEI SISWA
            </div>
        </div>
    </section>

    <main class="form-panel">

        <div class="top-actions">
            <button type="button" class="theme-toggle" id="themeToggle">
                <span id="themeIcon">🌙</span>
                <span id="themeLabel">Mode Gelap</span>
            </button>
        </div>

        <div class="form-heading">
            <div class="tag">PENDAFTARAN AKUN</div>
            <h2>Buat Akun Baru</h2>
            <p>
                Lengkapi informasi berikut untuk membuat
                akun siswa SMAKNIS.
            </p>
        </div>

        <div class="role-box">
            <div class="role-icon">♙</div>
            <div class="role-info">
                <small>JENIS AKUN</small>
                <strong>Murid / Siswa</strong>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert">
                <strong>Registrasi gagal!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group full">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >
                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="nis">Nomor Induk Siswa (NIS)</label>
                    <input
                        type="text"
                        id="nis"
                        name="nis"
                        value="{{ old('nis') }}"
                        placeholder="Masukkan NIS"
                        maxlength="30"
                        autocomplete="username"
                        required
                    >
                    @error('nis')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                                <div class="form-group full">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Contoh: nama@gmail.com"
                        maxlength="255"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


<div class="form-group full">
    <label for="no_hp">Nomor HP / WhatsApp</label>
    <input
        type="tel"
        id="no_hp"
        name="no_hp"
        value="{{ old('no_hp') }}"
        placeholder="Contoh: 081234567890"
        maxlength="25"
        autocomplete="tel"
        inputmode="tel"
        required
    >
    @error('no_hp')
        <div class="error">{{ $message }}</div>
    @enderror
</div>


                <div class="form-group">
                    <label for="jurusan_id">Jurusan</label>
                    <select id="jurusan_id" name="jurusan_id" required>
                        <option value="">-- Pilih Jurusan --</option>

                        @foreach ($jurusans as $jurusan)
                            <option
                                value="{{ $jurusan->id }}"
                                {{ (string) old('jurusan_id') === (string) $jurusan->id ? 'selected' : '' }}
                            >
                                {{ $jurusan->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>

                    @error('jurusan_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kelas_id">Kelas</label>
                    <select
                        id="kelas_id"
                        name="kelas_id"
                        data-old="{{ old('kelas_id') }}"
                        required
                        disabled
                    >
                        <option value="">-- Pilih Jurusan Dahulu --</option>

                        @foreach ($jurusans as $jurusan)
                            @foreach ($jurusan->kelas as $kelas)
                                <option
                                    value="{{ $kelas->id }}"
                                    data-jurusan="{{ $jurusan->id }}"
                                >
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>

                    @error('kelas_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            class="password-input"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                        >Lihat</button>
                    </div>

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            class="password-input"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password_confirmation"
                        >Lihat</button>
                    </div>
                </div>

            </div>

            <button type="submit" class="submit-btn">
                Daftar Sekarang →
            </button>
        </form>

        <div class="login-link">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </div>

        <a href="{{ url('/') }}" class="back-link">
            ← Kembali ke Beranda
        </a>

        <div class="footer-note">
            © {{ date('Y') }} SMAKNIS — Sistem Informasi Survei Siswa
        </div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // TEMA
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const themeLabel = document.getElementById('themeLabel');

    function updateThemeButton() {
        const dark = document.documentElement.getAttribute('data-theme') === 'dark';
        themeIcon.textContent = dark ? '☀️' : '🌙';
        themeLabel.textContent = dark ? 'Mode Terang' : 'Mode Gelap';
    }

    updateThemeButton();

    themeToggle.addEventListener('click', function () {
        const dark = document.documentElement.getAttribute('data-theme') === 'dark';
        const next = dark ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', next);

        try {
            localStorage.setItem('smaknis-theme', next);
        } catch (e) {}

        updateThemeButton();
    });

    // PASSWORD
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);

            if (!input) return;

            input.type = input.type === 'password' ? 'text' : 'password';
            this.textContent = input.type === 'password' ? 'Lihat' : 'Sembunyikan';
        });
    });

    // DROPDOWN KELAS BERDASARKAN JURUSAN
    const jurusanSelect = document.getElementById('jurusan_id');
    const kelasSelect = document.getElementById('kelas_id');

    if (!jurusanSelect || !kelasSelect) return;

    const semuaKelas = Array.from(
        kelasSelect.querySelectorAll('option[data-jurusan]')
    );

    const kelasLama = kelasSelect.dataset.old || '';

    function tampilkanKelas(resetPilihan) {
        const jurusanId = jurusanSelect.value;

        kelasSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';

        if (!jurusanId) {
            placeholder.textContent = '-- Pilih Jurusan Dahulu --';
            kelasSelect.appendChild(placeholder);
            kelasSelect.disabled = true;
            return;
        }

        placeholder.textContent = '-- Pilih Kelas --';
        kelasSelect.appendChild(placeholder);

        let jumlah = 0;

        semuaKelas.forEach(function (kelas) {
            if (kelas.dataset.jurusan === jurusanId) {
                const option = kelas.cloneNode(true);

                if (!resetPilihan && option.value === kelasLama) {
                    option.selected = true;
                }

                kelasSelect.appendChild(option);
                jumlah++;
            }
        });

        kelasSelect.disabled = jumlah === 0;

        if (jumlah === 0) {
            placeholder.textContent = '-- Belum ada kelas --';
        }
    }

    jurusanSelect.addEventListener('change', function () {
        tampilkanKelas(true);
    });

    tampilkanKelas(false);
});
</script>

</body>
</html>