<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Bantuan | SMAKNIS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,sans-serif;background:#f5f8ff;color:#172554}
        nav{height:72px;background:white;border-bottom:1px solid #e5eaf2;display:flex;align-items:center;justify-content:space-between;padding:0 7%}
        .brand{font-size:19px;font-weight:800;color:#1d4ed8;text-decoration:none}
        nav a:last-child{font-size:13px;color:#475569;text-decoration:none;font-weight:700}
        .hero{padding:65px 20px 45px;text-align:center;background:linear-gradient(135deg,#eff6ff,#fff)}
        .tag{display:inline-block;background:#dbeafe;color:#1d4ed8;padding:8px 14px;border-radius:30px;font-size:11px;font-weight:800}
        h1{font-size:36px;letter-spacing:-1.5px;margin:17px 0 12px}
        .hero p{max-width:600px;margin:auto;color:#64748b;font-size:14px;line-height:1.8}
        .container{max-width:1000px;margin:35px auto;padding:0 20px}
        .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
        .card{background:white;border:1px solid #e5eaf2;border-radius:17px;padding:24px;box-shadow:0 8px 25px rgba(15,23,42,.035)}
        .icon{width:45px;height:45px;background:#eff6ff;border-radius:13px;display:grid;place-items:center;font-size:21px}
        h3{font-size:15px;margin:17px 0 9px}
        .card p{font-size:12px;color:#64748b;line-height:1.8;margin:0}
        .cta{margin:35px 0;background:#1e40af;color:white;border-radius:22px;padding:38px;text-align:center}
        .cta h2{font-size:23px;margin:0 0 10px}
        .cta p{font-size:13px;color:#dbeafe;line-height:1.7;margin:0 0 23px}
        .btn{display:inline-block;background:white;color:#1d4ed8;padding:13px 20px;border-radius:10px;text-decoration:none;font-size:12px;font-weight:800}
        footer{text-align:center;padding:28px;color:#94a3b8;font-size:11px}
        @media(max-width:700px){nav{padding:0 20px}.grid{grid-template-columns:1fr}h1{font-size:29px}.cta{padding:30px 20px}}
    </style>
</head>
<body>

<nav>
    <a href="/" class="brand">SMAKNIS.</a>
    <a href="/">Kembali ke Beranda</a>
</nav>

<section class="hero">
    <span class="tag">PUSAT BANTUAN SMAKNIS</span>
    <h1>Ada yang bisa kami bantu?</h1>
    <p>
        Temukan informasi seputar sistem survei sekolah.
        Jika memiliki kendala atau masukan, silakan sampaikan kepada Admin.
    </p>
</section>

<main class="container">
    <div class="grid">
        <div class="card">
            <div class="icon">📋</div>
            <h3>Pengisian Survei</h3>
            <p>Masuk menggunakan akun siswa, pilih survei yang tersedia, lalu isi seluruh pertanyaan sesuai petunjuk.</p>
        </div>

        <div class="card">
            <div class="icon">🔐</div>
            <h3>Akun dan Login</h3>
            <p>Gunakan akun yang sudah terdaftar. Jika mengalami masalah akses, hubungi Admin sekolah.</p>
        </div>

        <div class="card">
            <div class="icon">💬</div>
            <h3>Saran dan Kritik</h3>
            <p>Kirimkan ide, kritik, atau usulan perbaikan agar sistem dan lingkungan sekolah menjadi lebih baik.</p>
        </div>
    </div>

    <section class="cta">
        <h2>Suarakan ide dan masukanmu</h2>
        <p>Setiap masukan akan diteruskan kepada Admin untuk ditinjau dan ditindaklanjuti.</p>
        <a href="{{ route('saran-sarana.create') }}" class="btn">Kirim Saran & Sarana →</a>
    </section>
</main>

<footer>© {{ date('Y') }} Sistem Survei SMAKNIS.</footer>

</body>
</html>