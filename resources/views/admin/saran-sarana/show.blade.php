<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Masukan | SMAKNIS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px;
            background: #f3f6fb;
            color: #172b4d;
            font-family: Inter, sans-serif;
        }
        .container { max-width: 850px; margin: auto; }
        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
        }
        .card {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 8px 30px #172b4d0a;
        }
        h1 { margin: 0 0 8px; font-size: 26px; }
        .muted { color: #718096; font-size: 14px; }
        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin: 25px 0;
        }
        .info div {
            padding: 15px;
            background: #f7f9fc;
            border-radius: 11px;
        }
        .info small {
            display: block;
            color: #718096;
            margin-bottom: 7px;
        }
        .info strong { font-size: 14px; }
        .message {
            padding: 20px;
            background: #f7f9fc;
            border-radius: 12px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }
        label {
            display: block;
            margin: 24px 0 9px;
            font-weight: 700;
            font-size: 14px;
        }
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce3ee;
            border-radius: 9px;
            font: inherit;
            background: white;
        }
        button {
            margin-top: 14px;
            padding: 12px 19px;
            background: #2563eb;
            color: white;
            border: 0;
            border-radius: 9px;
            font-weight: 700;
            cursor: pointer;
        }
        .delete {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }
        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }
        .alert {
            padding: 13px;
            border-radius: 9px;
            background: #dcfce7;
            color: #166534;
            margin-bottom: 18px;
        }
        @media(max-width: 600px) {
            body { padding: 16px; }
            .card { padding: 20px; }
            .info { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="container">

    <a class="back" href="{{ route('admin.saran-sarana.index') }}">← Kembali ke daftar masukan</a>

    <div class="card">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <h1>{{ $saranMasukan->judul }}</h1>
        <p class="muted">Detail masukan yang dikirim melalui sistem Survei SMAKNIS.</p>

        <div class="info">
            <div>
                <small>Nama Pengirim</small>
                <strong>{{ $saranMasukan->nama }}</strong>
            </div>
            <div>
                <small>Kelas</small>
                <strong>{{ $saranMasukan->kelas ?: 'Tidak dicantumkan' }}</strong>
            </div>
            <div>
                <small>Kategori</small>
                <strong>{{ ucfirst($saranMasukan->kategori) }}</strong>
            </div>
            <div>
                <small>Tanggal Masuk</small>
                <strong>{{ $saranMasukan->created_at->format('d F Y, H:i') }}</strong>
            </div>
        </div>

        <label>Isi Masukan</label>
        <div class="message">{{ $saranMasukan->pesan }}</div>

        <form method="POST" action="{{ route('admin.saran-sarana.status', $saranMasukan->id) }}">
            @csrf
            @method('PATCH')

            <label for="status">Status Penanganan</label>
            <select name="status" id="status" required>
                <option value="belum_dibaca" @selected($saranMasukan->status == 'belum_dibaca')>Belum Dibaca</option>
                <option value="diproses" @selected($saranMasukan->status == 'diproses')>Sedang Diproses</option>
                <option value="selesai" @selected($saranMasukan->status == 'selesai')>Selesai</option>
            </select>

            <button type="submit">Simpan Perubahan Status</button>
        </form>

        <div class="actions">
            <form method="POST"
                  action="{{ route('admin.saran-sarana.destroy', $saranMasukan->id) }}"
                  onsubmit="return confirm('Yakin ingin menghapus masukan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete">Hapus Masukan</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>