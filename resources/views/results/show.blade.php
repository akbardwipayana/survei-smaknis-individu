<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Survei - SMAKNIS</title>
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
        }

        .main {
            margin-left: 260px;
            padding: 35px 38px;
            max-width: 1600px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #0f172a;
            margin-bottom: 7px;
        }

        .topbar p,
        .section-description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            padding: 12px 18px;
            border-radius: 9px;
            border: none;
            cursor: pointer;
        }

        .button:hover {
            background: #1d4ed8;
        }

        .button-print {
            background: #0f766e;
        }

        .button-print:hover {
            background: #115e59;
        }

        .content,
        .section {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            box-shadow: 0 3px 12px #00000008;
        }

        .content {
            padding: 25px;
        }

        .section {
            padding: 25px;
            margin-top: 22px;
        }

        .section h2 {
            font-size: 19px;
            color: #0f172a;
            margin-bottom: 9px;
        }

        .section-description {
            margin-bottom: 20px;
        }

        .survey-banner {
            background: linear-gradient(120deg, #172554, #1d4ed8, #3b82f6);
            color: white;
            padding: 28px;
            border-radius: 13px;
            margin: 22px 0;
        }

        .survey-banner h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .survey-banner p {
            color: #dbeafe;
            font-size: 14px;
            line-height: 1.7;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border: 1px solid #e2e8f0;
            border-top: 4px solid #2563eb;
            border-radius: 12px;
        }

        .summary-card:nth-child(2) {
            border-top-color: #16a34a;
        }

        .summary-card:nth-child(3) {
            border-top-color: #9333ea;
        }

        .summary-card p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            color: #1e3a8a;
            font-size: 30px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th {
            background: #dbeafe;
            color: #1e3a8a;
            text-align: left;
            font-size: 13px;
        }

        th,
        td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            line-height: 1.6;
            vertical-align: top;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .type-label {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
        }

        .percentage {
            color: #2563eb;
            font-weight: bold;
        }

        .average {
            color: #15803d;
            font-weight: bold;
        }

        .empty {
            background: #f1f5f9;
            color: #64748b;
            padding: 17px;
            border-radius: 8px;
            font-size: 14px;
        }

        .answer-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 12px;
        }

        .answer-card strong {
            display: block;
            color: #1e3a8a;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .answer-card p {
            color: #334155;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            padding: 25px;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 18px 13px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .content,
            .section {
                padding: 17px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .survey-banner {
                padding: 21px;
            }
        }

        @media print {
            .sidebar,
            .button,
            .back-link {
                display: none !important;
            }

            .main {
                margin: 0;
                padding: 10px;
                max-width: 100%;
            }

            body {
                background: white;
            }

            .content,
            .section,
            .summary-card {
                box-shadow: none;
                break-inside: avoid;
            }
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .content,
        html[data-guru-theme="dark"] .section,
        html[data-guru-theme="dark"] .summary-card,
        html[data-guru-theme="dark"] .answer-card {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .topbar h1,
        html[data-guru-theme="dark"] .section h2 {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .topbar p,
        html[data-guru-theme="dark"] .summary-card p,
        html[data-guru-theme="dark"] .section-description {
            color: #a8b5c8;
        }

        html[data-guru-theme="dark"] .summary-card h2 {
            color: #60a5fa;
        }

        html[data-guru-theme="dark"] th {
            background: #1d4ed8;
            color: white;
        }

        html[data-guru-theme="dark"] td {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] tr:hover td {
            background: #334155;
        }

        html[data-guru-theme="dark"] .empty {
            background: #263449;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .type-label {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .answer-card strong {
            color: #93c5fd;
        }

        html[data-guru-theme="dark"] .answer-card p {
            color: #e2e8f0;
        }

        /* SLIDE GRAFIK BATANG */
.chart-slide {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 22px;
    margin-top: 20px;
}

.chart-slide h3 {
    color: #1e3a8a;
    font-size: 17px;
    margin-bottom: 20px;
}

.chart-container {
    position: relative;
    width: 100%;
    height: 350px;
}

.chart-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 20px;
    gap: 12px;
}

.chart-navigation button {
    border: none;
    background: #2563eb;
    color: white;
    padding: 11px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

.chart-navigation button:disabled {
    background: #94a3b8;
    cursor: not-allowed;
}

.slide-indicator {
    font-size: 14px;
    font-weight: bold;
    color: #1e40af;
}

html[data-guru-theme="dark"] .chart-slide {
    background: #1e293b;
    border-color: #334155;
}

html[data-guru-theme="dark"] .chart-slide h3 {
    color: #93c5fd;
}

    </style>
</head>

<body>

@php
    $totalResponden = $totalResponden ?? 0;
    $totalJawaban = $totalJawaban ?? 0;
    $totalPertanyaan = $totalPertanyaan ?? 0;
    $counts = $counts ?? collect();
    $avgLikert = $avgLikert ?? collect();
    $essays = $essays ?? collect();
    $hasilKategori = $hasilKategori ?? collect();
@endphp

@include('layouts.sidebar', ['active' => 'results'])

<main class="main">

    <header class="topbar">
        <div>
            <h1>Hasil Survei</h1>
            <p>Rekapitulasi dan analisis hasil pengisian survei sekolah.</p>
        </div>

        <div class="actions">
            <button class="button button-print" onclick="window.print()">
                Cetak Laporan
            </button>
        </div>
    </header>

    <div class="content">

        <a href="{{ route('surveys.index', ['menu' => 'results']) }}" class="button back-link">
            ← Kembali ke Hasil Survei
        </a>

        <section class="survey-banner">
            <h2>{{ $survey->judul }}</h2>
            <p>{{ $survey->deskripsi }}</p>
            <p style="margin-top:10px;">
                Kategori: {{ $survey->kategori ?? 'Belum dikategorikan' }}
            </p>
        </section>

        <section class="summary">
            <div class="summary-card">
                <p>Total Responden</p>
                <h2>{{ $totalResponden }}</h2>
            </div>

            <div class="summary-card">
                <p>Total Jawaban</p>
                <h2>{{ $totalJawaban }}</h2>
            </div>

            <div class="summary-card">
                <p>Total Pertanyaan</p>
                <h2>{{ $totalPertanyaan }}</h2>
            </div>
        </section>

        {{-- HASIL JAWABAN DAN PERSENTASE --}}
        <section class="section">
            <h2>01. Hasil Jawaban dan Persentase</h2>
            <p class="section-description">
                Jumlah dan persentase pilihan jawaban siswa pada setiap pertanyaan.
            </p>

            @if ($counts->isEmpty())
                <div class="empty">Belum ada data jawaban pilihan.</div>
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Pertanyaan</th>
                                <th>Jenis Pertanyaan</th>
                                <th>Pilihan Jawaban</th>
                                <th>Jumlah</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($counts as $count)
                                <tr>
                                    <td>{{ $count->pertanyaan }}</td>
                                    <td>
                                        @switch($count->tipe)
                                            @case('pg')
                                                <span class="type-label">Pilihan Ganda</span>
                                                @break
                                            @case('likert')
                                                <span class="type-label">Skala Penilaian</span>
                                                @break
                                            @case('yes_no')
                                                <span class="type-label">Ya / Tidak</span>
                                                @break
                                            @default
                                                <span class="type-label">{{ $count->tipe }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $count->pilihan ?? '-' }}</td>
                                    <td>{{ $count->jumlah }}</td>
                                    <td class="percentage">
                                        {{ number_format((float) ($count->persentase ?? 0), 2) }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- GRAFIK BATANG DENGAN SLIDE --}}
@php
    $chartSlides = $counts->groupBy('pertanyaan')->map(function ($items, $pertanyaan) {
        return [
            'judul' => $pertanyaan,
            'labels' => $items->map(function ($item) {
                return $item->pilihan ?? 'Tanpa pilihan';
            })->values(),
            'data' => $items->map(function ($item) {
                return (int) $item->jumlah;
            })->values(),
        ];
    })->values();
@endphp

<section class="section">
    <h2>Grafik Batang Hasil Survei</h2>

    <p class="section-description">
        Grafik hasil jawaban siswa berdasarkan setiap pertanyaan.
        Gunakan tombol untuk berpindah slide.
    </p>

    @if ($chartSlides->isEmpty())
        <div class="empty">
            Belum ada data untuk ditampilkan pada grafik.
        </div>
    @else
        <div class="chart-slide">

            <h3 id="chartTitle"></h3>

            <div class="chart-container">
                <canvas id="surveyBarChart"></canvas>
            </div>

            <div class="chart-navigation">

                <button id="previousSlide" onclick="changeSlide(-1)">
                    ← Sebelumnya
                </button>

                <span class="slide-indicator" id="slideIndicator">
                    1 / {{ $chartSlides->count() }}
                </span>

                <button id="nextSlide" onclick="changeSlide(1)">
                    Selanjutnya →
                </button>

            </div>

        </div>
    @endif
</section>

        {{-- RATA-RATA NILAI --}}
        <section class="section">
            <h2>02. Rata-rata Nilai Skala Penilaian</h2>
            <p class="section-description">
                Nilai rata-rata dari jawaban Skala Penilaian siswa.
            </p>

            @if ($avgLikert->isEmpty())
                <div class="empty">Belum ada jawaban Skala Penilaian.</div>
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Pertanyaan</th>
                                <th>Rata-rata Nilai</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($avgLikert as $avg)
                                <tr>
                                    <td>{{ $avg->pertanyaan }}</td>
                                    <td class="average">
                                        {{ number_format((float) $avg->rata_rata, 2) }} / 5
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- HASIL KATEGORI --}}
        <section class="section">
            <h2>03. Hasil Berdasarkan Kategori</h2>
            <p class="section-description">
                Rekap jumlah survei, pengisian, dan siswa berdasarkan kategori survei.
            </p>

            @if ($hasilKategori->isEmpty())
                <div class="empty">Belum ada data kategori survei.</div>
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Jumlah Survei</th>
                                <th>Jumlah Pengisian</th>
                                <th>Jumlah Siswa</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($hasilKategori as $kategori)
                                <tr>
                                    <td>{{ $kategori->kategori ?? 'Tanpa kategori' }}</td>
                                    <td>{{ $kategori->jumlah_survei }}</td>
                                    <td>{{ $kategori->jumlah_pengisian }}</td>
                                    <td>{{ $kategori->jumlah_siswa }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- JAWABAN SINGKAT --}}
        <section class="section">
            <h2>04. Jawaban Isian Singkat</h2>
            <p class="section-description">
                Daftar jawaban singkat yang diberikan oleh siswa.
            </p>

            @php
                $shortAnswers = $essays->where('tipe', 'short_text');
            @endphp

            @if ($shortAnswers->isEmpty())
                <div class="empty">Belum ada jawaban Isian Singkat.</div>
            @else
                @foreach ($shortAnswers as $answer)
                    <div class="answer-card">
                        <strong>{{ $answer->pertanyaan }}</strong>
                        <p>{{ $answer->jawaban }}</p>
                    </div>
                @endforeach
            @endif
        </section>

        {{-- JAWABAN ESSAY --}}
        <section class="section">
            <h2>05. Jawaban Isian Panjang (Essay)</h2>
            <p class="section-description">
                Daftar jawaban panjang yang diberikan oleh siswa.
            </p>

            @php
                $essayAnswers = $essays->where('tipe', 'essay');
            @endphp

            @if ($essayAnswers->isEmpty())
                <div class="empty">Belum ada jawaban Essay.</div>
            @else
                @foreach ($essayAnswers as $answer)
                    <div class="answer-card">
                        <strong>{{ $answer->pertanyaan }}</strong>
                        <p>{{ $answer->jawaban }}</p>
                    </div>
                @endforeach
            @endif
        </section>

    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} Survei SMAKNIS. Sistem Informasi Survei Sekolah.
    </footer>

