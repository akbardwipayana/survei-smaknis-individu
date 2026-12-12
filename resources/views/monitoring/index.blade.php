
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Monitoring Survei - SMAKNIS</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
        }

        .main {
            margin-left: 260px;
            padding: 35px 38px;
        }

        h1 {
            color: #0f172a;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .summary {
            background: white;
            padding: 23px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            margin-bottom: 22px;
        }

        .summary span {
            color: #64748b;
            font-size: 13px;
        }

        .summary h2 {
            color: #2563eb;
            font-size: 30px;
            margin: 10px 0 0;
        }

        .panel {
            background: white;
            padding: 23px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            margin-bottom: 22px;
        }

        .filter-title {
            font-size: 16px;
            color: #0f172a;
            margin: 0 0 17px;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        input,
        select {
            min-height: 42px;
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: #1e293b;
            font-size: 13px;
        }

        input {
            flex: 1;
            min-width: 200px;
        }

        select {
            min-width: 190px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
            margin-top: 16px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .primary {
            background: #2563eb;
        }

        .secondary {
            background: #64748b;
        }

        .csv {
            background: #059669;
        }

        .pdf {
            background: #dc2626;
        }

        .print {
            background: #334155;
        }

        .button:hover {
            opacity: .9;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .panel-heading h3 {
            margin: 0;
            font-size: 17px;
            color: #0f172a;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
            white-space: nowrap;
        }

        .track {
            width: 130px;
            height: 9px;
            background: #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 7px;
        }

        .fill {
            height: 100%;
            background: #2563eb;
            border-radius: 20px;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            input,
            select {
                width: 100%;
                min-width: 0;
            }

            .actions .button {
                flex: 1;
            }
        }

        /* DARK MODE */
        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] h1 {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .subtitle,
        html[data-guru-theme="dark"] .summary span {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .summary,
        html[data-guru-theme="dark"] .panel {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .summary h2 {
            color: #60a5fa;
        }

        html[data-guru-theme="dark"] .filter-title,
        html[data-guru-theme="dark"] .panel-heading h3 {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] input,
        html[data-guru-theme="dark"] select {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] input::placeholder {
            color: #64748b;
        }

        html[data-guru-theme="dark"] th {
            background: #273449;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] td {
            color: #e2e8f0;
            border-bottom-color: #334155;
        }

        html[data-guru-theme="dark"] .track {
            background: #334155;
        }

        html[data-guru-theme="dark"] .empty {
            color: #94a3b8;
        }

        /* CETAK */
        @media print {
            body {
                background: white !important;
                color: black !important;
            }

            .main {
                margin: 0 !important;
                padding: 15px !important;
            }

            .no-print,
            aside,
            nav {
                display: none !important;
            }

            .summary,
            .panel {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                break-inside: avoid;
            }

            h1,
            .panel-heading h3 {
                color: black !important;
            }

            table {
                min-width: 0;
            }

            th,
            td {
                color: black !important;
                border-color: #ddd !important;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'monitoring'])

<main class="main">

    <h1>Monitoring Survei</h1>

    <p class="subtitle">
        Pantau partisipasi siswa pada setiap survei yang sedang aktif.
    </p>

    <section class="summary">
        <span>Total Siswa Terdaftar</span>
        <h2>{{ $totalSiswa }}</h2>
    </section>

    {{-- FILTER DAN EKSPOR --}}
    <section class="panel no-print">

        <h3 class="filter-title">Pencarian dan Filter Monitoring</h3>

        <form method="GET"
              action="{{ route('admin.monitoring.index') }}"
              class="filter-form">

            <input
                type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nama survei..."
            >

            <select name="kategori">
                <option value="">Semua Kategori</option>

                @foreach($kategoriList as $kategori)
                    <option value="{{ $kategori }}"
                        {{ request('kategori') == $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="button primary">
                Terapkan
            </button>

            <a href="{{ route('admin.monitoring.index') }}"
               class="button secondary">
                Reset
            </a>

        </form>

        <div class="actions">

            <a href="{{ route('admin.monitoring.export', request()->query()) }}"
               class="button csv">
                Export CSV
            </a>

            <a href="{{ route('admin.monitoring.pdf', request()->query()) }}"
               class="button pdf">
                Export PDF
            </a>

            <button type="button"
                    onclick="window.print()"
                    class="button print">
                Cetak
            </button>

        </div>

    </section>

    {{-- TABEL MONITORING --}}
    <section class="panel">

        <div class="panel-heading">
            <h3>Daftar Monitoring Survei Aktif</h3>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Survei</th>
                        <th>Kategori</th>
                        <th>Sudah Mengisi</th>
                        <th>Belum Mengisi</th>
                        <th>Partisipasi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($monitoringSurvei as $survei)
                        <tr>
                            <td>
                                <strong>{{ $survei->judul }}</strong>
                            </td>

                            <td>{{ $survei->kategori ?? '-' }}</td>

                            <td>{{ $survei->jumlah_pengisi }} siswa</td>

                            <td>{{ $survei->belum_mengisi }} siswa</td>

                            <td>
                                <strong>{{ $survei->persentase }}%</strong>

                                <div class="track">
                                    <div class="fill"
                                         style="width: {{ min(100, $survei->persentase) }}%">
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Tidak ada data monitoring survei yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>