<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Kata Sandi | SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 35px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 10% 15%, #dbeafe 0, transparent 32%),
                radial-gradient(circle at 90% 85%, #e0e7ff 0, transparent 35%),
                #f5f8ff;
        }

        .recovery-card {
            width: 100%;
            max-width: 510px;
            padding: 42px;
            background: rgba(255, 255, 255, .96);
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 25px;
            box-shadow: 0 25px 80px rgba(30, 64, 175, .10);
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 19px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            color: white;
            font-size: 25px;
            box-shadow: 0 9px 22px rgba(37, 99, 235, .24);
        }

        .heading {
            color: #172554;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-bottom: 10px;
        }

        .subtitle {
            max-width: 370px;
            margin: 0 auto;
            color: #718096;
            font-size: 13px;
            line-height: 1.8;
        }

        .info-box {
            display: flex;
            gap: 11px;
            padding: 14px 15px;
            margin: 25px 0;
            border: 1px solid #dbeafe;
            border-radius: 13px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.7;
        }

        .info-symbol {
            font-size: 18px;
            flex-shrink: 0;
        }

        .form-label {
            margin-bottom: 8px;
            color: #25334a;
            font-size: 12px;
            font-weight: 700;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
        }

        .form-control {
            min-height: 51px;
            padding: 12px 15px 12px 43px;
            border: 1px solid #dce3ed;
            border-radius: 12px;
            background: #fff;
            color: #172033;
            font-size: 13px;
            transition: .2s ease;
        }

        .form-control:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, .12);
        }

        textarea.form-control {
            min-height: 112px;
            padding: 14px 15px;
            resize: vertical;
        }

        .form-control::placeholder {
            color: #a0aabb;
        }

        .field-hint {
            margin-top: 6px;
            color: #94a3b8;
            font-size: 10px;
        }

        .btn-submit {
            width: 100%;
            min-height: 52px;
            margin-top: 7px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(110deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 9px 20px rgba(37, 99, 235, .19);
            transition: .2s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            background: linear-gradient(110deg, #1d4ed8, #1e40af);
            box-shadow: 0 12px 25px rgba(37, 99, 235, .25);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563eb;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .back-link:hover {
            color: #1e40af;
        }

        .footer-note {
            margin-top: 25px;
            padding-top: 18px;
            border-top: 1px solid #edf1f7;
            color: #a0aabb;
            text-align: center;
            font-size: 10px;
        }

        @media(max-width: 520px) {
            .recovery-card {
                padding: 30px 23px;
                border-radius: 20px;
            }

            .heading {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="recovery-card">

    <div class="text-center">
        <div class="brand-icon">🔐</div>

        <h1 class="heading">Lupa Kata Sandi?</h1>

        <p class="subtitle">
            Pulihkan akses akun SMAKNIS dengan mengirimkan
            permintaan verifikasi kepada Admin.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-4 mb-0 small">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mt-4 mb-0 small">
            <strong>Permintaan belum dapat dikirim.</strong>
            <ul class="mb-0 mt-2 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="info-box">
        <span class="info-symbol">ⓘ</span>
        <div>
            <strong>Verifikasi keamanan akun</strong><br>
            Masukkan email dan nomor HP yang sudah terdaftar.
            Admin akan memeriksa permintaan sebelum mengatur kata sandi baru.
        </div>
    </div>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">
                Email Terdaftar
            </label>

            <div class="input-wrap">
                <span class="input-icon">✉</span>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email akun"
                    maxlength="255"
                    autocomplete="email"
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">
                Nomor HP Terdaftar
            </label>

            <div class="input-wrap">
                <span class="input-icon">☎</span>
                <input
                    type="tel"
                    name="no_hp"
                    id="no_hp"
                    class="form-control"
                    value="{{ old('no_hp') }}"
                    placeholder="Contoh: 081234567890"
                    maxlength="25"
                    autocomplete="tel"
                    inputmode="tel"
                    required
                >
            </div>

            <div class="field-hint">
                Gunakan nomor HP yang tercatat pada profil akun SMAKNIS.
            </div>
        </div>

        <div class="mb-4">
            <label for="alasan" class="form-label">
                Alasan Permintaan
            </label>

            <textarea
                name="alasan"
                id="alasan"
                class="form-control"
                placeholder="Jelaskan mengapa Anda membutuhkan pemulihan kata sandi..."
                maxlength="1000"
                required
            >{{ old('alasan') }}</textarea>
        </div>

        <button type="submit" class="btn-submit">
            Kirim Permintaan ke Admin →
        </button>
    </form>

    <div class="text-center">
        <a href="{{ route('login') }}" class="back-link">
            ← Kembali ke halaman login
        </a>
    </div>

    <div class="footer-note">
        SMAKNIS · Sistem Survei Siswa
    </div>

</div>

</body>
</html>