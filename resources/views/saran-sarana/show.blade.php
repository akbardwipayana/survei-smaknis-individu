<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pengajuan | SMAKNIS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: #f3f6fb;
            color: #1b2b45;
        }

        .topbar {
            min-height: 70px;
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #102b54;
            color: white;
        }

        .brand { font-size: 19px; font-weight: 800; }
        .topbar a { color: #dce9ff; text-decoration: none; font-size: 12px; font-weight: 700; }

        .container {
            width: min(950px, calc(100% - 30px));
            margin: 35px auto 60px;
        }

        .heading { margin-bottom: 22px; }

        .heading h1 {
            margin: 0 0 7px;
            color: #19375f;
            font-size: 25px;
        }

        .heading p {
            margin: 0;
            color: #8995a8;
            font-size: 13px;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 10px;
            background: #e8f8ef;
            color: #17683e;
            font-size: 12px;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(260px, .8fr);
            gap: 20px;
            align-items: start;
        }

        .card {
            padding: 25px;
            border: 1px solid #e7edf5;
            border-radius: 15px;
            background: white;
            box-shadow: 0 8px 25px #18365f08;
        }

        .card h2 {
            margin: 0 0 21px;
            color: #1d3b65;
            font-size: 16px;
        }

        .type-label {
            display: inline-block;
            padding: 7px 11px;
            margin-bottom: 15px;
            border-radius: 20px;
            background: #eaf2ff;
            color: #245fa8;
            font-size: 10px;
            font-weight: 800;
        }

        .title-text {
            margin: 0 0 22px;
            color: #203c64;
            font-size: 21px;
            line-height: 1.5;
        }

        .detail-row {
            padding: 14px 0;
            border-top: 1px solid #edf1f6;
        }

        .detail-row small {
            display: block;
            margin-bottom: 7px;
            color: #8a97aa;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .detail-row div {
            color: #43546d;
            font-size: 13px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .message {
            padding: 16px;
            border: 1px solid #e9eef5;
            border-radius: 11px;
            background: #fafcff;
            white-space: pre-line;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #445671;
            font-size: 11px;
            font-weight: 800;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce5f0;
            border-radius: 9px;
            outline: none;
            background: #fbfcfe;
            color: #344760;
            font: inherit;
            font-size: 12px;
        }

        .primary-btn {
            width: 100%;
            padding: 13px;
            margin-top: 13px;
            border: 0;
            border-radius: 9px;
            background: #1e5da6;
            color: white;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .delete-btn {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border: 1px solid #f2d3d5;
            border-radius: 9px;
            background: #fff5f5;
            color: #bd414b;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 15px;
            border: 1px solid #dce5f1;
            border-radius: 9px;
            background: white;
            color: #34577f;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .status-belum_dibaca { background: #fff5df; color: #a36c10; }
        .status-diproses { background: #eaf2ff; color: #2864a8; }
        .status-disetujui { background: #e4f7ec; color: #16814b; }
        .status-ditolak { background: #ffeded; color: #bd3d48; }
        .status-selesai { background: #e9f7f1; color: #277d5c; }

        .help-text {
            margin: 12px 0 0;
            color: #8995a8;
            font-size: 11px;
            line-height: 1.7;
        }

        @media(max-width: 720px) {
            .layout { grid-template-columns: 1fr; }
            .card { padding: 20px; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">SMAKNIS <span style="font-weight:400;color:#b9d2f4">/ ADMIN</span></div>
    <a href="{{ route('admin.saran-sarana.index') }}">Daftar Pengajuan</a>
</header>

<main class="container">

    <div class="heading">
        <h1>Detail Pengajuan</h1>
        <p>Baca informasi pengajuan dan tentukan tindak lanjut dari Admin.</p>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="layout">

        <section class="card">
            @if($saranMasukan->jenis_pengajuan === 'permintaan_survei')
                <span class="type-label">PERMINTAAN SURVEI GURU</span>
            @else
                <span class="type-label" style="background:#f0f2f6;color:#65748b">MASUKAN UMUM</span>
            @endif

            <h2>Informasi Pengajuan</h2>

            <h3 class="title-text">{{ $saranMasukan->judul }}</h3>

            <div class="detail-row">
                <small>Nama Pengirim</small>
                <div>{{ $saranMasukan->nama }}</div>
            </div>

            <div class="detail-row">
                <small>Kelas</small>
                <div>{{ $saranMasukan->kelas ?: 'Tidak dicantumkan' }}</div>
            </div>

            <div class="detail-row">
                <small>Kategori</small>
                <div>{{ ucfirst($saranMasukan->kategori) }}</div>
            </div>

            @if($saranMasukan->jenis_pengajuan === 'permintaan_survei')
                <div class="detail-row">
                    <small>Kategori Survei yang Diminta</small>
                    <div>{{ $saranMasukan->kategori_survei ?: '-' }}</div>
                </div>
            @endif

            <div class="detail-row">
                <small>Tanggal Pengajuan</small>
                <div>{{ $saranMasukan->created_at?->format('d F Y, H:i') ?? '-' }}</div>
            </div>

            <div class="detail-row">
                <small>Isi Pengajuan / Alasan</small>
                <div class="message">{{ $saranMasukan->pesan }}</div>
            </div>

            <div class="detail-row">
                <small>Status Saat Ini</small>
                <div>
                    <span class="status status-{{ $saranMasukan->status }}">
                        {{ ucfirst(str_replace('_', ' ', $saranMasukan->status)) }}
                    </span>
                </div>
            </div>
        </section>

        <aside>
            <section class="card">
                <h2>Tindak Lanjut Admin</h2>

                <form action="{{ route('admin.saran-sarana.status', $saranMasukan) }}"
                    method="POST">
                    @csrf
                    @method('PATCH')

                    <label for="status">Ubah Status Pengajuan</label>

                    <select name="status" id="status" required>
                        <option value="belum_dibaca" {{ $saranMasukan->status === 'belum_dibaca' ? 'selected' : '' }}>
                            Belum Dibaca
                        </option>
                        <option value="diproses" {{ $saranMasukan->status === 'diproses' ? 'selected' : '' }}>
                            Sedang Diproses
                        </option>
                        <option value="disetujui" {{ $saranMasukan->status === 'disetujui' ? 'selected' : '' }}>
                            Disetujui
                        </option>
                        <option value="ditolak" {{ $saranMasukan->status === 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                        <option value="selesai" {{ $saranMasukan->status === 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>

                    <button type="submit" class="primary-btn">
                        Simpan Perubahan Status
                    </button>
                </form>

                @if($saranMasukan->jenis_pengajuan === 'permintaan_survei')
                    <p class="help-text">
                        Jika permintaan disetujui, Admin dapat membuat survei melalui
                        menu pengelolaan survei. Setelah dibuat, Guru dapat mengelola
                        pertanyaan dan opsi jawaban sesuai akses kategorinya.
                    </p>
                @endif
            </section>

            <section class="card" style="margin-top:18px">
                <h2>Hapus Pengajuan</h2>
                <p class="help-text" style="margin-top:0">
                    Pengajuan yang dihapus tidak akan tampil lagi pada daftar.
                </p>

                <form action="{{ route('admin.saran-sarana.destroy', $saranMasukan) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete-btn">
                        Hapus Pengajuan
                    </button>
                </form>
            </section>
        </aside>

    </div>

    <a href="{{ route('admin.saran-sarana.index') }}" class="back-btn">
        ← Kembali ke Daftar Pengajuan
    </a>

</main>

</body>
</html>