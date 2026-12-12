<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Saran & Sarana | SMAKNIS</title>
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
            width: min(1250px, calc(100% - 36px));
            margin: 35px auto 60px;
        }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 25px;
            color: #18365f;
        }

        .page-heading p {
            margin: 0;
            color: #8390a5;
            font-size: 13px;
        }

        .back-link {
            padding: 11px 15px;
            border: 1px solid #dce5f1;
            border-radius: 9px;
            background: white;
            color: #34577f;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            padding: 19px;
            border: 1px solid #e8edf4;
            border-radius: 13px;
            background: white;
            box-shadow: 0 5px 18px #18365f08;
        }

        .stat-card span {
            display: block;
            margin-bottom: 9px;
            color: #8794a8;
            font-size: 11px;
            font-weight: 700;
        }

        .stat-card strong {
            color: #203e69;
            font-size: 25px;
        }

        .panel {
            overflow: hidden;
            border: 1px solid #e7edf5;
            border-radius: 15px;
            background: white;
            box-shadow: 0 8px 25px #18365f08;
        }

        .panel-heading {
            padding: 21px 23px;
            border-bottom: 1px solid #edf1f6;
        }

        .panel-heading h2 {
            margin: 0 0 6px;
            font-size: 16px;
            color: #1d3b65;
        }

        .panel-heading p {
            margin: 0;
            color: #8995a8;
            font-size: 12px;
        }

        .filters {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
            gap: 10px;
            padding: 18px 22px;
            border-bottom: 1px solid #edf1f6;
        }

        input, select {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #dfe6f0;
            border-radius: 9px;
            background: #fbfcfe;
            color: #354760;
            font: inherit;
            font-size: 12px;
            outline: none;
        }

        input:focus, select:focus { border-color: #4380ca; }

        .filter-btn, .reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 15px;
            border: 0;
            border-radius: 9px;
            background: #1e5da6;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .reset-btn {
            margin-left: 7px;
            background: #edf2f8;
            color: #53647c;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            padding: 14px 17px;
            background: #f8fafd;
            color: #7b8ba2;
            text-align: left;
            font-size: 10px;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        td {
            padding: 16px 17px;
            border-top: 1px solid #f0f3f7;
            color: #4a5b73;
            font-size: 12px;
        }

        tbody tr:hover { background: #fbfdff; }

        .person {
            color: #243f66;
            font-weight: 700;
        }

        .subtext {
            display: block;
            margin-top: 5px;
            color: #9aa5b5;
            font-size: 10px;
        }

        .badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .type-survey { background: #eaf2ff; color: #245fa8; }
        .type-feedback { background: #f0f2f6; color: #65748b; }
        .status-belum_dibaca { background: #fff5df; color: #a36c10; }
        .status-diproses { background: #eaf2ff; color: #2864a8; }
        .status-disetujui { background: #e4f7ec; color: #16814b; }
        .status-ditolak { background: #ffeded; color: #bd3d48; }
        .status-selesai { background: #e9f7f1; color: #277d5c; }

        .detail-btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 8px;
            background: #edf4ff;
            color: #225da4;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
        }

        .empty {
            padding: 45px 20px;
            color: #8996a9;
            text-align: center;
            font-size: 13px;
        }

        .pagination {
            padding: 18px 22px;
            border-top: 1px solid #edf1f6;
        }

        .pagination nav { display: flex; justify-content: flex-end; }

        .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 10px;
            background: #e8f8ef;
            color: #17683e;
            font-size: 12px;
        }

        @media(max-width: 950px) {
            .stats { grid-template-columns: repeat(3, 1fr); }
            .filters { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 600px) {
            .page-heading { align-items: flex-start; flex-direction: column; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .filters { grid-template-columns: 1fr; }
            .container { width: calc(100% - 22px); margin-top: 22px; }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="brand">SMAKNIS <span style="font-weight:400;color:#b9d2f4">/ ADMIN</span></div>
    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
</header>

<main class="container">

    <div class="page-heading">
        <div>
            <h1>Saran & Sarana</h1>
            <p>Kelola masukan warga sekolah dan permintaan survei dari Guru.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="back-link">← Dashboard</a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <span>TOTAL PENGAJUAN</span>
            <strong>{{ $totalMasukan }}</strong>
        </div>
        <div class="stat-card">
            <span>BELUM DIBACA</span>
            <strong>{{ $belumDibaca }}</strong>
        </div>
        <div class="stat-card">
            <span>SEDANG DIPROSES</span>
            <strong>{{ $diproses }}</strong>
        </div>
        <div class="stat-card">
            <span>PERMINTAAN SURVEI</span>
            <strong>{{ $totalPermintaanSurvei }}</strong>
        </div>
        <div class="stat-card">
            <span>SELESAI</span>
            <strong>{{ $selesai }}</strong>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <h2>Daftar Pengajuan</h2>
            <p>Gunakan pencarian dan filter untuk menemukan pengajuan tertentu.</p>
        </div>

        <form method="GET" action="{{ route('admin.saran-sarana.index') }}" class="filters">
            <input type="text" name="q" value="{{ request('q') }}"
                placeholder="Cari nama, judul, atau isi pengajuan...">

            <select name="jenis_pengajuan">
                <option value="">Semua jenis</option>
                <option value="masukan" {{ request('jenis_pengajuan') === 'masukan' ? 'selected' : '' }}>Masukan umum</option>
                <option value="permintaan_survei" {{ request('jenis_pengajuan') === 'permintaan_survei' ? 'selected' : '' }}>Permintaan survei</option>
            </select>

            <select name="kategori">
                <option value="">Semua kategori</option>
                <option value="saran" {{ request('kategori') === 'saran' ? 'selected' : '' }}>Saran</option>
                <option value="kritik" {{ request('kategori') === 'kritik' ? 'selected' : '' }}>Kritik</option>
                <option value="sarana" {{ request('kategori') === 'sarana' ? 'selected' : '' }}>Sarana</option>
            </select>

            <select name="status">
                <option value="">Semua status</option>
                <option value="belum_dibaca" {{ request('status') === 'belum_dibaca' ? 'selected' : '' }}>Belum dibaca</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <div style="display:flex;gap:7px">
                <button type="submit" class="filter-btn">Filter</button>
                <a href="{{ route('admin.saran-sarana.index') }}" class="reset-btn">Reset</a>
            </div>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Jenis Pengajuan</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($masukans as $item)
                        <tr>
                            <td>
                                <span class="person">{{ $item->nama }}</span>
                                <span class="subtext">{{ $item->kelas ?: 'Kelas tidak dicantumkan' }}</span>
                            </td>
                            <td>
                                @if($item->jenis_pengajuan === 'permintaan_survei')
                                    <span class="badge type-survey">Permintaan Survei</span>
                                @else
                                    <span class="badge type-feedback">Masukan Umum</span>
                                @endif
                            </td>
                            <td>
                                <span class="person">{{ $item->judul }}</span>
                                @if($item->jenis_pengajuan === 'permintaan_survei')
                                    <span class="subtext">Kategori survei: {{ $item->kategori_survei ?: '-' }}</span>
                                @endif
                            </td>
                            <td>{{ ucfirst($item->kategori) }}</td>
                            <td>{{ $item->created_at?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                <span class="badge status-{{ $item->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.saran-sarana.show', $item) }}" class="detail-btn">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    Belum ada pengajuan yang sesuai dengan filter.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($masukans->hasPages())
            <div class="pagination">
                {{ $masukans->links() }}
            </div>
        @endif
    </section>
</main>

</body>
</html>