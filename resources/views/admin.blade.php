<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Survei SMAKNIS</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
        }

        .main {
            margin-left: 260px;
            padding: 35px 38px;
            max-width: 1800px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #0f172a;
            margin-bottom: 7px;
        }

        .topbar p,
        .section-heading p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 10px 17px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            font-weight: bold;
        }

        .profile-icon {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 50%;
        }

        .welcome {
            padding: 35px;
            border-radius: 17px;
            color: white;
            background: linear-gradient(120deg, #1e3a8a, #2563eb, #3b82f6);
            margin-bottom: 35px;
        }

        .welcome h2 {
            font-size: 25px;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #dbeafe;
            line-height: 1.8;
            font-size: 14px;
        }

        .section-heading {
            margin-bottom: 18px;
        }

        .section-heading h2 {
            font-size: 20px;
            color: #0f172a;
            margin-bottom: 7px;
        }

        .participation,
        .stat-card,
        .card {
            background: white;
            padding: 23px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px #00000008;
            transition: .2s ease;
        }

        .participation {
            padding: 25px;
            margin-bottom: 35px;
        }

        .participation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .participation-header h3 {
            font-size: 18px;
        }

        .participation-percent {
            font-size: 25px;
            font-weight: bold;
            color: #2563eb;
        }

        .progress-track {
            width: 100%;
            height: 14px;
            background: #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #1d4ed8, #60a5fa);
            border-radius: 20px;
        }

        .participation-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .participation-item {
            padding: 15px;
            background: #f8fafc;
            border-radius: 10px;
        }

        .participation-item span {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .participation-item strong {
            font-size: 22px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 35px;
        }

        .stat-card {
            border-top: 4px solid #2563eb;
        }

        .stat-card:hover,
        .card:hover {
            transform: translateY(-4px);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
        }

        .stat-icon,
        .card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 10px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            font-size: 17px;
        }

        .stat-card h2 {
            color: #2563eb;
            font-size: 30px;
        }

        .management-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .card-icon {
            width: 44px;
            height: 44px;
            font-size: 19px;
            margin-bottom: 18px;
        }

        .card h3 {
            font-size: 17px;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .card a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .card a:hover {
            text-decoration: underline;
        }

        .card .logout-link {
    border: 0;
    padding: 0;
    background: transparent;
    color: #2563eb;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

html[data-guru-theme="dark"] .card .logout-link {
    color: #60a5fa;
}

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 30px;
            padding: 18px 0;
        }

        .chart-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.chart-card {
    background: white;
    padding: 24px;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 3px 12px #00000008;
}

.chart-card h3 {
    font-size: 17px;
    color: #0f172a;
    margin-bottom: 20px;
}

.chart-container {
    position: relative;
    height: 300px;
}

html[data-guru-theme="dark"] .chart-card {
    background: #1e293b;
    border-color: #334155;
}

html[data-guru-theme="dark"] .chart-card h3 {
    color: #f1f5f9;
}

@media (max-width: 700px) {
    .chart-grid {
        grid-template-columns: 1fr;
    }
}

        /* DARK MODE */

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .topbar h1,
        html[data-guru-theme="dark"] .section-heading h2,
        html[data-guru-theme="dark"] .participation-header h3,
        html[data-guru-theme="dark"] .card h3 {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .topbar p,
        html[data-guru-theme="dark"] .section-heading p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .profile,
        html[data-guru-theme="dark"] .participation,
        html[data-guru-theme="dark"] .stat-card,
        html[data-guru-theme="dark"] .card {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .profile {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .participation-item {
            background: #0f172a;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .participation-item span,
        html[data-guru-theme="dark"] .card p,
        html[data-guru-theme="dark"] .stat-card p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .participation-item strong {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .progress-track {
            background: #334155;
        }

        html[data-guru-theme="dark"] .stat-card h2 {
            color: #60a5fa;
        }

        html[data-guru-theme="dark"] .stat-icon,
        html[data-guru-theme="dark"] .card-icon {
            background: #334155;
            color: #93c5fd;
        }

        html[data-guru-theme="dark"] .card a {
            color: #60a5fa;
        }

        @media (max-width: 1250px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .management-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar h1 {
                font-size: 23px;
            }

            .welcome {
                padding: 27px 22px;
            }

            .cards,
            .management-cards,
            .participation-details {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .participation,
            .stat-card,
            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'dashboard'])

<main class="main">

    <header class="topbar">
        <div>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan dan pengelolaan sistem survei sekolah.</p>
        </div>

        <div class="profile">
            <div class="profile-icon">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
            {{ auth()->user()->nama }}
        </div>
    </header>

    <section class="welcome">
        <h2>Selamat Datang, {{ auth()->user()->nama }}!</h2>
        <p>
            Selamat datang di Sistem Informasi Survei SMAKNIS.
            Kelola pengguna, data survei, pertanyaan, dan hasil survei
            sekolah melalui dashboard ini.
        </p>
    </section>

    <!-- PARTISIPASI SISWA -->
    <div class="section-heading">
        <h2>Rekap Partisipasi Siswa</h2>
        <p>Persentase siswa yang sudah pernah mengisi survei.</p>
    </div>

    <section class="participation">

        <div class="participation-header">
            <h3>Partisipasi Pengisian Survei</h3>
            <div class="participation-percent">
                {{ $persentasePartisipasi }}%
            </div>
        </div>

        <div class="progress-track">
            <div class="progress-fill"
                 style="width: {{ min(100, max(0, $persentasePartisipasi)) }}%;">
            </div>
        </div>

        <div class="participation-details">
            <div class="participation-item">
                <span>Total Siswa</span>
                <strong>{{ $totalSiswa }}</strong>
            </div>

            <div class="participation-item">
                <span>Sudah Mengisi</span>
                <strong>{{ $siswaMengisi }}</strong>
            </div>

            <div class="participation-item">
                <span>Belum Mengisi</span>
                <strong>{{ $siswaBelumMengisi }}</strong>
            </div>
        </div>

    </section>

    <!-- STATISTIK SISTEM -->
<div class="section-heading" id="statistik-sistem">
        <h2>Statistik Sistem</h2>
        <p>Ringkasan data pengguna dan survei sekolah.</p>
    </div>

    <section class="cards">

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Siswa</p>
                <div class="stat-icon">&#128101;</div>
            </div>
            <h2>{{ $totalSiswa }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Guru</p>
                <div class="stat-icon">&#127979;</div>
            </div>
            <h2>{{ $totalGuru }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Survei</p>
                <div class="stat-icon">&#128203;</div>
            </div>
            <h2>{{ $totalSurveys }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Survei Aktif</p>
                <div class="stat-icon">&#9989;</div>
            </div>
            <h2>{{ $activeSurveys }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Survei Nonaktif</p>
                <div class="stat-icon">&#9208;</div>
            </div>
            <h2>{{ $inactiveSurveys }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Survei Selesai</p>
                <div class="stat-icon">&#127937;</div>
            </div>
            <h2>{{ $finishedSurveys }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Responden</p>
                <div class="stat-icon">&#128100;</div>
            </div>
            <h2>{{ $totalResponden }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <p>Total Pengisian</p>
                <div class="stat-icon">&#128221;</div>
            </div>
            <h2>{{ $totalPengisian }}</h2>
        </div>

    </section>

    {{-- GRAFIK STATISTIK ADMIN --}}
<div class="section-heading" id="statistik-sistem">
    <h2>Grafik Statistik Sistem</h2>
    <p>Visualisasi status survei dan partisipasi siswa.</p>
</div>

<section class="chart-grid">

    <div class="chart-card">
        <h3>Statistik Status Survei</h3>
        <div class="chart-container">
            <canvas id="surveyStatusChart"></canvas>
        </div>
    </div>

    <div class="chart-card">
        <h3>Partisipasi Pengisian Siswa</h3>
        <div class="chart-container">
            <canvas id="participationChart"></canvas>
        </div>
    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    new Chart(document.getElementById('surveyStatusChart'), {
        type: 'bar',
        data: {
            labels: ['Aktif', 'Nonaktif', 'Selesai'],
            datasets: [{
                label: 'Jumlah Survei',
                data: [
                    {{ $activeSurveys }},
                    {{ $inactiveSurveys }},
                    {{ $finishedSurveys }}
                ],
                backgroundColor: [
                    '#22c55e',
                    '#f59e0b',
                    '#3b82f6'
                ],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    new Chart(document.getElementById('participationChart'), {
        type: 'doughnut',
        data: {
            labels: ['Sudah Mengisi', 'Belum Mengisi'],
            datasets: [{
                data: [
                    {{ $siswaMengisi }},
                    {{ $siswaBelumMengisi }}
                ],
                backgroundColor: ['#2563eb', '#f59e0b'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

});
</script>

    
<!-- MENU PENGELOLAAN -->
<div class="section-heading" id="menu-pengelolaan">
    <h2>Menu Pengelolaan</h2>
    <p>Seluruh fitur dan pengelolaan sistem Admin SMAKNIS.</p>
</div>

<section class="management-cards">

    <div class="card">
    <div class="card-icon">👥</div>
    <h3>Manajemen Responden</h3>
    <p>Lihat dan pantau data siswa yang menjadi responden survei.</p>
    <a href="{{ url('/admin/responden') }}">Kelola Responden →</a>
</div>

<div class="card">
    <div class="card-icon">📊</div>
    <h3>Monitoring Survei</h3>
    <p>Pantau perkembangan pengisian dan status survei sekolah.</p>
    <a href="{{ url('/admin/monitoring') }}">Monitoring Survei →</a>
</div>

    <div class="card">
        <div class="card-icon">▥</div>
        <h3>Statistik</h3>
        <p>Lihat statistik dan ringkasan sistem survei sekolah.</p>
        <a href="{{ route('admin.statistik') }}">Lihat Statistik →</a>
    </div>

    <div class="card">
        <div class="card-icon">♻</div>
        <h3>Pemulihan Data</h3>
        <p>Lihat dan pulihkan data survei yang telah dihapus.</p>
        <a href="{{ route('surveys.trash') }}">Pulihkan Data →</a>
    </div>

    <div class="card">
        <div class="card-icon">♟</div>
        <h3>Manajemen Pengguna</h3>
        <p>Tambah, edit, hapus, dan atur akun pengguna sistem.</p>
        <a href="{{ route('admin.users.index') }}">Kelola Pengguna →</a>
    </div>

    <div class="card">
        <div class="card-icon">♙</div>
        <h3>Data Siswa</h3>
        <p>Lihat dan kelola seluruh akun siswa SMAKNIS.</p>
        <a href="{{ url('/admin/users?role=murid') }}">Kelola Data Siswa →</a>
    </div>

    <div class="card">
        <div class="card-icon">🏫</div>
        <h3>Kelas & Jurusan</h3>
        <p>Kelola data kelas dan jurusan siswa sekolah.</p>
        <a href="{{ route('admin.kelas-jurusan') }}">Kelola Kelas & Jurusan →</a>
    </div>

    <div class="card">
        <div class="card-icon">♟</div>
        <h3>Data Guru</h3>
        <p>Lihat dan kelola seluruh akun guru SMAKNIS.</p>
        <a href="{{ url('/admin/users?role=guru') }}">Kelola Data Guru →</a>
    </div>

    <div class="card">
        <div class="card-icon">▤</div>
        <h3>Data Survei</h3>
        <p>Buat, edit, hapus, dan atur publikasi survei.</p>
        <a href="{{ route('surveys.index', ['menu' => 'data']) }}">Kelola Survei →</a>
    </div>

    <div class="card">
        <div class="card-icon">▦</div>
        <h3>Kategori Survei</h3>
        <p>Atur kategori untuk mengelompokkan survei sekolah.</p>
        <a href="{{ route('admin.kategori-survei') }}">Kelola Kategori →</a>
    </div>

    <div class="card">
        <div class="card-icon">☷</div>
        <h3>Kelola Soal</h3>
        <p>Kelola pertanyaan dan pilihan jawaban setiap survei.</p>
        <a href="{{ route('surveys.index', ['menu' => 'questions']) }}">Kelola Soal →</a>
    </div>

    <div class="card">
        <div class="card-icon">▥</div>
        <h3>Hasil Survei</h3>
        <p>Lihat hasil dan tanggapan dari seluruh responden.</p>
        <a href="{{ route('surveys.index', ['menu' => 'results']) }}">Lihat Hasil →</a>
    </div>

    <div class="card">
        <div class="card-icon">▧</div>
        <h3>Laporan</h3>
        <p>Lihat rekapitulasi survei dan laporan sekolah.</p>
        <a href="{{ route('admin.reports.index') }}">Lihat Laporan →</a>
    </div>

    <div class="card">
        <div class="card-icon">◷</div>
        <h3>Log Aktivitas</h3>
        <p>Pantau riwayat aktivitas dan perubahan data pengguna.</p>
        <a href="{{ route('admin.activity-logs.index') }}">Lihat Log Aktivitas →</a>
    </div>

    <div class="card">
        <div class="card-icon">💬</div>
        <h3>Saran & Sarana</h3>
        <p>Lihat dan tangani masukan dari siswa sekolah.</p>
        <a href="{{ route('admin.saran-sarana.index') }}">Kelola Masukan →</a>
    </div>

    <div class="card">
        <div class="card-icon">⚠</div>
        <h3>Pelanggaran Siswa</h3>
        <p>Lihat dan kelola data pelanggaran siswa.</p>
        <a href="{{ url('/admin/pelanggaran') }}">Kelola Pelanggaran →</a>
    </div>

</section>


    <footer class="footer">
        &copy; {{ date('Y') }} Survei SMAKNIS. Sistem Informasi Survei Sekolah.
    </footer>

</main>

</body>
</html>