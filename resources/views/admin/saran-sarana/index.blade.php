<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Saran & Sarana | SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/guru-theme.css') }}">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #172033;
            font-family: Arial, sans-serif;
        }

        .main {
            margin-left: 260px;
            padding: 35px;
            max-width: 1650px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
            margin: 0;
        }

        .admin-label {
            padding: 9px 14px;
            border-radius: 30px;
            color: #047857;
            background: #d1fae5;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .hero {
            padding: 28px 30px;
            border-radius: 18px;
            color: white;
            background: linear-gradient(120deg, #172554, #1d4ed8, #3b82f6);
            margin-bottom: 25px;
            box-shadow: 0 10px 30px #1d4ed825;
        }

        .hero h2 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .hero p {
            margin: 0;
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.7;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat {
            padding: 21px;
            border-radius: 15px;
            background: white;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px #0f172a08;
        }

        .stat-icon {
            float: right;
            width: 41px;
            height: 41px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 19px;
        }

        .stat-label {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .stat-number {
            display: block;
            margin-top: 13px;
            color: #0f172a;
            font-size: 29px;
            font-weight: 800;
        }

        .panel {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 23px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px #0f172a08;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .panel-heading h3 {
            color: #0f172a;
            font-size: 17px;
            font-weight: 800;
            margin: 0;
        }

        .panel-heading p {
            color: #64748b;
            font-size: 12px;
            margin: 6px 0 0;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto auto;
            gap: 10px;
        }

        .form-control, .form-select {
            min-height: 43px;
            border-radius: 9px;
            border-color: #dbe2ea;
            font-size: 13px;
        }

        .btn-filter {
            min-height: 43px;
            padding: 0 17px;
            border: none;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 0 15px;
            border: 1px solid #dbe2ea;
            border-radius: 9px;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .table-wrap { overflow-x: auto; }

        .feedback-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .feedback-table th {
            padding: 14px 12px;
            background: #f8fafc;
            color: #64748b;
            text-align: left;
            font-size: 11px;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .feedback-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
            color: #334155;
            font-size: 13px;
            vertical-align: middle;
        }

        .feedback-table tr:last-child td { border-bottom: none; }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
        }

        .avatar {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 11px;
            color: #1d4ed8;
            background: #dbeafe;
            font-weight: 800;
        }

        .user-name {
            color: #0f172a;
            font-weight: 700;
        }

        .user-class {
            display: block;
            margin-top: 4px;
            color: #94a3b8;
            font-size: 11px;
        }

        .category-badge, .status-badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .category-saran {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .category-kritik {
            background: #fee2e2;
            color: #b91c1c;
        }

        .category-sarana {
            background: #ede9fe;
            color: #6d28d9;
        }

        .status-belum_dibaca {
            background: #fef3c7;
            color: #92400e;
        }

        .status-diproses {
            background: #e0f2fe;
            color: #0369a1;
        }

        .status-selesai {
            background: #d1fae5;
            color: #047857;
        }

        .message-title {
            display: block;
            color: #0f172a;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .message-preview {
            color: #94a3b8;
            font-size: 11px;
        }

        .action-group {
            display: flex;
            gap: 6px;
        }

        .btn-action {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            text-decoration: none;
            font-size: 15px;
            border: 1px solid #dbeafe;
            background: #eff6ff;
            color: #2563eb;
        }

        .btn-delete {
            border-color: #fee2e2;
            background: #fef2f2;
            color: #dc2626;
        }

        .empty-state {
            padding: 45px 15px;
            color: #94a3b8;
            text-align: center;
        }

        .empty-state .empty-icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .pagination { margin-top: 20px; }

        @media(max-width: 1200px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .filter-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media(max-width: 768px) {
            .main { margin-left: 0; padding: 22px 15px; }
            .page-header { align-items: flex-start; flex-direction: column; }
            .stats { grid-template-columns: 1fr 1fr; gap: 10px; }
            .stat { padding: 16px; }
            .filter-grid { grid-template-columns: 1fr 1fr; }
            .panel { padding: 16px; }
            .hero { padding: 23px; }
        }

        @media(max-width: 420px) {
            .stats, .filter-grid { grid-template-columns: 1fr; }
        }

        /* Mode gelap */
        html[data-guru-theme="dark"] body {
            background: #0b1120;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .page-header h1,
        html[data-guru-theme="dark"] .panel-heading h3,
        html[data-guru-theme="dark"] .stat-number,
        html[data-guru-theme="dark"] .user-name,
        html[data-guru-theme="dark"] .message-title {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .stat,
        html[data-guru-theme="dark"] .panel {
            background: #111c2e;
            border-color: #293548;
            box-shadow: none;
        }

        html[data-guru-theme="dark"] .feedback-table th {
            background: #172338;
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .feedback-table td {
            color: #cbd5e1;
            border-color: #293548;
        }

        html[data-guru-theme="dark"] .form-control,
        html[data-guru-theme="dark"] .form-select {
            background-color: #0b1220;
            border-color: #334155;
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .btn-reset {
            border-color: #334155;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .empty-state {
            color: #94a3b8;
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'saran-sarana'])

<main class="main">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <header class="page-header">
        <div>
            <h1>💬 Saran & Sarana</h1>
            <p>Pusat pengelolaan kritik, saran, dan masukan warga sekolah SMAKNIS.</p>
        </div>
        <span class="admin-label">● PANEL ADMIN</span>
    </header>

    <section class="hero">
        <h2>Feedback Management Center</h2>
        <p>
            Dengarkan aspirasi siswa, pantau laporan sarana sekolah,
            dan tindak lanjuti setiap masukan untuk meningkatkan kualitas SMAKNIS.
        </p>
    </section>

    {{-- Statistik --}}
    <section class="stats">

        <div class="stat">
            <span class="stat-icon">▤</span>
            <div class="stat-label">Total Masukan</div>
            <strong class="stat-number">{{ number_format($totalMasukan) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">✉</span>
            <div class="stat-label">Belum Dibaca</div>
            <strong class="stat-number">{{ number_format($belumDibaca) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">◷</span>
            <div class="stat-label">Sedang Diproses</div>
            <strong class="stat-number">{{ number_format($diproses) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">✓</span>
            <div class="stat-label">Selesai</div>
            <strong class="stat-number">{{ number_format($selesai) }}</strong>
        </div>

    </section>

    {{-- Filter --}}
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h3>Filter Masukan</h3>
                <p>Temukan pesan berdasarkan nama, kategori, atau status.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.saran-sarana.index') }}">
            <div class="filter-grid">

                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Cari nama, judul, atau isi pesan..."
                    value="{{ request('q') }}"
                >

                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    <option value="saran" @selected(request('kategori') === 'saran')>Saran</option>
                    <option value="kritik" @selected(request('kategori') === 'kritik')>Kritik</option>
                    <option value="sarana" @selected(request('kategori') === 'sarana')>Sarana</option>
                </select>

                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="belum_dibaca" @selected(request('status') === 'belum_dibaca')>Belum Dibaca</option>
                    <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                </select>

                <button type="submit" class="btn-filter">
                    🔍 Terapkan
                </button>

                <a href="{{ route('admin.saran-sarana.index') }}" class="btn-reset">
                    Reset
                </a>

            </div>
        </form>
    </section>

    {{-- Tabel Masukan --}}
    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>Daftar Masukan Siswa</h3>
                <p>Seluruh aspirasi yang masuk ke sistem survei SMAKNIS.</p>
            </div>

            <span class="badge text-bg-primary">
                {{ $masukan->total() }} Masukan
            </span>
        </div>

        <div class="table-wrap">
            <table class="feedback-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengirim</th>
                        <th>Judul Masukan</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($masukan as $item)
                        <tr>
                            <td>{{ $masukan->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="user-cell">
                                    <div class="avatar">
                                        {{ strtoupper(substr($item->nama ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="user-name">{{ $item->nama }}</span>
                                        <span class="user-class">
                                            {{ $item->kelas ?: 'Kelas tidak dicantumkan' }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="message-title">{{ $item->judul }}</span>
                                <span class="message-preview">
                                    {{ \Illuminate\Support\Str::limit($item->pesan, 65) }}
                                </span>
                            </td>

                            <td>
                                <span class="category-badge category-{{ $item->kategori }}">
                                    {{ ucfirst($item->kategori) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                                <br>
                                <small class="text-secondary">
                                    {{ $item->created_at ? $item->created_at->format('H:i') : '' }}
                                </small>
                            </td>

                            <td>
                                <span class="status-badge status-{{ $item->status }}">
                                    @if($item->status === 'belum_dibaca')
                                        Belum Dibaca
                                    @elseif($item->status === 'diproses')
                                        Diproses
                                    @elseif($item->status === 'selesai')
                                        Selesai
                                    @else
                                        {{ ucfirst($item->status) }}
                                    @endif
                                </span>
                            </td>

                            <td>
                                <div class="action-group">
                                    <a
                                        href="{{ route('admin.saran-sarana.show', $item->id) }}"
                                        class="btn-action"
                                        title="Lihat detail"
                                    >👁</a>

                                    <form
                                        action="{{ route('admin.saran-sarana.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus masukan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete" title="Hapus">
                                            🗑
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">📭</div>
                                    <h5 class="fw-bold">Belum Ada Masukan</h5>
                                    <p class="mb-0">
                                        Masukan dari siswa akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{ $masukan->links('pagination::bootstrap-5') }}

    </section>

    <footer class="text-center text-secondary small py-3">
        © {{ date('Y') }} Survei SMAKNIS · Feedback Management Center
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>