<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log Aktivitas | SMAKNIS</title>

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
            margin-bottom: 8px;
            color: #0f172a;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
            margin: 0;
        }

        .live-label {
            padding: 9px 14px;
            border-radius: 30px;
            color: #047857;
            background: #d1fae5;
            font-size: 12px;
            font-weight: 700;
        }

        .hero {
            padding: 27px 30px;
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

        .stat-icon {
            float: right;
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 18px;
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
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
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

        .activity-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .activity-table th {
            padding: 14px 12px;
            background: #f8fafc;
            color: #64748b;
            text-align: left;
            font-size: 11px;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .activity-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
            color: #334155;
            font-size: 13px;
            vertical-align: middle;
        }

        .activity-table tr:last-child td { border-bottom: none; }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
        }

        .avatar {
            width: 35px;
            height: 35px;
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

        .user-role {
            display: block;
            margin-top: 4px;
            color: #94a3b8;
            font-size: 11px;
            text-transform: capitalize;
        }

        .action-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .action-login { background: #dbeafe; color: #1d4ed8; }
        .action-logout { background: #f1f5f9; color: #475569; }
        .action-create { background: #d1fae5; color: #047857; }
        .action-update { background: #fef3c7; color: #92400e; }
        .action-delete { background: #fee2e2; color: #b91c1c; }

        .module-label {
            color: #475569;
            font-weight: 600;
        }

        .detail-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .detail-link:hover { text-decoration: underline; }

        .timeline {
            display: grid;
            gap: 0;
        }

        .timeline-item {
            display: flex;
            gap: 13px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .timeline-item:last-child { border-bottom: none; }

        .timeline-icon {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
        }

        .timeline-item strong {
            display: block;
            color: #1e293b;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .timeline-item small {
            color: #94a3b8;
            font-size: 11px;
        }

        .empty-state {
            padding: 40px 15px;
            color: #94a3b8;
            text-align: center;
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
            .stats { grid-template-columns: 1fr; }
            .filter-grid { grid-template-columns: 1fr; }
        }

        /* Dukungan tema gelap dari guru-theme.js */
        html[data-guru-theme="dark"] body {
            background: #0b1120;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .page-header h1,
        html[data-guru-theme="dark"] .panel-heading h3,
        html[data-guru-theme="dark"] .stat-number,
        html[data-guru-theme="dark"] .user-name,
        html[data-guru-theme="dark"] .timeline-item strong {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .stat,
        html[data-guru-theme="dark"] .panel {
            background: #111c2e;
            border-color: #293548;
            box-shadow: none;
        }

        html[data-guru-theme="dark"] .activity-table th {
            background: #172338;
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .activity-table td,
        html[data-guru-theme="dark"] .timeline-item {
            color: #cbd5e1;
            border-color: #293548;
        }

        html[data-guru-theme="dark"] .form-control,
        html[data-guru-theme="dark"] .form-select {
            background-color: #0b1220;
            border-color: #334155;
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .form-control::placeholder {
            color: #64748b;
        }

        html[data-guru-theme="dark"] .btn-reset {
            border-color: #334155;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .module-label {
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .timeline-icon {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .empty-state {
            color: #94a3b8;
        }
    </style>
</head>
<body>

@include('layouts.sidebar', ['active' => 'activity-logs'])

<main class="main">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

    <header class="page-header">
        <div>
            <h1>Log Aktivitas</h1>
            <p>Pusat pemantauan riwayat aktivitas seluruh pengguna SMAKNIS.</p>
        </div>
        <span class="live-label">● PENCATATAN AKTIF</span>
    </header>

    <section class="hero">
        <h2>Activity Monitoring Center</h2>
        <p>
            Pantau aktivitas login, perubahan data, pengelolaan survei,
            dan aktivitas penting lainnya dalam satu halaman.
        </p>
    </section>

    <section class="stats">
        <div class="stat">
            <span class="stat-icon">▤</span>
            <div class="stat-label">Total Aktivitas</div>
            <strong class="stat-number">{{ number_format($totalAktivitas) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">◷</span>
            <div class="stat-label">Aktivitas Hari Ini</div>
            <strong class="stat-number">{{ number_format($aktivitasHariIni) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">↪</span>
            <div class="stat-label">Login Hari Ini</div>
            <strong class="stat-number">{{ number_format($totalLoginHariIni) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">✎</span>
            <div class="stat-label">Total Perubahan Data</div>
            <strong class="stat-number">{{ number_format($totalPerubahan) }}</strong>
        </div>
    </section>

  <section class="panel">
    <div class="panel-heading">
        <div>
            <h3>Seluruh Riwayat Aktivitas</h3>
            <p>Catatan aktivitas yang tersimpan dalam sistem.</p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge text-bg-primary">
                {{ $logs->total() }} catatan
            </span>

            <form method="POST"
                  action="{{ route('admin.activity-logs.clear-old') }}"
                  onsubmit="return confirm('Yakin ingin menghapus permanen semua log yang lebih dari 5 hari? Log 5 hari terakhir tetap aman.')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger btn-sm">
                    🗑 Bersihkan Log Lama
                </button>
            </form>
        </div>
    </div>
                <p>Temukan riwayat berdasarkan pengguna, jenis, atau tanggal.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.activity-logs.index') }}">
            <div class="filter-grid">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama, aktivitas, modul, IP..."
                    value="{{ request('search') }}"
                >

                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="guru" @selected(request('role') === 'guru')>Guru</option>
                    <option value="murid" @selected(request('role') === 'murid')>Murid</option>
                </select>

                <select name="action" class="form-select">
                    <option value="">Semua Aktivitas</option>
                    <option value="login" @selected(request('action') === 'login')>Login</option>
                    <option value="logout" @selected(request('action') === 'logout')>Logout</option>
                    <option value="create" @selected(request('action') === 'create')>Tambah</option>
                    <option value="update" @selected(request('action') === 'update')>Ubah</option>
                    <option value="delete" @selected(request('action') === 'delete')>Hapus</option>
                </select>

                <input type="date" name="tanggal_mulai" class="form-control"
                    value="{{ request('tanggal_mulai') }}">

                <input type="date" name="tanggal_selesai" class="form-control"
                    value="{{ request('tanggal_selesai') }}">

                <button class="btn-filter" type="submit">Terapkan</button>
            </div>

            <div class="mt-3">
                <a href="{{ route('admin.activity-logs.index') }}" class="btn-reset">
                    Reset Filter
                </a>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h3>Seluruh Riwayat Aktivitas</h3>
                <p>Catatan aktivitas yang tersimpan dalam sistem.</p>
            </div>
            <span class="badge text-bg-primary">
                {{ $logs->total() }} catatan
            </span>
        </div>

        <div class="table-wrap">
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Deskripsi</th>
                        <th>Alamat IP</th>
                        <th>Waktu</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar">
                                        {{ strtoupper(substr($log->user_name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="user-name">{{ $log->user_name ?? 'Pengguna dihapus' }}</span>
                                        <span class="user-role">{{ $log->user_role ?? 'Tidak diketahui' }}</span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="action-badge action-{{ $log->action }}">
                                    {{ strtoupper($log->action) }}
                                </span>
                            </td>

                            <td><span class="module-label">{{ $log->module }}</span></td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->ip_address ?? '-' }}</td>
                            <td>
                                {{ $log->created_at->format('d/m/Y') }}
                                <br>
                                <small class="text-secondary">
                                    {{ $log->created_at->format('H:i:s') }}
                                </small>
                            </td>
                            <td>
                                <a class="detail-link"
                                   href="{{ route('admin.activity-logs.show', $log) }}">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div style="font-size:35px;margin-bottom:10px;">◷</div>
                                    <strong>Belum ada aktivitas ditemukan</strong>
                                    <p class="mb-0 mt-2">Coba ubah filter pencarian atau lakukan aktivitas di sistem.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $logs->links('pagination::bootstrap-5') }}
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h3>Aktivitas Terbaru</h3>
                <p>Lima aktivitas terakhir yang tercatat.</p>
            </div>
        </div>

        <div class="timeline">
            @forelse($aktivitasTerbaru as $item)
                <div class="timeline-item">
                    <div class="timeline-icon">
                        @switch($item->action)
                            @case('login') ↪ @break
                            @case('logout') ⇥ @break
                            @case('create') + @break
                            @case('update') ✎ @break
                            @case('delete') × @break
                            @default ◉
                        @endswitch
                    </div>

                    <div>
                        <strong>{{ $item->description }}</strong>
                        <small>
                            {{ $item->user_role ?? '-' }}
                            · {{ $item->created_at->format('d M Y, H:i:s') }}
                        </small>
                    </div>
                </div>
            @empty
                <div class="empty-state">Belum ada aktivitas.</div>
            @endforelse
        </div>
    </section>

    <footer class="text-center text-secondary small py-3">
        © {{ date('Y') }} Survei SMAKNIS · Activity Monitoring Center
    </footer>

</main>

</body>
</html>