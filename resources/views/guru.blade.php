<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Guru - SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <style>
        * { box-sizing: border-box; }

        body {
            background: #f4f7fc;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        .welcome-card {
            background: linear-gradient(120deg, #1d4ed8, #3b82f6);
            color: white;
            border-radius: 17px;
            padding: 30px;
            margin-bottom: 27px;
            box-shadow: 0 8px 22px rgba(37,99,235,.15);
        }

        .welcome-label {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: rgba(255,255,255,.17);
            font-size: 11px;
            margin-bottom: 15px;
            letter-spacing: .5px;
        }

        .welcome-card h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .welcome-card p {
            margin: 0;
            color: #eaf2ff;
            font-size: 14px;
            line-height: 1.7;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .section-description {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 21px;
            height: 100%;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(15,23,42,.07);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .stat-label {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 11px;
            font-size: 20px;
        }

        .stat-number {
            color: #1d4ed8;
            font-size: 29px;
            font-weight: 800;
            margin: 0;
        }

        .section-card {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 24px;
            height: 100%;
        }

        .chart-wrapper {
            position: relative;
            width: 100%;
            height: 310px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid #e8edf5;
            border-radius: 11px;
            text-decoration: none;
            color: #1e293b;
            transition: .2s;
        }

        .quick-link:hover {
            border-color: #93c5fd;
            background: #f8fbff;
            transform: translateX(3px);
            color: #1d4ed8;
        }

        .quick-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 10px;
            font-size: 19px;
        }

        .quick-link strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .quick-link small {
            color: #64748b;
            font-size: 11px;
        }

        .quick-arrow {
            margin-left: auto;
            color: #94a3b8;
            font-size: 19px;
        }

        .info-box {
            padding: 16px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 11px;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.7;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 35px;
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .stat-card,
        html[data-guru-theme="dark"] .section-card {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .section-title,
        html[data-guru-theme="dark"] .quick-link {
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .section-description,
        html[data-guru-theme="dark"] .stat-label,
        html[data-guru-theme="dark"] .quick-link small {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .quick-link {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .quick-link:hover {
            background: #26364d;
        }

        html[data-guru-theme="dark"] .info-box {
            background: #172554;
            border-color: #1e40af;
            color: #bfdbfe;
        }

        @media(max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 18px;
            }

            .welcome-card {
                padding: 23px;
            }

            .welcome-card h3 {
                font-size: 20px;
            }

            .section-card {
                padding: 18px;
            }

            .chart-wrapper {
                height: 260px;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'dashboard'])

<main class="main">

    <section class="welcome-card">
        <div class="welcome-label">SISTEM INFORMASI SURVEI SMAKNIS</div>

        <h3>Selamat Datang, {{ auth()->user()->nama ?? 'Guru' }}!</h3>

        <p>
            Selamat bekerja. Pantau perkembangan survei Pembelajaran,
            hasil penilaian, dan aktivitas responden melalui dashboard Guru SMAKNIS.
        </p>
    </section>

    <div class="mb-3">
        <h5 class="section-title">Ringkasan Dashboard</h5>
        <p class="section-description">
            Ringkasan aktivitas survei kategori Pembelajaran.
        </p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Survei</span>
                    <div class="stat-icon">▤</div>
                </div>
                <h2 class="stat-number">{{ $totalSurveys }}</h2>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Survei Aktif</span>
                    <div class="stat-icon">✓</div>
                </div>
                <h2 class="stat-number">{{ $activeSurveys }}</h2>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Pengisian</span>
                    <div class="stat-icon">▣</div>
                </div>
                <h2 class="stat-number">{{ $totalPengisian }}</h2>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Responden</span>
                    <div class="stat-icon">♙</div>
                </div>
                <h2 class="stat-number">{{ $totalResponden }}</h2>
            </div>
        </div>

    </div>

    <div class="row g-4">

        <div class="col-12 col-xl-8">
            <section class="section-card">
                <h5 class="section-title">Grafik Status Survei</h5>
                <p class="section-description">
                    Perbandingan survei aktif dan nonaktif.
                </p>

                <div class="chart-wrapper">
                    <canvas id="surveyChart"></canvas>
                </div>

                @if($totalSurveys === 0)
                    <p class="text-center text-secondary small mb-0">
                        Belum ada data survei Pembelajaran.
                    </p>
                @endif
            </section>
        </div>

        <div class="col-12 col-xl-4">
            <section class="section-card">
                <h5 class="section-title">Akses Cepat</h5>
                <p class="section-description">
                    Menu yang sering digunakan Guru.
                </p>

                <a href="{{ route('surveys.index', ['menu' => 'data']) }}"
                   class="quick-link">
                    <div class="quick-icon">▤</div>
                    <div>
                        <strong>Survei Pembelajaran</strong>
                        <small>Lihat daftar survei</small>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>

                <a href="{{ route('surveys.index', ['menu' => 'results']) }}"
                   class="quick-link">
                    <div class="quick-icon">▥</div>
                    <div>
                        <strong>Hasil Survei</strong>
                        <small>Lihat hasil pengisian siswa</small>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>

                <a href="{{ route('guru.rekap-penilaian.index') }}"
                   class="quick-link">
                    <div class="quick-icon">☷</div>
                    <div>
                        <strong>Rekap Penilaian Siswa</strong>
                        <small>Lihat daftar responden</small>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>

                <a href="{{ route('guru.statistik') }}"
                   class="quick-link">
                    <div class="quick-icon">▥</div>
                    <div>
                        <strong>Statistik</strong>
                        <small>Lihat statistik survei</small>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>
            </section>
        </div>

    </div>

    <section class="info-box mt-4">
        <strong>Informasi Hak Akses Guru</strong><br>
        Guru dapat melihat survei kategori Pembelajaran, memantau hasil
        survei, membaca rekap penilaian siswa, dan melihat statistik.
        Pengelolaan survei dan soal dilakukan oleh Admin.
    </section>

    <footer class="footer">
        © {{ date('Y') }} Sistem Informasi Survei SMAKNIS
    </footer>

</main>

<script>
    Chart.register(ChartDataLabels);

    const activeSurveys = Number(@json($activeSurveys));
    const inactiveSurveys = Number(@json($totalSurveys - $activeSurveys));

    const ctx = document.getElementById('surveyChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Survei Aktif', 'Survei Nonaktif'],
            datasets: [{
                label: 'Jumlah Survei',
                data: [activeSurveys, inactiveSurveys],
                backgroundColor: ['#2563eb', '#94a3b8'],
                borderRadius: 9,
                maxBarThickness: 90
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                datalabels: {
                    color: '#64748b',
                    anchor: 'end',
                    align: 'top',
                    font: { weight: 'bold', size: 13 },
                    formatter: value => value
                },
                tooltip: {
                    callbacks: {
                        label: context => ' ' + context.parsed.y + ' survei'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, stepSize: 1 },
                    title: {
                        display: true,
                        text: 'Jumlah Survei'
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>

</body>
</html>