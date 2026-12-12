<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Aktivitas | SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/guru-theme.css') }}">

    <style>
        body {
            background: #f1f5f9;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .main {
            margin-left: 260px;
            padding: 35px;
            max-width: 1300px;
        }

        .detail-card {
            padding: 28px;
            border-radius: 17px;
            border: 1px solid #e2e8f0;
            background: white;
            box-shadow: 0 5px 20px #0f172a0b;
        }

        .detail-title {
            margin-bottom: 25px;
            color: #0f172a;
            font-size: 25px;
            font-weight: 800;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .detail-item {
            padding: 17px;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            background: #f8fafc;
        }

        .detail-item span {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .detail-item strong {
            color: #1e293b;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .description {
            margin-top: 18px;
            padding: 20px;
            background: #eff6ff;
            color: #1e40af;
            border-radius: 12px;
            line-height: 1.7;
        }

        @media(max-width: 768px) {
            .main { margin-left: 0; padding: 20px 15px; }
            .detail-grid { grid-template-columns: 1fr; }
        }

        html[data-guru-theme="dark"] body { background: #0b1120; color: #e2e8f0; }
        html[data-guru-theme="dark"] .detail-card { background: #111c2e; border-color: #293548; }
        html[data-guru-theme="dark"] .detail-title,
        html[data-guru-theme="dark"] .detail-item strong { color: #f8fafc; }
        html[data-guru-theme="dark"] .detail-item { background: #0b1220; border-color: #334155; }
        html[data-guru-theme="dark"] .description { background: #172554; color: #bfdbfe; }
    </style>
</head>
<body>

@include('layouts.sidebar', ['active' => 'activity-logs'])

<main class="main">
    <div class="mb-4">
        <a href="{{ route('admin.activity-logs.index') }}"
           class="btn btn-outline-primary btn-sm mb-3">
            ← Kembali ke Log Aktivitas
        </a>

        <h1 class="detail-title">Detail Aktivitas</h1>
        <p class="text-secondary">Informasi lengkap catatan aktivitas sistem.</p>
    </div>

    <section class="detail-card">
        <div class="detail-grid">
            <div class="detail-item">
                <span>Nama Pengguna</span>
                <strong>{{ $activityLog->user_name ?? 'Pengguna dihapus' }}</strong>
            </div>

            <div class="detail-item">
                <span>Role</span>
                <strong>{{ ucfirst($activityLog->user_role ?? 'Tidak diketahui') }}</strong>
            </div>

            <div class="detail-item">
                <span>Jenis Aktivitas</span>
                <strong>{{ strtoupper($activityLog->action) }}</strong>
            </div>

            <div class="detail-item">
                <span>Modul</span>
                <strong>{{ $activityLog->module ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Metode Request</span>
                <strong>{{ $activityLog->method ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Alamat IP</span>
                <strong>{{ $activityLog->ip_address ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>URL</span>
                <strong>{{ $activityLog->url ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Waktu</span>
                <strong>{{ $activityLog->created_at->format('d F Y, H:i:s') }}</strong>
            </div>
        </div>

        <div class="description">
            <strong>Deskripsi Aktivitas</strong>
            <p class="mb-0 mt-2">{{ $activityLog->description }}</p>
        </div>

        <div class="mt-4">
            <span class="text-secondary small">Browser / User Agent</span>
            <p class="mt-2" style="overflow-wrap:anywhere;">
                {{ $activityLog->user_agent ?? '-' }}
            </p>
        </div>
    </section>
</main>

</body>
</html>