<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statistik Guru - SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <style>
        * { box-sizing: border-box; }

        body {
            background: #f4f6fa;
            color: #263247;
            font-family: Arial, sans-serif;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .page-header, .card-stat, .content-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 22px;
        }

        .page-header {
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .page-header h4 {
            color: #164e9b;
        }

        .page-header small { color: #64748b; }

        .card-stat {
            height: 100%;
            transition: .2s;
            position: relative;
            overflow: hidden;
        }

        .card-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px #1e3a8a12;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .icon-blue { background: #dbeafe; }
        .icon-green { background: #dcfce7; }
        .icon-orange { background: #ffedd5; }
        .icon-purple { background: #f3e8ff; }
        .icon-red { background: #fee2e2; }

        .card-stat p {
            color: #64748b;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .card-stat h2 {
            color: #1d4ed8;
            font-weight: 800;
            margin: 0;
            font-size: 29px;
        }

        .stat-note {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 8px;
        }

        .content-card {
            margin-top: 24px;
        }

        .section-title {
            color: #164e9b;
            font-weight: 700;
        }

        .chart-container {
            position: relative;
            height: 350px;
            margin-top: 22px;
        }

        .table th, .table td {
            vertical-align: middle;
            padding: 13px;
        }

        .status-aktif, .status-nonaktif {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .status-aktif {
            background: #dcfce7;
            color: #166534;
        }

        .status-nonaktif {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-result {
            background: #1d4ed8;
            color: white;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 12px;
            text-decoration: none;
        }

        .btn-result:hover {
            background: #164e9b;
            color: white;
        }

        .progress {
            height: 8px;
            border-radius: 20px;
            background: #e2e8f0;
        }

        .progress-bar {
            background: #2563eb;
            border-radius: 20px;
        }

        footer { margin-top: 28px; }

        /* DARK MODE */
        html[data-guru-theme="dark"] body {
            background: #0f172a !important;
            color: #e2e8f0 !important;
        }

        html[data-guru-theme="dark"] .page-header,
        html[data-guru-theme="dark"] .card-stat,
        html[data-guru-theme="dark"] .content-card {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }

        html[data-guru-theme="dark"] .page-header h4,
        html[data-guru-theme="dark"] .section-title {
            color: #93c5fd !important;
        }

        html[data-guru-theme="dark"] .page-header small,
        html[data-guru-theme="dark"] .card-stat p,
        html[data-guru-theme="dark"] .stat-note,
        html[data-guru-theme="dark"] footer {
            color: #a8b5c8 !important;
        }

        html[data-guru-theme="dark"] .card-stat h2 {
            color: #60a5fa !important;
        }

        html[data-guru-theme="dark"] .icon-blue { background: #1e3a8a; }
        html[data-guru-theme="dark"] .icon-green { background: #14532d; }
        html[data-guru-theme="dark"] .icon-orange { background: #7c2d12; }
        html[data-guru-theme="dark"] .icon-purple { background: #581c87; }
        html[data-guru-theme="dark"] .icon-red { background: #7f1d1d; }

        html[data-guru-theme="dark"] .table {
            --bs-table-bg: #1e293b;
            --bs-table-color: #e2e8f0;
            --bs-table-striped-bg: #263449;
            --bs-table-striped-color: #e2e8f0;
            --bs-table-border-color: #475569;
        }

        html[data-guru-theme="dark"] .table td {
            background-color: transparent !important;
            color: #e2e8f0 !important;
        }

        html[data-guru-theme="dark"] .table-primary th {
            background: #1d4ed8 !important;
            color: white !important;
            border-color: #3b82f6 !important;
        }

        html[data-guru-theme="dark"] .status-aktif {
            background: #14532d;
            color: #bbf7d0;
        }

        html[data-guru-theme="dark"] .status-nonaktif {
            background: #7f1d1d;
            color: #fecaca;
        }

        html[data-guru-theme="dark"] .progress {
            background: #334155;
        }

        @media(max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 16px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .chart-container { height: 280px; }
            .card-stat h2 { font-size: 25px; }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'statistik'])

<main class="main">

    @php
        $persentaseAktif = $totalSurveys > 0
            ? round(($activeSurveys / $totalSurveys) * 100)
            : 0;
    @endphp

    <div class="page-header">
        <div>
            <h4 class="fw-bold mb-1">Statistik Guru</h4>
            <small>Ringkasan dan perkembangan survei kategori Pembelajaran.</small>
        </div>
        <span class="badge bg-primary px-3 py-2">Area Guru</span>
    </div>

    <div class="row g-3">

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-stat">
                <div class="stat-icon icon-blue">📋</div>
                <p>Total Survei</p>
                <h2>{{ $totalSurveys }}</h2>
                <div class="stat-note">Survei Pembelajaran</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-stat">
                <div class="stat-icon icon-green">✓</div>
                <p>Survei Aktif</p>
                <h2>{{ $activeSurveys }}</h2>
                <div class="stat-note">Sedang tersedia</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-stat">
                <div class="stat-icon icon-red">⏸</div>
                <p>Survei Nonaktif</p>
                <h2>{{ $inactiveSurveys }}</h2>
                <div class="stat-note">Tidak aktif / di luar periode</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-stat">
                <div class="stat-icon icon-orange">📝</div>
                <p>Total Pengisian</p>
                <h2>{{ $totalPengisian }}</h2>
                <div class="stat-note">Pengisian oleh siswa</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="card-stat">
                <div class="stat-icon icon-purple">👥</div>
                <p>Total Responden</p>
                <h2>{{ $totalResponden }}</h2>
                <div class="stat-note">Siswa unik</div>
            </div>
        </div>

    </div>

    <section class="content-card">
        <h5 class="section-title">Persentase Survei Aktif</h5>
        <p class="text-secondary small mb-3">
            Perbandingan survei aktif dengan seluruh survei Pembelajaran.
        </p>

        <div class="d-flex justify-content-between mb-2">
            <strong>{{ $persentaseAktif }}%</strong>
            <span class="text-secondary small">
                {{ $activeSurveys }} dari {{ $totalSurveys }} survei
            </span>
        </div>

        <div class="progress">
            <div class="progress-bar"
                 role="progressbar"
                 style="width: {{ $persentaseAktif }}%"
                 aria-valuenow="{{ $persentaseAktif }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>
        </div>
    </section>

    <section class="content-card">
        <h5 class="section-title">Grafik Pengisian Survei</h5>
        <p class="text-secondary small mb-0">
            Perbandingan jumlah pengisian siswa pada setiap survei Pembelajaran.
        </p>

        @if($surveys->count() > 0)
            <div class="chart-container">
                <canvas id="surveyChart"></canvas>
            </div>
        @else
            <div class="alert alert-info mt-3 mb-0">
                Belum ada data survei untuk ditampilkan.
            </div>
        @endif
    </section>

    <section class="content-card">
        <h5 class="section-title mb-3">Rekapitulasi Survei Pembelajaran</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Judul Survei</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Pengisian Siswa</th>
                        <th>Hasil</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($surveys as $index => $survey)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $survey->judul }}</td>
                            <td>{{ $survey->kategori }}</td>
                            <td>
                                @if($survey->status === 'aktif')
                                    <span class="status-aktif">Aktif</span>
                                @else
                                    <span class="status-nonaktif">Nonaktif</span>
                                @endif
                            </td>
                            <td>{{ $survey->responses_count }}</td>
                            <td>
                                <a href="{{ route('surveys.results', $survey->id) }}"
                                   class="btn-result">
                                    Lihat Hasil
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                Belum ada survei Pembelajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <footer class="text-center text-secondary small">
        Sistem Informasi Survei SMAKNIS
    </footer>

</main>

@if($surveys->count() > 0)
<script>
    Chart.register(ChartDataLabels);

    const labels = @json($surveys->pluck('judul'));
    const values = @json($surveys->pluck('responses_count'));

    const isDark = document.documentElement.getAttribute('data-guru-theme') === 'dark';

    new Chart(document.getElementById('surveyChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Pengisian Siswa',
                data: values,
                backgroundColor: [
                    '#3b82f6',
                    '#10b981',
                    '#f59e0b',
                    '#8b5cf6',
                    '#ec4899',
                    '#06b6d4'
                ],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: isDark ? '#e2e8f0' : '#475569'
                    }
                },
                datalabels: {
                    color: isDark ? '#e2e8f0' : '#334155',
                    anchor: 'end',
                    align: 'top',
                    font: {
                        weight: 'bold'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: isDark ? '#cbd5e1' : '#64748b'
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: isDark ? '#cbd5e1' : '#64748b'
                    },
                    grid: {
                        color: isDark ? '#334155' : '#e2e8f0'
                    }
                }
            }
        }
    });
</script>
@endif

</body>
</html>