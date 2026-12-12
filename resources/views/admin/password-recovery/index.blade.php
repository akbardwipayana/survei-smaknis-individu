<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Permintaan Reset Kata Sandi | SMAKNIS</title>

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

        .table-wrap { overflow-x: auto; }

        .request-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .request-table th {
            padding: 14px 12px;
            background: #f8fafc;
            color: #64748b;
            text-align: left;
            font-size: 11px;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .request-table td {
            padding: 16px 12px;
            border-bottom: 1px solid #edf0f5;
            color: #334155;
            font-size: 13px;
            vertical-align: top;
        }

        .request-table tr:last-child td {
            border-bottom: none;
        }

        .user-name {
            color: #0f172a;
            font-weight: 700;
        }

        .muted {
            display: block;
            margin-top: 5px;
            color: #94a3b8;
            font-size: 11px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .status-disetujui {
            background: #d1fae5;
            color: #047857;
        }

        .status-ditolak {
            background: #fee2e2;
            color: #b91c1c;
        }

        .reason {
            max-width: 240px;
            white-space: normal;
            line-height: 1.6;
        }

        .action-area {
            min-width: 245px;
        }

        .action-area .form-control {
            min-height: 38px;
            margin-bottom: 8px;
            border-radius: 8px;
            font-size: 12px;
        }

        .action-area textarea.form-control {
            min-height: 65px;
        }

        .btn-approve,
        .btn-reject {
            width: 100%;
            padding: 9px 12px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-approve {
            background: #2563eb;
        }

        .btn-approve:hover {
            background: #1d4ed8;
        }

        .btn-reject {
            background: #dc2626;
        }

        .btn-reject:hover {
            background: #b91c1c;
        }

        .processed-info {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        .empty-state {
            padding: 45px 15px;
            color: #94a3b8;
            text-align: center;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .pagination {
            margin-top: 20px;
        }

        .form-control:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px #3b82f620;
        }

        @media(max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat {
                padding: 16px;
            }

            .panel {
                padding: 16px;
            }

            .hero {
                padding: 23px;
            }
        }

        @media(max-width: 420px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }

        /* Dukungan tema gelap */
        html[data-guru-theme="dark"] body {
            background: #0b1120;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .page-header h1,
        html[data-guru-theme="dark"] .panel-heading h3,
        html[data-guru-theme="dark"] .stat-number,
        html[data-guru-theme="dark"] .user-name {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .stat,
        html[data-guru-theme="dark"] .panel {
            background: #111c2e;
            border-color: #293548;
            box-shadow: none;
        }

        html[data-guru-theme="dark"] .request-table th {
            background: #172338;
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .request-table td {
            color: #cbd5e1;
            border-color: #293548;
        }

        html[data-guru-theme="dark"] .form-control {
            background: #0b1220;
            border-color: #334155;
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .form-control::placeholder {
            color: #64748b;
        }

        html[data-guru-theme="dark"] .processed-info {
            color: #94a3b8;
        }
    </style>
</head>
<body>

@include('layouts.sidebar', ['active' => 'password-recovery'])

<main class="main">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <header class="page-header">
        <div>
            <h1>Permintaan Reset Kata Sandi</h1>
            <p>Kelola permintaan pemulihan akun dari Admin, Guru, dan Siswa.</p>
        </div>
        <span class="badge text-bg-primary p-2">PANEL ADMIN</span>
    </header>

    <section class="hero">
        <h2>Account Recovery Center</h2>
        <p>
            Periksa permintaan pemulihan akun, verifikasi informasi pengguna,
            lalu tetapkan kata sandi baru atau tolak permintaan jika tidak sesuai.
        </p>
    </section>

    <section class="stats">
        <div class="stat">
            <span class="stat-icon">▤</span>
            <div class="stat-label">Total Permintaan</div>
            <strong class="stat-number">{{ number_format($totalPermintaan) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">◷</span>
            <div class="stat-label">Menunggu Pemeriksaan</div>
            <strong class="stat-number">{{ number_format($menunggu) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">✓</span>
            <div class="stat-label">Disetujui</div>
            <strong class="stat-number">{{ number_format($disetujui) }}</strong>
        </div>

        <div class="stat">
            <span class="stat-icon">✕</span>
            <div class="stat-label">Ditolak</div>
            <strong class="stat-number">{{ number_format($ditolak) }}</strong>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h3>Daftar Permintaan Pemulihan</h3>
                <p>Permintaan terbaru ditampilkan terlebih dahulu.</p>
            </div>

            <span class="badge text-bg-primary">
                {{ $requests->total() }} permintaan
            </span>
        </div>

        <div class="table-wrap">
            <table class="request-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Alasan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Tindakan Admin</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($requests as $item)
                        <tr>
                            <td>
                                <div class="user-name">{{ $item->nama }}</div>
                                <span class="muted">NIS: {{ $item->nis ?: '-' }}</span>
                                <span class="muted">Role: {{ ucfirst($item->role) }}</span>
                            </td>

                            <td>
    {{ $item->email }}
    <span class="muted">
        HP: {{ $item->no_hp ?: '-' }}
    </span>
</td>

                            <td>
                                <div class="reason">{{ $item->alasan }}</div>
                            </td>

                            <td>
                                {{ $item->created_at?->format('d/m/Y') }}
                                <span class="muted">
                                    {{ $item->created_at?->format('H:i') }}
                                </span>
                            </td>

                            <td>
                                <span class="status status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>

                                @if($item->processed_at)
                                    <span class="muted">
                                        {{ $item->processed_at->format('d/m/Y H:i') }}
                                    </span>
                                @endif
                            </td>

                            <td class="action-area">
                                @if($item->status === 'menunggu')

                                    <form method="POST"
                                          action="{{ route('admin.password-recovery.approve', $item->id) }}"
                                          onsubmit="return confirm('Yakin ingin menyetujui permintaan dan menetapkan kata sandi baru?')">
                                        @csrf
                                        @method('PATCH')

                                        <label class="form-label fw-semibold small">
                                            Kata sandi baru
                                        </label>

                                        <input
                                            type="password"
                                            name="password"
                                            class="form-control"
                                            placeholder="Minimal 8 karakter"
                                            minlength="8"
                                            required
                                            autocomplete="new-password"
                                        >

                                        <label class="form-label fw-semibold small">
                                            Konfirmasi kata sandi
                                        </label>

                                        <input
                                            type="password"
                                            name="password_confirmation"
                                            class="form-control"
                                            placeholder="Ulangi kata sandi"
                                            minlength="8"
                                            required
                                            autocomplete="new-password"
                                        >

                                        <button type="submit" class="btn-approve">
                                            ✓ Setujui & Ubah Kata Sandi
                                        </button>
                                    </form>

                                    <hr>

                                    <form method="POST"
                                          action="{{ route('admin.password-recovery.reject', $item->id) }}"
                                          onsubmit="return confirm('Yakin ingin menolak permintaan ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <label class="form-label fw-semibold small">
                                            Alasan penolakan
                                        </label>

                                        <textarea
                                            name="catatan_admin"
                                            class="form-control"
                                            placeholder="Tuliskan alasan penolakan..."
                                            minlength="3"
                                            maxlength="1000"
                                            required
                                        ></textarea>

                                        <button type="submit" class="btn-reject">
                                            ✕ Tolak Permintaan
                                        </button>
                                    </form>

                                @else
                                    <div class="processed-info">
                                        <strong>Diproses oleh:</strong><br>
                                        {{ $item->admin->nama ?? 'Admin tidak tersedia' }}

                                        @if($item->catatan_admin)
                                            <br><br>
                                            <strong>Catatan:</strong><br>
                                            {{ $item->catatan_admin }}
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">🔐</div>
                                    <strong>Belum ada permintaan pemulihan</strong>
                                    <p class="mb-0 mt-2">
                                        Permintaan dari pengguna akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $requests->links() }}
        </div>
    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/guru-theme.js') }}"></script>

</body>
</html>