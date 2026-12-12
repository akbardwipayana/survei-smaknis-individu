<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rekap Penilaian Siswa - SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        :root {
            --primary: #2563eb;
            --primary-dark: #164e9b;
            --bg: #f4f7fc;
            --surface: #fff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e7edf5;
            --soft-blue: #eff6ff;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .main { min-width: 0; }
        .rekap-page { padding: 28px; }
        .rekap-container { max-width: 1500px; margin: auto; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .back-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
        }

        .page-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 32px;
            margin-bottom: 25px;
            border-radius: 22px;
            color: white;
            background: linear-gradient(120deg, #123d7a, #1d58b5 55%, #397df0);
            box-shadow: 0 14px 35px rgba(37,99,235,.16);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            right: -55px;
            top: -105px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            box-shadow: 0 0 0 30px rgba(255,255,255,.035),
                        0 0 0 65px rgba(255,255,255,.025);
        }

        .hero-content { position: relative; z-index: 1; }

        .hero-tag {
            display: inline-flex;
            padding: 7px 12px;
            margin-bottom: 17px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 30px;
            background: rgba(255,255,255,.13);
            font-size: 11px;
            font-weight: 800;
        }

        .hero h1 {
            margin: 0 0 9px;
            font-size: clamp(23px,3vw,30px);
            font-weight: 800;
        }

        .hero p {
            max-width: 650px;
            margin: 0;
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.7;
        }

        .selected-survey {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 19px;
            margin-bottom: 22px;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            background: #eff6ff;
        }

        .selected-survey strong {
            display: block;
            color: #1e40af;
            font-size: 13px;
        }

        .selected-survey small {
            color: #64748b;
            font-size: 11px;
        }

        .clear-filter {
            padding: 8px 12px;
            border-radius: 8px;
            background: white;
            color: #1d4ed8;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--surface);
            box-shadow: 0 4px 15px rgba(15,23,42,.025);
        }

        .stat-icon {
            width: 51px;
            height: 51px;
            flex: 0 0 51px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            font-size: 23px;
        }

        .stat-icon.blue { background: #e8f1ff; }
        .stat-icon.green { background: #e6f8ef; }
        .stat-icon.purple { background: #f2eaff; }

        .stat-info h2 {
            margin: 0 0 5px;
            color: var(--text);
            font-size: 27px;
            font-weight: 850;
        }

        .stat-info p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .content-card {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 19px;
            background: var(--surface);
            box-shadow: 0 5px 20px rgba(15,23,42,.025);
        }

        .content-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 23px 25px;
            border-bottom: 1px solid var(--border);
        }

        .heading-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .heading-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--soft-blue);
            font-size: 19px;
        }

        .heading-title h3 {
            margin: 0 0 4px;
            color: var(--text);
            font-size: 16px;
            font-weight: 850;
        }

        .heading-title p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        .count-pill {
            padding: 8px 13px;
            border-radius: 30px;
            background: var(--soft-blue);
            color: var(--primary);
            font-size: 11px;
            font-weight: 850;
            white-space: nowrap;
        }

        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .table-responsive::-webkit-scrollbar { height: 8px; }
        .table-responsive::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 20px; }

        .rekap-table {
            width: 100%;
            min-width: 820px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .rekap-table th {
            padding: 15px 17px;
            background: #f8faff;
            color: #64748b;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 10px;
            font-weight: 850;
            letter-spacing: .6px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .rekap-table td {
            padding: 17px;
            border-bottom: 1px solid #edf1f6;
            color: #475569;
            font-size: 12px;
            vertical-align: middle;
        }

        .rekap-table tbody tr:hover { background: #f8fbff; }
        .rekap-table tbody tr:last-child td { border-bottom: 0; }

        .number-cell {
            color: #94a3b8 !important;
            font-weight: 800;
        }

        .student-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 170px;
        }

        .student-avatar {
            width: 37px;
            height: 37px;
            flex: 0 0 37px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #eaf2ff;
            color: #2563eb;
            font-size: 13px;
            font-weight: 850;
        }

        .student-name {
            color: var(--text);
            font-size: 12px;
            font-weight: 850;
        }

        .student-caption {
            margin-top: 3px;
            color: #94a3b8;
            font-size: 10px;
        }

        .survey-name {
            max-width: 240px;
            color: #334155;
            font-weight: 750;
        }

        .date-text { white-space: nowrap; }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 30px;
            background: #e9f9ef;
            color: #15803d;
            font-size: 10px;
            font-weight: 850;
            white-space: nowrap;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #22c55e;
        }

        .detail-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 9px;
            background: #edf4ff;
            color: #1d4ed8;
            text-decoration: none;
            font-size: 11px;
            font-weight: 850;
            white-space: nowrap;
        }

        .detail-btn:hover {
            background: var(--primary);
            color: white;
        }

        .empty-state {
            padding: 55px 20px !important;
            text-align: center !important;
        }

        .empty-icon {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 20px;
            background: var(--soft-blue);
            font-size: 27px;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 7px;
            color: var(--text);
            font-size: 14px;
        }

        .empty-state p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .pagination-area { padding: 20px 24px; }
        .pagination-area nav { display: flex; justify-content: center; }

        .page-footer {
            padding: 23px 0 5px;
            color: #94a3b8;
            text-align: center;
            font-size: 11px;
        }

        /* DARK MODE */
        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .stat-card,
        html[data-guru-theme="dark"] .content-card {
            background: #1e293b;
            border-color: #334155;
            box-shadow: none;
        }

        html[data-guru-theme="dark"] .stat-info h2,
        html[data-guru-theme="dark"] .heading-title h3,
        html[data-guru-theme="dark"] .student-name,
        html[data-guru-theme="dark"] .empty-state strong {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .stat-info p,
        html[data-guru-theme="dark"] .heading-title p {
            color: #a8b5c8;
        }

        html[data-guru-theme="dark"] .heading-icon,
        html[data-guru-theme="dark"] .count-pill,
        html[data-guru-theme="dark"] .empty-icon {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .content-heading,
        html[data-guru-theme="dark"] .rekap-table th,
        html[data-guru-theme="dark"] .rekap-table td {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .rekap-table th {
            background: #263449;
            color: #a8b5c8;
        }

        html[data-guru-theme="dark"] .rekap-table td { color: #cbd5e1; }
        html[data-guru-theme="dark"] .rekap-table tbody tr:hover { background: #263449; }
        html[data-guru-theme="dark"] .student-avatar { background: #1e3a8a; color: #bfdbfe; }
        html[data-guru-theme="dark"] .survey-name { color: #e2e8f0; }
        html[data-guru-theme="dark"] .detail-btn { background: #1e3a8a; color: #bfdbfe; }
        html[data-guru-theme="dark"] .detail-btn:hover { background: #2563eb; color: white; }
        html[data-guru-theme="dark"] .status-pill { background: #14532d; color: #bbf7d0; }
        html[data-guru-theme="dark"] .back-link { color: #93c5fd; }
        html[data-guru-theme="dark"] .selected-survey { background: #172554; border-color: #1e40af; }
        html[data-guru-theme="dark"] .selected-survey strong { color: #bfdbfe; }
        html[data-guru-theme="dark"] .selected-survey small { color: #cbd5e1; }
        html[data-guru-theme="dark"] .clear-filter { background: #1e3a8a; color: #bfdbfe; }

        @media(max-width: 900px) {
            .rekap-page { padding: 20px; }
            .stats-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
        }

        @media(max-width: 600px) {
            .rekap-page { padding: 14px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .hero { padding: 24px 21px; border-radius: 17px; }
            .stats-grid { grid-template-columns: 1fr; gap: 11px; }
            .stat-card { padding: 17px; }
            .content-heading { align-items: flex-start; flex-direction: column; padding: 18px; }
            .pagination-area { padding: 17px 10px; }
            .selected-survey { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>

<body>
    @include('layouts.sidebar')

    <main class="main">
        <div class="rekap-page">
            <div class="rekap-container">

                <div class="topbar">
<a href="{{ route('surveys.index') }}" class="back-link">
    ← Kembali ke Data Survei
</a>

                    <span class="page-label">
                        {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Guru' }} · SMAKNIS
                    </span>
                </div>

                <section class="hero">
                    <div class="hero-content">
                        <div class="hero-tag">📊 PUSAT PENILAIAN</div>
                        <h1>Rekap Penilaian Siswa</h1>
                        <p>
                            Pantau pengisian survei siswa dan periksa jawaban
                            melalui halaman rekap penilaian secara terstruktur.
                        </p>
                    </div>
                </section>


<form method="GET"
      action="{{ route(auth()->user()->role . '.rekap-penilaian.index') }}"
      class="mb-4 p-3 rounded-3 border bg-white">

    <label for="survey_id" class="form-label fw-bold">
        Filter Berdasarkan Survei
    </label>

    <div class="d-flex flex-wrap gap-2">

        <select name="survey_id"
                id="survey_id"
                class="form-select"
                style="max-width: 500px;">

            <option value="">Semua Survei</option>

            @foreach($surveys as $survey)
                <option value="{{ $survey->id }}"
                    {{ request('survey_id') == $survey->id ? 'selected' : '' }}>
                    {{ $survey->judul }} - {{ $survey->kategori }}
                </option>
            @endforeach

        </select>

        <button type="submit" class="btn btn-primary">
            Tampilkan
        </button>

        <a href="{{ route(auth()->user()->role . '.rekap-penilaian.index') }}"
           class="btn btn-outline-secondary">
            Reset
        </a>

    </div>
</form>

                @if(isset($surveyTerpilih) && $surveyTerpilih)
                    <div class="selected-survey" role="status" aria-live="polite">
                        <div>
                            <strong>Survei yang sedang ditampilkan</strong>
                            <small>
                                {{ $surveyTerpilih->judul }}
                                @if(!empty($surveyTerpilih->kategori))
                                    · {{ $surveyTerpilih->kategori }}
                                @endif
                            </small>
                        </div>

                        <a href="{{ url()->current() }}" class="clear-filter">
                            Tampilkan Semua Data
                        </a>
                    </div>
                @endif

                <section class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">👥</div>
                        <div class="stat-info">
                            <h2>{{ $totalResponden ?? 0 }}</h2>
                            <p>Total Siswa yang Mengisi</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon green">📝</div>
                        <div class="stat-info">
                            <h2>{{ $totalPengisian ?? 0 }}</h2>
                            <p>Total Pengisian Survei</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon purple">📚</div>
                        <div class="stat-info">
                            <h2>{{ $totalSurvei ?? 0 }}</h2>
                            <p>Total Survei</p>
                        </div>
                    </div>
                </section>

                <section class="content-card">
                    <div class="content-heading">
                        <div class="heading-title">
                            <div class="heading-icon">📋</div>
                            <div>
                                <h3>Daftar Rekap Penilaian</h3>
                                <p>
                                    @if(isset($surveyTerpilih) && $surveyTerpilih)
                                        Daftar siswa yang mengisi survei terpilih
                                    @else
                                        Daftar siswa yang telah menyelesaikan pengisian survei
                                    @endif
                                </p>
                            </div>
                        </div>

                        <span class="count-pill">
                            {{ $rekap->total() }} Data Pengisian
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="rekap-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Siswa</th>
                                    <th>NIS</th>
                                    <th>Nama Survei</th>
                                    <th>Tanggal Pengisian</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($rekap as $index => $item)
                                    <tr>
                                        <td class="number-cell">
                                            {{ $rekap->firstItem() + $index }}
                                        </td>

                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar">
                                                    {{ strtoupper(substr($item->nama_siswa ?? 'S', 0, 1)) }}
                                                </div>

                                                <div>
                                                    <div class="student-name">
                                                        {{ $item->nama_siswa }}
                                                    </div>
                                                    <div class="student-caption">
                                                        Peserta survei
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>{{ $item->nis ?? '-' }}</td>

                                        <td>
                                            <div class="survey-name">
                                                {{ $item->nama_survei ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="date-text">
                                            {{ $item->submitted_at
                                                ? \Carbon\Carbon::parse($item->submitted_at)->format('d M Y, H:i')
                                                : '-' }}
                                        </td>

                                        <td>
                                            <span class="status-pill">
                                                <span class="status-dot"></span>
                                                Selesai
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route((auth()->user()->role === 'admin' ? 'admin' : 'guru') . '.rekap-penilaian.detail', ['response' => $item->id]) }}"
                                               class="detail-btn">
                                                Lihat Detail →
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="empty-state">
                                            <div class="empty-icon">📋</div>
                                            <strong>Belum Ada Data Penilaian</strong>
                                            <p>
                                                @if(isset($surveyTerpilih) && $surveyTerpilih)
                                                    Belum ada siswa yang mengisi survei ini.
                                                @else
                                                    Belum ada siswa yang mengisi survei.
                                                @endif
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-area">
                        {{ $rekap->withQueryString()->links() }}
                    </div>
                </section>

                <footer class="page-footer">
                    © {{ date('Y') }} Sistem Informasi Survei SMAKNIS
                </footer>

            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>