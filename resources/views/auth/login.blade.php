<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Survei SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 85px 25px 35px;
            font-family: 'Segoe UI', sans-serif;
            color: #172554;
            background:
                radial-gradient(ellipse at 10% 10%, rgba(59, 130, 246, .20), transparent 38%),
                radial-gradient(ellipse at 90% 90%, rgba(99, 102, 241, .16), transparent 38%),
                linear-gradient(135deg, #eff6ff, #f8fafc 50%, #e0e7ff);
            transition: background .3s, color .3s;
        }

        .theme-toggle {
            position: fixed;
            top: 24px;
            right: 28px;
            width: 46px;
            height: 46px;
            border: 1px solid #dbeafe;
            border-radius: 14px;
            background: rgba(255, 255, 255, .9);
            color: #1e40af;
            font-size: 21px;
            cursor: pointer;
            box-shadow: 0 5px 18px rgba(30, 64, 175, .10);
            transition: .25s;
        }

        .theme-toggle:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(30, 64, 175, .17);
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        .login-box {
            position: relative;
            overflow: hidden;
            padding: 42px 38px;
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 26px;
            background: rgba(255, 255, 255, .94);
            box-shadow:
                0 25px 65px rgba(30, 64, 175, .10),
                0 5px 15px rgba(15, 23, 42, .04);
            backdrop-filter: blur(12px);
            transition: background .3s, border .3s;
        }

        .login-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #2563eb, #60a5fa, #818cf8);
        }

        .logo-area {
            width: 88px;
            height: 88px;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 25px;
            background: linear-gradient(145deg, #eff6ff, #dbeafe);
            border: 1px solid #bfdbfe;
            box-shadow: 0 8px 22px rgba(37, 99, 235, .10);
            overflow: hidden;
        }

        .logo-area img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 8px;
        }

        .school-label {
            color: #2563eb;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.2px;
            text-align: center;
            text-transform: uppercase;
        }

        h1 {
            margin: 10px 0;
            color: #172554;
            font-size: 29px;
            font-weight: 800;
            text-align: center;
            letter-spacing: -.7px;
        }

        .subtitle {
            margin-bottom: 32px;
            color: #64748b;
            font-size: 14px;
            text-align: center;
            line-height: 1.6;
        }

        .form-label {
            margin-bottom: 10px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .form-control {
            min-height: 51px;
            padding: 12px 16px;
            color: #1e293b;
            border: 1px solid #dbe3ef;
            border-radius: 13px;
            background: #f8fafc;
            font-size: 14px;
            transition: .2s;
        }

        .form-control:hover {
            border-color: #93c5fd;
        }

        .form-control:focus {
            color: #1e293b;
            background: #fff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, .12);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 55px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            padding: 4px;
            color: #64748b;
            border: none;
            background: transparent;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: #2563eb;
        }

        .login-button {
            width: 100%;
            min-height: 52px;
            margin-top: 10px;
            color: white;
            font-weight: 700;
            font-size: 14px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            box-shadow: 0 9px 22px rgba(37, 99, 235, .23);
            transition: .25s;
        }

        .login-button:hover {
            color: white;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, .30);
        }

        .back-button {
            width: 100%;
            min-height: 46px;
            margin-top: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #334155;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            background: #f8fafc;
            transition: .2s;
        }

        .back-button:hover {
            color: #1d4ed8;
            background: #eff6ff;
            border-color: #93c5fd;
        }

        .register-text {
            margin-top: 21px;
            color: #64748b;
            font-size: 13px;
            text-align: center;
        }

        .register-link {
            color: #2563eb;
            font-weight: 800;
            text-decoration: none;
        }

        .register-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .alert-danger {
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 12px;
            background: #fff1f2;
            font-size: 13px;
        }

        .alert-success {
            border-radius: 12px;
            font-size: 13px;
        }

        .footer-text {
            margin-top: 27px;
            color: #94a3b8;
            font-size: 12px;
            text-align: center;
        }

        /* MODE GELAP */
        body.dark-mode {
            color: #f8fafc;
            background:
                radial-gradient(circle at 15% 15%, #1e3a8a 0, transparent 35%),
                radial-gradient(circle at 85% 85%, #312e81 0, transparent 35%),
                #080b14;
        }

        body.dark-mode .theme-toggle {
            color: #f8fafc;
            background: #111827;
            border-color: #334155;
        }

        body.dark-mode .login-box {
            border-color: #293548;
            background: linear-gradient(145deg, #151d2b, #0b1120);
            box-shadow: 0 25px 70px rgba(0, 0, 0, .55);
        }

        body.dark-mode .logo-area {
            background: #1e293b;
            border-color: #334155;
        }

        body.dark-mode .school-label {
            color: #60a5fa;
        }

        body.dark-mode h1 {
            color: #f8fafc;
        }

        body.dark-mode .subtitle {
            color: #94a3b8;
        }

        body.dark-mode .form-label {
            color: #e2e8f0;
        }

        body.dark-mode .form-control {
            color: #f8fafc;
            border-color: #334155;
            background: #0b1220;
        }

        body.dark-mode .form-control:focus {
            color: #fff;
            background: #0b1220;
            border-color: #3b82f6;
        }

        body.dark-mode .form-control::placeholder {
            color: #64748b;
        }

        body.dark-mode .password-toggle {
            color: #94a3b8;
        }

        body.dark-mode .password-toggle:hover {
            color: #fff;
        }

        body.dark-mode .back-button {
            color: #cbd5e1;
            border-color: #334155;
            background: #111827;
        }

        body.dark-mode .back-button:hover {
            color: white;
            background: #1e293b;
        }

        body.dark-mode .register-text {
            color: #94a3b8;
        }

        body.dark-mode .register-link {
            color: #60a5fa;
        }

        body.dark-mode .alert-danger {
            color: #fecaca;
            border-color: #7f1d1d;
            background: #35151b;
        }

        body.dark-mode .footer-text {
            color: #64748b;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 30px 23px;
                border-radius: 22px;
            }

            h1 {
                font-size: 24px;
            }

            .theme-toggle {
                top: 15px;
                right: 15px;
            }
        }
    </style>
</head>

<body>

<button type="button" class="theme-toggle" id="themeToggle"
        aria-label="Ganti tema" title="Ganti mode terang atau gelap">
    🌙
</button>

<div class="login-container">

    <div class="login-box">

        <div class="logo-area">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo SMAKNIS"
                 onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-size:30px;font-weight:800;color:#60a5fa\'>S</span>';">
        </div>

        <div class="school-label">Sistem Informasi Sekolah</div>

        <h1>Survei SMAKNIS</h1>

        <p class="subtitle">
            Silakan masuk menggunakan akun sekolah Anda
        </p>

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Login gagal!</strong>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="mb-4">
                <label for="identifier" class="form-label">
                    Nama Lengkap / NIS
                </label>

                <input
                    type="text"
                    name="identifier"
                    id="identifier"
                    class="form-control"
                    placeholder="Masukkan nama lengkap atau NIS"
                    value="{{ old('identifier') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">
                    Password
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                        aria-label="Tampilkan password"
                    >
                        <span id="eyeIcon">◉</span>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-button">
                Masuk ke Dashboard →
            </button>
                </form>

        <div class="text-end mt-3 mb-2">
            <a href="{{ route('password.request') }}"
               class="register-link">
                Lupa Kata Sandi?
            </a>
        </div>

        <a href="/" class="back-button">
            ← Kembali ke Beranda
        </a>

        <div class="register-text">
            Belum punya akun?
            <a href="{{ route('register') }}" class="register-link">
                Daftar
            </a>
        </div>

        <div class="footer-text">
            © {{ date('Y') }} SMAKNIS. All Rights Reserved.
        </div>

    </div>
</div>

<script>
    // MODE TERANG DAN GELAP
    const themeToggle = document.getElementById('themeToggle');

    function applyTheme(theme) {
        document.body.classList.toggle('dark-mode', theme === 'dark');

        themeToggle.textContent = theme === 'dark' ? '☀️' : '🌙';

        localStorage.setItem('smaknis-theme', theme);
    }

    const savedTheme = localStorage.getItem('smaknis-theme') || 'light';

    applyTheme(savedTheme);

    themeToggle.addEventListener('click', function () {
        const darkActive = document.body.classList.contains('dark-mode');

        applyTheme(darkActive ? 'light' : 'dark');
    });

    // TAMPILKAN / SEMBUNYIKAN PASSWORD
    document.getElementById('togglePassword').addEventListener('click', function () {
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.textContent = '◎';
        } else {
            password.type = 'password';
            icon.textContent = '◉';
        }
    });
</script>

</body>
</html>