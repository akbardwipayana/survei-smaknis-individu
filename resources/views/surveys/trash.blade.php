<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemulihan Data | SMAKNIS</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f4f7fc;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .main {
            margin-left: 255px;
            padding: 30px;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #dbeafe;
            font-size: 27px;
        }

        h1 {
            margin: 0 0 7px;
            font-size: 25px;
            color: #0f172a;
        }

        .subtitle {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 17px;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .back-link:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 23px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
        }

        .stat-label {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 9px;
        }

        .stat-number {
            font-size: 29px;
            font-weight: bold;
            color: #1d4ed8;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eff6ff;
            font-size: 23px;
        }

        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 19px;
            margin-bottom: 22px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.7;
        }

        .info-icon { font-size: 21px; }

        .info-box strong {
            display: block;
            margin-bottom: 3px;
        }

        .alert {
            padding: 14px 17px;
            margin-bottom: 18px;
            border-radius: 10px;
            font-size: 13px;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .tabs {
            display: flex;
            gap: 8px;
            padding: 7px;
            margin-bottom: 18px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            flex: 1;
            padding: 13px 12px;
            border-radius: 8px;
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .tab:hover {
            background: #f1f5f9;
            color: #1d4ed8;
        }

        .tab.active {
            background: #2563eb;
            color: white;
            box-shadow: 0 3px 9px rgba(37, 99, 235, .2);
        }

        .tab-count {
            padding: 3px 8px;
            border-radius: 20px;
            background: rgba(255,255,255,.2);
            font-size: 11px;
        }

        .tab:not(.active) .tab-count {
            background: #eff6ff;
            color: #2563eb;
        }

        .table-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .04);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px 22px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-header h2 {
            margin: 0;
            color: #0f172a;
            font-size: 16px;
        }

        .table-description {
            margin-top: 5px;
            color: #94a3b8;
            font-size: 12px;
        }

        .total-badge {
            padding: 7px 12px;
            border-radius: 20px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            padding: 15px 16px;
            background: #f8faff;
            color: #475569;
            font-size: 11px;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        td {
            padding: 16px;
            border-top: 1px solid #edf0f5;
            font-size: 12px;
            vertical-align: middle;
        }

        tbody tr:hover { background: #f8fbff; }

        .number {
            color: #64748b;
            font-weight: bold;
        }

        .item-title {
            display: block;
            color: #0f172a;
            font-size: 13px;
            font-weight: bold;
            max-width: 250px;
        }

        .muted {
            display: block;
            margin-top: 6px;
            color: #94a3b8;
            font-size: 11px;
        }

        .category-badge,
        .role-badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: bold;
        }

        .role-admin {
            background: #fef3c7;
            color: #92400e;
        }

        .role-guru {
            background: #ede9fe;
            color: #6d28d9;
        }

        .role-murid {
            background: #dcfce7;
            color: #166534;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #475569;
            font-size: 10px;
            font-weight: bold;
        }

        .action-group {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: wrap;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 9px 11px;
            border: none;
            border-radius: 7px;
            color: white;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .restore-button { background: #16a34a; }
        .restore-button:hover { background: #15803d; }
        .delete-button { background: #dc2626; }
        .delete-button:hover { background: #b91c1c; }

        .empty-state {
            padding: 65px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 17px;
            border-radius: 50%;
            background: #eff6ff;
            font-size: 34px;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 9px;
            color: #334155;
            font-size: 17px;
        }

        .empty-state p {
            margin: 0;
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.6;
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] h1,
        html[data-guru-theme="dark"] .table-header h2,
        html[data-guru-theme="dark"] .item-title {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .stat-card,
        html[data-guru-theme="dark"] .table-card,
        html[data-guru-theme="dark"] .tabs {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .table-header,
        html[data-guru-theme="dark"] td {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] th {
            background: #172554;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] tbody tr:hover {
            background: #26364c;
        }

        html[data-guru-theme="dark"] .info-box {
            background: #172554;
            border-color: #1e40af;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .stat-number { color: #93c5fd; }

        html[data-guru-theme="dark"] .stat-icon,
        html[data-guru-theme="dark"] .empty-icon {
            background: #172554;
        }

        html[data-guru-theme="dark"] .empty-state strong {
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .category-badge {
            background: #172554;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .status-badge {
            background: #334155;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .tab:not(.active) {
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .tab:not(.active):hover {
            background: #26364c;
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 75px 15px 25px;
            }

            .page-header { align-items: flex-start; }
            .header-left { align-items: flex-start; }
            h1 { font-size: 21px; }

            .back-link {
                width: 100%;
                justify-content: center;
            }

            .stats-grid { grid-template-columns: 1fr; }
            .tabs { flex-direction: column; }
            .table-header { padding: 16px; }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'trash'])

<main class="main">

    <header class="page-header">
        <div class="header-left">
            <div class="header-icon">♻️</div>
            <div>
                <h1>Pemulihan Data</h1>
                <div class="subtitle">
                    Kelola, pulihkan, dan hapus permanen data yang telah dihapus.
                </div>
            </div>
        </div>

        <a href="{{ route('surveys.index') }}" class="back-link">
            ← Kembali ke Data Survei
        </a>
    </header>

    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <div class="stat-label">Survei Terhapus</div>
                <div class="stat-number">{{ $surveys->count() }}</div>
            </div>
            <div class="stat-icon">📋</div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">Kategori Terhapus</div>
                <div class="stat-number">{{ $categories->count() }}</div>
            </div>
            <div class="stat-icon">🏷️</div>
        </div>

        <div class="stat-card">
            <div>
                <div class="stat-label">Pengguna Terhapus</div>
                <div class="stat-number">{{ $users->count() }}</div>
            </div>
            <div class="stat-icon">👥</div>
        </div>
    </div>

    <div class="info-box">
        <div class="info-icon">ℹ️</div>
        <div>
            <strong>Informasi Pemulihan Data</strong>
            Data yang dihapus akan disimpan sementara di halaman ini.
            Kamu dapat memulihkannya kembali atau menghapusnya secara permanen.
            Data yang dihapus permanen tidak dapat dikembalikan.
        </div>
    </div>

    @if(session('ok'))
        <div class="alert alert-success">
            ✓ {{ session('ok') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            ! {{ session('error') }}
        </div>
    @endif

    <nav class="tabs">
        <a href="{{ route('surveys.trash', ['tab' => 'surveys']) }}"
           class="tab {{ $tab === 'surveys' ? 'active' : '' }}">
            📋 Survei Terhapus
            <span class="tab-count">{{ $surveys->count() }}</span>
        </a>

        <a href="{{ route('surveys.trash', ['tab' => 'categories']) }}"
           class="tab {{ $tab === 'categories' ? 'active' : '' }}">
            🏷️ Kategori Terhapus
            <span class="tab-count">{{ $categories->count() }}</span>
        </a>

        <a href="{{ route('surveys.trash', ['tab' => 'users']) }}"
           class="tab {{ $tab === 'users' ? 'active' : '' }}">
            👥 Pengguna Terhapus
            <span class="tab-count">{{ $users->count() }}</span>
        </a>
    </nav>

    {{-- TAB SURVEI --}}
    @if($tab === 'surveys')
        <section class="table-card">
            <div class="table-header">
                <div>
                    <h2>Daftar Survei Terhapus</h2>
                    <div class="table-description">
                        Survei yang pernah dihapus dari sistem.
                    </div>
                </div>
                <span class="total-badge">{{ $surveys->count() }} Survei</span>
            </div>

            @if($surveys->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">🗑️</div>
                    <strong>Belum Ada Survei Terhapus</strong>
                    <p>Semua data survei masih tersedia dan tidak ada di tempat sampah.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Survei</th>
                                <th>Kategori</th>
                                <th>Pembuat</th>
                                <th>Jumlah Soal</th>
                                <th>Tanggal Dihapus</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($surveys as $index => $survey)
                                <tr>
                                    <td class="number">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="item-title">{{ $survey->judul }}</span>
                                        <span class="muted">
                                            Status terakhir:
                                            <span class="status-badge">
                                                {{ ucfirst($survey->status) }}
                                            </span>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="category-badge">
                                            {{ $survey->kategori ?? 'Tanpa Kategori' }}
                                        </span>
                                    </td>
                                    <td>{{ $survey->creator->nama ?? 'Tidak diketahui' }}</td>
                                    <td>{{ $survey->questions_count ?? $survey->questions->count() }} soal</td>
                                    <td>{{ $survey->deleted_at?->format('d-m-Y H:i') ?? '-' }}</td>
                                    <td>
                                        <div class="action-group">
                                            <form action="{{ route('surveys.restore', $survey->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin memulihkan survei ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button class="action-button restore-button" type="submit">
                                                    ↶ Pulihkan
                                                </button>
                                            </form>

                                            <form action="{{ route('surveys.force-delete', $survey->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus survei ini secara permanen? Data tidak dapat dikembalikan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="action-button delete-button" type="submit">
                                                    🗑 Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif

    {{-- TAB KATEGORI --}}
    @if($tab === 'categories')
        <section class="table-card">
            <div class="table-header">
                <div>
                    <h2>Daftar Kategori Terhapus</h2>
                    <div class="table-description">
                        Kategori survei yang pernah dihapus dari pengelolaan kategori.
                    </div>
                </div>
                <span class="total-badge">{{ $categories->count() }} Kategori</span>
            </div>

            @if($categories->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">🏷️</div>
                    <strong>Belum Ada Kategori Terhapus</strong>
                    <p>Semua kategori masih tersedia dan tidak ada di tempat sampah.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kategori</th>
                                <th>Status Sebelumnya</th>
                                <th>Tanggal Dihapus</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $index => $category)
                                <tr>
                                    <td class="number">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="item-title">{{ $category->nama }}</span>
                                        <span class="muted">ID Kategori: #{{ $category->id }}</span>
                                    </td>
                                    <td>
                                        <span class="status-badge">
                                            {{ $category->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>{{ $category->deleted_at?->format('d-m-Y H:i') ?? '-' }}</td>
                                    <td>
                                        <div class="action-group">
                                            <form action="{{ route('admin.kategori-survei.restore', $category->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin memulihkan kategori ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button class="action-button restore-button" type="submit">
                                                    ↶ Pulihkan
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.kategori-survei.force-delete', $category->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus kategori ini secara permanen?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="action-button delete-button" type="submit">
                                                    🗑 Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif

    {{-- TAB PENGGUNA --}}
    @if($tab === 'users')
        <section class="table-card">
            <div class="table-header">
                <div>
                    <h2>Daftar Pengguna Terhapus</h2>
                    <div class="table-description">
                        Akun Admin, Guru, atau Murid yang telah dihapus dari manajemen pengguna.
                    </div>
                </div>
                <span class="total-badge">{{ $users->count() }} Pengguna</span>
            </div>

            @if($users->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">👥</div>
                    <strong>Belum Ada Pengguna Terhapus</strong>
                    <p>Pengguna yang dihapus akan muncul di bagian ini.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Pengguna</th>
                                <th>NIS</th>
                                <th>Role</th>
                                <th>Kelas</th>
                                <th>Tanggal Dihapus</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $index => $user)
                                <tr>
                                    <td class="number">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="item-title">{{ $user->nama }}</span>
                                        <span class="muted">ID Pengguna: #{{ $user->id }}</span>
                                    </td>
                                    <td>{{ $user->nis }}</td>
                                    <td>
                                        <span class="role-badge role-{{ $user->role }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>{{ $user->kelas ?? '-' }}</td>
                                    <td>{{ $user->deleted_at?->format('d-m-Y H:i') ?? '-' }}</td>
                                    <td>
                                        <div class="action-group">
                                            <form action="{{ route('admin.users.restore', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin memulihkan akun pengguna ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button class="action-button restore-button" type="submit">
                                                    ↶ Pulihkan
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.users.force-delete', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('PERINGATAN: Hapus akun ini secara permanen? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="action-button delete-button" type="submit">
                                                    🗑 Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif

</main>

</body>
</html>