</main>

<script>
    const chartSlides = @json($chartSlides);

    let currentSlide = 0;
    let surveyChart = null;

    const colors = [
        '#2563eb',
        '#16a34a',
        '#f59e0b',
        '#9333ea',
        '#ec4899',
        '#06b6d4',
        '#ef4444'
    ];

    function renderSlide() {

        if (!chartSlides.length) return;

        const slide = chartSlides[currentSlide];

        document.getElementById('chartTitle').textContent =
            slide.judul;

        document.getElementById('slideIndicator').textContent =
            (currentSlide + 1) + ' / ' + chartSlides.length;

        document.getElementById('previousSlide').disabled =
            currentSlide === 0;

        document.getElementById('nextSlide').disabled =
            currentSlide === chartSlides.length - 1;

        const ctx = document
            .getElementById('surveyBarChart')
            .getContext('2d');

        if (surveyChart) {
            surveyChart.destroy();
        }

        surveyChart = new Chart(ctx, {

            type: 'bar',

            data: {
                labels: slide.labels,

                datasets: [{
                    label: 'Jumlah Jawaban Siswa',

                    data: slide.data,

                    backgroundColor: slide.labels.map(
                        (_, index) => colors[index % colors.length]
                    ),

                    borderRadius: 7,

                    borderSkipped: false,

                    maxBarThickness: 65
                }]
            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                animation: {
                    duration: 700
                },

                plugins: {
                    legend: {
                        display: true
                    }
                },

                scales: {

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        },

                        title: {
                            display: true,
                            text: 'Jumlah Siswa'
                        }
                    },

                    x: {
                        title: {
                            display: true,
                            text: 'Pilihan Jawaban'
                        }
                    }
                }
            }
        });
    }

    function changeSlide(direction) {

        const next = currentSlide + direction;

        if (next < 0 || next >= chartSlides.length) {
            return;
        }

        currentSlide = next;

        renderSlide();
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderSlide();
    });
</script>

</body>
</html>