<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ulang Kata Sandi | Survei SMAKNIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #eff6ff, #f8fafc, #e0e7ff);
        }
        .box {
            width: 100%;
            max-width: 440px;
            padding: 38px;
            border-radius: 24px;
            background: white;
            box-shadow: 0 20px 60px rgba(30,64,175,.12);
        }
        h2 { color: #172554; font-weight: 800; }
        .form-control { min-height: 50px; border-radius: 12px; }
        .btn-primary {
            min-height: 50px;
            border: 0;
            border-radius: 12px;
            background: #2563eb;
            font-weight: 700;
        }
    </style>
</head>
<body>
<div class="box">
    <div class="text-center mb-4">
        <h2>Kata Sandi Baru</h2>
        <p class="text-secondary">Buat kata sandi baru untuk akun kamu.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email', $email) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kata Sandi Baru</label>
            <input
                type="password"
                name="password"
                class="form-control"
                minlength="8"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Simpan Kata Sandi Baru
        </button>
    </form>
</div>
</body>
</html>