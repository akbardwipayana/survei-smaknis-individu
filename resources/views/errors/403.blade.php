<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Forbidden - Survei SMAKNIS</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f4f6fb;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #1e293b;
        }

        .error-card {
            background: white;
            width: 100%;
            max-width: 550px;
            padding: 45px 35px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        }

        .error-code {
            font-size: 75px;
            font-weight: bold;
            color: #dc2626;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 15px;
        }

        p {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .info {
            background: #fff1f2;
            color: #9f1239;
            padding: 16px;
            border-radius: 9px;
            margin: 25px 0;
            font-size: 14px;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 13px 23px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .footer {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <div class="error-card">
        <div class="error-code">403</div>

        <h1>Akses Ditolak</h1>

        <p>
            Kamu sudah login, tetapi tidak memiliki izin
            untuk membuka halaman ini.
        </p>

        <div class="info">
            Contoh: murid membuka halaman admin,
            atau guru mencoba membuka survei milik guru lain.
        </div>

        <a href="/dashboard" class="btn">Kembali ke Dashboard</a>

        <div class="footer">
            Sistem Informasi Survei SMAKNIS
        </div>
    </div>

</body>
</html>