@php
    $activeTab = request('tab', 'laporan');

    if (!in_array($activeTab, ['laporan', 'monitoring', 'responden'])) {
        $activeTab = 'laporan';
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102B50">
    <title>Laporan SMAKNIS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fc;
            color: #1e293b;
            min-height: 100vh;
        }

        .main {
            margin-left: 260px;
            padding: 30px 26px;
            max-width: 1700px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 25px;
        }

        .heading {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .heading-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 14px;
            font-size: 25px;
        }

        .topbar h1 {
            color: #102b50;
            font-size: 25px;
            margin-bottom: 6px;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .intro {
            background: linear-gradient(115deg, #102b50, #1e40af, #2563eb);
            color: white;
            border-radius: 15px;
            padding: 25px 28px;
            margin-bottom: 22px;
        }

        .intro h2 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .intro p {
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.8;
            max-width: 800px;
        }

        /* TAB NAVIGATION */
        .navigation {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 7px;
            padding: 7px;
            background: white;
            border: 1px solid #dce5f1;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .navigation a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 10px;
            border-radius: 8px;
            text-decoration: none;
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .navigation a:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .navigation a.active {
            background: #2563eb;
            color: white;
            box-shadow: 0 3px 8px rgba(37, 99, 235, .2);
        }

        .tab-count {
            min-width: 21px;
            height: 21px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 0 6px;
            background: rgba(255,255,255,.2);
            border-radius: 20px;
            font-size: 10px;
        }

        .navigation a:not(.active) .tab-count {
            background: #eff6ff;
            color: #2563eb;
        }

        /* SUMMARY */
        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .summary-card {
            position: relative;
            background: white;
            border: 1px solid #e1e8f2;
            border-radius: 12px;
            padding: 20px;
            min-height: 105px;
            overflow: hidden;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #2563eb;
        }

        .summary-card.green::before {
            background: #16a34a;
        }

        .summary-card.purple::before {
            background: #9333ea;
        }

        .summary-card.orange::before {
            background: #f59e0b;
        }

        .summary-card p {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            color: #1d4ed8;
            font-size: 28px;
        }

        /* CONTENT */
        .section {
            background: white;
            border: 1px solid #e1e8f2;
            border-radius: 13px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .section-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .section-header h2 {
            color: #102b50;
            font-size: 17px;
            margin-bottom: 6px;
        }

        .section-header p {
            color: #8291a8;
            font-size: 12px;
            line-height: 1.6;
        }

        .section-body {
            padding: 20px;
        }

        .count-badge {
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 20px;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* FILTER */
        .filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-bottom: 18px;
        }

        .filters input,
        .filters select {
            flex: 1;
            min-width: 145px;
            padding: 11px 12px;
            border: 1px solid #d5deeb;
            border-radius: 8px;
            background: white;
            color: #334155;
            outline: none;
            font-size: 12px;
        }

        .filters input:focus,
        .filters select:focus {
            border-color: #2563eb;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 14px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .button:hover {
            opacity: .88;
        }

        .button.green { background: #15803d; }
        .button.dark { background: #334155; }
        .button.red { background: #dc2626; }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
        }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
            text-align: left;
            font-size: 11px;
            white-space: nowrap;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e8edf5;
            font-size: 12px;
            vertical-align: middle;
        }

        td {
            color: #475569;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .status.aktif {
            background: #dcfce7;
            color: #166534;
        }

        .status.nonaktif {
            background: #fee2e2;
            color: #991b1b;
        }

        .status.selesai {
            background: #dbeafe;
            color: #1e40af;
        }

        /* PROGRESS */
        .progress-info {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .progress-info strong {
            color: #1d4ed8;
        }

        .progress-track {
            height: 8px;
            min-width: 100px;
            background: #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2563eb, #60a5fa);
            border-radius: 20px;
        }

        .detail-link {
            display: inline-block;
            padding: 8px 10px;
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
        }

        .detail-link:hover {
            background: #dbeafe;
        }

        .empty {
            padding: 55px 20px;
            text-align: center;
            color: #8291a8;
            background: #fff;
        }

        .empty-icon {
            width: 60px;
            height: 60px;
            display: grid;
            place-items: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            font-size: 25px;
            margin: 0 auto 15px;
        }

        .empty h3 {
            color: #334155;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .empty p {
            font-size: 12px;
            line-height: 1.6;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .pagination a,
        .pagination span {
            padding: 9px 12px;
            border: 1px solid #d5deeb;
            border-radius: 7px;
            text-decoration: none;
            color: #1e3a8a;
            background: white;
            font-size: 11px;
        }

        .pagination .current {
            background: #2563eb;
            color: white;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            padding: 22px;
            font-size: 11px;
        }

        /* DARK MODE */
        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .topbar h1,
        html[data-guru-theme="dark"] .section-header h2,
        html[data-guru-theme="dark"] .empty h3 {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .topbar p,
        html[data-guru-theme="dark"] .section-header p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .navigation,
        html[data-guru-theme="dark"] .summary-card,
        html[data-guru-theme="dark"] .section {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .navigation a:not(.active) {
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .summary-card p,
        html[data-guru-theme="dark"] td {
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .summary-card h2 {
            color: #60a5fa;
        }

        html[data-guru-theme="dark"] .section-header {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .filters input,
        html[data-guru-theme="dark"] .filters select {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] .table-wrapper {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] th {
            background: #263852;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] td {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] tbody tr:hover {
            background: #263449;
        }

        html[data-guru-theme="dark"] .empty {
            background: #1e293b;
        }

        html[data-guru-theme="dark"] .empty-icon {
            background: #263852;
        }

        html[data-guru-theme="dark"] .progress-track {
            background: #334155;
        }

        html[data-guru-theme="dark"] .detail-link {
            background: #1e3a8a;
            color: #dbeafe;
        }

        html[data-guru-theme="dark"] .pagination a,
        html[data-guru-theme="dark"] .pagination span {
            background: #1e293b;
            border-color: #475569;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .pagination .current {
            background: #2563eb;
            color: white;
        }

        @media(max-width: 1100px) {
            .main {
                padding: 25px 20px;
            }
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .intro {
                padding: 20px;
            }

            .navigation {
                grid-template-columns: 1fr;
            }

            .navigation a {
                justify-content: flex-start;
                padding: 13px;
            }

            .summary {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .section-body {
                padding: 14px;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .filters input,
            .filters select,
            .filters .button {
                width: 100%;
            }

            .section-header {
                padding: 16px;
            }
        }

        @media print {
    @page {
        size: A4 landscape;
        margin: 12mm;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        box-shadow: none !important;
    }

    html,
    body {
        background: #ffffff !important;
        color: #1e293b !important;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 10pt !important;
    }

    .sidebar,
    .navigation,
    .filters,
    .pagination,
    .screen-only,
    .footer,
    button,
    .btn,
    form {
        display: none !important;
    }

    .main {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .intro {
        background: #ffffff !important;
        color: #172554 !important;
        border-bottom: 3px solid #1e40af !important;
        padding: 0 0 14px !important;
        margin-bottom: 20px !important;
        border-radius: 0 !important;
    }

    .intro h1,
    .intro h2,
    .intro h3 {
        color: #172554 !important;
    }

    .section {
        background: #ffffff !important;
        border: 1px solid #dbe3ef !important;
        border-radius: 8px !important;
        padding: 14px !important;
        margin-bottom: 18px !important;
        break-inside: auto !important;
    }

    .section h2,
    .section h3 {
        color: #172554 !important;
        border-bottom: 1px solid #dbe3ef !important;
        padding-bottom: 8px !important;
    }

    table {
        width: 100% !important;
        border-collapse: collapse !important;
        font-size: 9pt !important;
    }

    thead {
        display: table-header-group !important;
    }

    th {
        background: #1e3a8a !important;
        color: #ffffff !important;
        font-weight: bold !important;
        text-align: left !important;
    }

    th,
    td {
        border: 1px solid #cbd5e1 !important;
        padding: 8px !important;
        vertical-align: top !important;
    }

    tr {
        break-inside: avoid !important;
    }

    a {
        color: #1e40af !important;
        text-decoration: none !important;
    }

    .card,
    .stat-card,
    .summary-card {
        border: 1px solid #dbe3ef !important;
        background: #ffffff !important;
        break-inside: avoid !important;
    }
}
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'reports'])

<main class="main">

    <header class="topbar">
        <div class="heading">
            <div class="heading-icon">▤</div>
            <div>
                <h1>Laporan & Masukan</h1>
                <p>Pusat laporan, monitoring, dan data responden SMAKNIS.</p>
            </div>
        </div>
    </header>

    <section class="intro">
        <h2>Pusat Informasi Survei SMAKNIS</h2>
        <p>
            Kelola dan pantau aktivitas survei sekolah dalam satu halaman.
            Pilih menu di bawah untuk melihat laporan, perkembangan pengisian,
            serta data responden siswa.
        </p>
    </section>

    {{-- TAB NAVIGATION --}}
    <nav class="navigation">
        <a href="{{ request()->fullUrlWithQuery(['tab' => 'laporan']) }}"
           class="{{ $activeTab === 'laporan' ? 'active' : '' }}">
            <span>▤</span>
            Laporan
            <span class="tab-count">{{ $totalSurveys }}</span>
        </a>

        <a href="{{ request()->fullUrlWithQuery(['tab' => 'monitoring']) }}"
           class="{{ $activeTab === 'monitoring' ? 'active' : '' }}">
            <span>◉</span>
            Monitoring
            <span class="tab-count">{{ $monitoringSurvei->count() }}</span>
        </a>

        <a href="{{ request()->fullUrlWithQuery(['tab' => 'responden']) }}"
           class="{{ $activeTab === 'responden' ? 'active' : '' }}">
            <span>♧</span>
            Responden
            <span class="tab-count">{{ $totalRespondenSemua }}</span>
        </a>
    </nav>


    {{-- ==========================================
         TAB LAPORAN
    =========================================== --}}
    @if($activeTab === 'laporan')

        <div class="summary">
            <div class="summary-card">
                <p>Total Survei</p>
                <h2>{{ $totalSurveys }}</h2>
            </div>

            <div class="summary-card green">
                <p>Total Responden Unik</p>
                <h2>{{ $totalResponden }}</h2>
            </div>

            <div class="summary-card purple">
                <p>Total Jawaban</p>
                <h2>{{ $totalJawaban }}</h2>
            </div>
        </div>

        <section class="section">
            <div class="section-header">
                <div>
                    <h2>Daftar Rekap Survei</h2>
                    <p>Rekap seluruh survei berdasarkan kategori dan status.</p>
                </div>
                <span class="count-badge">{{ $totalSurveys }} Survei</span>
            </div>

            <div class="section-body">

                <form method="GET"
                      action="{{ route('admin.reports.index') }}"
                      class="filters">

                    <input type="hidden" name="tab" value="laporan">

                    <input
                        type="text"
                        name="cari"
                        placeholder="Cari judul survei..."
                        value="{{ request('cari') }}"
                    >

                    <select name="kategori">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                @selected(request('kategori') == $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected(request('status') == 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(request('status') == 'nonaktif')>Nonaktif</option>
                        <option value="selesai" @selected(request('status') == 'selesai')>Selesai</option>
                    </select>

                    <button class="button" type="submit">Terapkan</button>

                    <a class="button dark"
                       href="{{ route('admin.reports.index', ['tab' => 'laporan']) }}">
                        Reset
                    </a>

                    <a class="button green"
   href="{{ route('admin.reports.export', array_merge(request()->only('cari', 'kategori', 'status'), ['tab' => 'laporan'])) }}">
    Ekspor CSV
</a>

<a class="button red"
   href="{{ route('admin.reports.pdf', array_merge(request()->only('cari', 'kategori', 'status'), ['tab' => 'laporan'])) }}">
    Ekspor PDF
</a>

                    <button class="button dark" type="button" onclick="window.print()">
                        Cetak
                    </button>
                </form>

                @if($surveys->isEmpty())
                    <div class="empty">
                        <div class="empty-icon">▤</div>
                        <h3>Belum Ada Data Laporan</h3>
                        <p>Tidak ada survei yang sesuai dengan filter yang dipilih.</p>
                    </div>
                @else
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Survei</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Pertanyaan</th>
                                    <th>Responden</th>
                                    <th>Jawaban</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($surveys as $survey)
                                    <tr>
                                        <td>
                                            {{ ($surveys->currentPage() - 1) * $surveys->perPage() + $loop->iteration }}
                                        </td>
                                        <td><strong>{{ $survey->judul }}</strong></td>
                                        <td>{{ $survey->kategori ?: '-' }}</td>
                                        <td>
                                            <span class="status {{ $survey->status }}">
                                                {{ strtoupper($survey->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $survey->questions_count }}</td>
                                        <td>{{ $survey->total_responden }}</td>
                                        <td>{{ $survey->total_jawaban }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination">
                        @if($surveys->onFirstPage())
                            <span>Sebelumnya</span>
                        @else
                            <a href="{{ $surveys->previousPageUrl() }}#laporan">Sebelumnya</a>
                        @endif

                        <span class="current">
                            Halaman {{ $surveys->currentPage() }} dari {{ $surveys->lastPage() }}
                        </span>

                        @if($surveys->hasMorePages())
                            <a href="{{ $surveys->nextPageUrl() }}#laporan">Selanjutnya</a>
                        @else
                            <span>Selanjutnya</span>
                        @endif
                    </div>
                @endif
            </div>
        </section>

    @endif


    {{-- ==========================================
         TAB MONITORING
    =========================================== --}}
    @if($activeTab === 'monitoring')

        <div class="summary">
            <div class="summary-card">
                <p>Total Siswa Terdaftar</p>
                <h2>{{ $totalSiswa }}</h2>
            </div>

            <div class="summary-card green">
                <p>Survei Aktif dalam Periode</p>
                <h2>{{ $monitoringSurvei->count() }}</h2>
            </div>

            <div class="summary-card purple">
                <p>Total Pengisian</p>
                <h2>{{ $totalPengisian }}</h2>
            </div>
        </div>

        <section class="section">
            <div class="section-header">
                <div>
                    <h2>Monitoring Pengisian Survei</h2>
                    <p>Pantau perkembangan partisipasi siswa pada setiap survei aktif.</p>
                </div>
                <span class="count-badge">{{ $monitoringSurvei->count() }} Survei Aktif</span>
            </div>

           <div class="section-body">

    <form method="GET"
          action="{{ route('admin.reports.index') }}"
          class="filters">

        <input type="hidden" name="tab" value="monitoring">

        <input
            type="text"
            name="monitoring_cari"
            placeholder="Cari nama survei..."
            value="{{ request('monitoring_cari') }}"
        >

        <select name="monitoring_kategori">
            <option value="">Semua Kategori</option>
            @foreach($monitoringCategories as $category)
                <option value="{{ $category }}"
                    @selected(request('monitoring_kategori') == $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="button">Terapkan</button>

        <a href="{{ route('admin.reports.index', ['tab' => 'monitoring']) }}"
           class="button dark">
            Reset
        </a>

        <a class="button green"
           href="{{ route('admin.reports.export', array_merge(request()->only('monitoring_cari', 'monitoring_kategori'), ['tab' => 'monitoring'])) }}">
            Ekspor CSV
        </a>

        <a class="button red"
           href="{{ route('admin.reports.pdf', array_merge(request()->only('monitoring_cari', 'monitoring_kategori'), ['tab' => 'monitoring'])) }}">
            Ekspor PDF
        </a>

        <button class="button dark" type="button" onclick="window.print()">
            Cetak
        </button>
    </form>

    @if($monitoringSurvei->isEmpty())
        <div class="empty">
            <div class="empty-icon">◉</div>
            <h3>Belum Ada Survei Aktif</h3>
            <p>Tidak ada survei aktif yang sesuai dengan filter yang dipilih.</p>
        </div>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Survei</th>
                        <th>Kategori</th>
                        <th>Sudah Mengisi</th>
                        <th>Belum Mengisi</th>
                        <th>Partisipasi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($monitoringSurvei as $index => $survei)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $survei->judul }}</strong></td>
                            <td>{{ $survei->kategori ?: '-' }}</td>
                            <td>{{ $survei->jumlah_pengisi }} siswa</td>
                            <td>{{ $survei->belum_mengisi }} siswa</td>
                            <td style="min-width:180px;">
                                <div class="progress-info">
                                    <span>Progres</span>
                                    <strong>{{ $survei->persentase }}%</strong>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill"
                                         style="width: {{ min(100, max(0, $survei->persentase)) }}%;">
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
        </section>

    @endif


    {{-- ==========================================
         TAB RESPONDEN
    =========================================== --}}
    @if($activeTab === 'responden')

        <div class="summary">
            <div class="summary-card">
                <p>Total Pengisian</p>
                <h2>{{ $totalPengisian }}</h2>
            </div>

            <div class="summary-card green">
                <p>Total Responden Unik</p>
                <h2>{{ $totalRespondenSemua }}</h2>
            </div>

            <div class="summary-card purple">
                <p>Data Ditampilkan</p>
                <h2>{{ $responses->total() }}</h2>
            </div>
        </div>

        <section class="section">
            <div class="section-header">
                <div>
                    <h2>Data Responden</h2>
                    <p>Daftar siswa yang telah mengisi survei SMAKNIS.</p>
                </div>
                <span class="count-badge">{{ $totalPengisian }} Pengisian</span>
            </div>

            <div class="section-body">

                <form method="GET"
                      action="{{ route('admin.reports.index') }}"
                      class="filters">

                    <input type="hidden" name="tab" value="responden">

                    <input
                        type="text"
                        name="responden_cari"
                        placeholder="Cari nama siswa atau NIS..."
                        value="{{ request('responden_cari') }}"
                    >

                    <select name="responden_survey_id">
                        <option value="">Semua Survei</option>
                        @foreach($surveysForRespondents as $item)
                            <option
                                value="{{ $item->id }}"
                                @selected(request('responden_survey_id') == $item->id)
                            >
                                {{ $item->judul }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="button">Cari Responden</button>

                    <a href="{{ route('admin.reports.index', ['tab' => 'responden']) }}"
                       class="button dark">
                        Reset
                    </a>

                    <a class="button green"
   href="{{ route('admin.reports.export', array_merge(request()->only('responden_cari', 'responden_survey_id'), ['tab' => 'responden'])) }}">
    Ekspor CSV
</a>

<a class="button red"
   href="{{ route('admin.reports.pdf', array_merge(request()->only('responden_cari', 'responden_survey_id'), ['tab' => 'responden'])) }}">
    Ekspor PDF
</a>

<button class="button dark" type="button" onclick="window.print()">
    Cetak
</button>
                </form>

                @if($responses->isEmpty())
                    <div class="empty">
                        <div class="empty-icon">♧</div>
                        <h3>Belum Ada Data Responden</h3>
                        <p>Tidak ada responden yang sesuai dengan pencarian.</p>
                    </div>
                @else
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Survei</th>
                                    <th>Tanggal Pengisian</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($responses as $response)
                                    <tr>
                                        <td>
                                            {{ ($responses->currentPage() - 1) * $responses->perPage() + $loop->iteration }}
                                        </td>
                                        <td>
                                            <strong>{{ $response->user->nama ?? 'Nama tidak tersedia' }}</strong>
                                        </td>
                                        <td>{{ $response->user->nis ?? '-' }}</td>
                                        <td>{{ $response->survey->judul ?? 'Survei tidak tersedia' }}</td>
                                        <td>
                                            {{ $response->submitted_at
                                                ? \Carbon\Carbon::parse($response->submitted_at)->format('d-m-Y H:i')
                                                : '-' }}
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.respondents.show', $response->id) }}"
                                               class="detail-link">
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination">
                        @if($responses->onFirstPage())
                            <span>Sebelumnya</span>
                        @else
                            <a href="{{ $responses->previousPageUrl() }}#responden">
                                Sebelumnya
                            </a>
                        @endif

                        <span class="current">
                            Halaman {{ $responses->currentPage() }} dari {{ $responses->lastPage() }}
                        </span>

                        @if($responses->hasMorePages())
                            <a href="{{ $responses->nextPageUrl() }}#responden">
                                Selanjutnya
                            </a>
                        @else
                            <span>Selanjutnya</span>
                        @endif
                    </div>
                @endif
            </div>
        </section>

    @endif

    <footer class="footer">
        &copy; {{ date('Y') }} Survei SMAKNIS. Sistem Informasi Survei Sekolah.
    </footer>

</main>

</body>
</html>