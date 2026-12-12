<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statistik Admin - SMAKNIS</title>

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

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 9px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .section {
            background: #ffffff;
            padding: 26px;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .04);
            margin-bottom: 24px;
            transition: .2s ease;
        }

        .section h2 {
            font-size: 19px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 9px;
        }

        .description {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 24px;
            line-height: 1.7;
        }

        .chart-container {
            height: 390px;
            position: relative;
            width: 100%;
        }

        .chart-container.doughnut-container {
            height: 390px;
            max-width: 650px;
            margin: 0 auto;
        }

        .chart-empty {
            display: none;
            min-height: 250px;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            color: #94a3b8;
            text-align: center;
            font-size: 14px;
        }

        .chart-empty .empty-icon {
            font-size: 36px;
        }

        .slide-navigation {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .slide-button {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 12px 19px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .slide-button:hover:not(:disabled) {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(37, 99, 235, .2);
        }

        .slide-button:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .slide-info {
            text-align: center;
            color: #2563eb;
            font-size: 14px;
            font-weight: 700;
        }

        .slide-info small {
            display: block;
            margin-top: 6px;
            color: #64748b;
            font-size: 12px;
            font-weight: 400;
        }

        .slide-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 17px;
        }

        .slide-dot {
            width: 9px;
            height: 9px;
            background: #cbd5e1;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            transition: .25s ease;
        }

        .slide-dot.active {
            background: #2563eb;
            width: 25px;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            min-width: 550px;
        }

        th, td {
            padding: 15px 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            color: #334155;
            line-height: 1.5;
        }

        tbody tr {
            transition: background .2s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .percentage {
            font-weight: 700;
            color: #2563eb;
            white-space: nowrap;
        }

        .average {
            font-weight: 700;
            color: #16a34a;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 28px;
        }

        /* DARK MODE */

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .header h1 {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .header p,
        html[data-guru-theme="dark"] .description {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .section {
            background: #1e293b;
            border-color: #334155;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .12);
        }

        html[data-guru-theme="dark"] .section h2,
        html[data-guru-theme="dark"] td {
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] th {
            background: #26364d;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] td,
        html[data-guru-theme="dark"] th,
        html[data-guru-theme="dark"] .slide-navigation {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] tbody tr:hover {
            background: #26364d;
        }

        html[data-guru-theme="dark"] .slide-info {
            color: #93c5fd;
        }

        html[data-guru-theme="dark"] .slide-info small {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .slide-dot {
            background: #475569;
        }

        html[data-guru-theme="dark"] .slide-dot.active {
            background: #3b82f6;
        }

        html[data-guru-theme="dark"] .empty {
            color: #94a3b8;
        }

        @media (max-width: 900px) {
            .main {
                padding: 25px 22px;
            }

            .chart-container {
                height: 350px;
            }
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .header h1 {
                font-size: 23px;
            }

            .section {
                padding: 18px 15px;
                border-radius: 14px;
            }

            .chart-container {
                height: 320px;
            }

            .chart-container.doughnut-container {
                height: 320px;
            }

            .slide-button {
                padding: 10px 12px;
                font-size: 12px;
            }

            .slide-navigation {
                gap: 8px;
            }

            .slide-info {
                font-size: 12px;
            }

            .slide-info small {
                font-size: 10px;
            }
        }

        @media print {
            .slide-navigation,
            .slide-dots {
                display: none;
            }

            .main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'statistik'])

<main class="main">

    <header class="header">
        <h1>Statistik Hasil Survei</h1>
        <p>Visualisasi dan perhitungan hasil jawaban survei siswa SMAKNIS.</p>
    </header>

    <!-- 1. GRAFIK BATANG -->
    <section class="section">
        <h2>1. Grafik Batang</h2>

        <p class="description">
            Jumlah jawaban pilihan siswa pada setiap survei.
            Nomor survei ditampilkan di sebelah kiri grafik.
            Maksimal 5 survei ditampilkan dalam setiap slide.
        </p>

        <div class="chart-container" id="barChartContainer">
            <canvas id="grafikBatang"></canvas>
        </div>

        <div class="chart-empty" id="barChartEmpty">
            <span class="empty-icon">📊</span>
            <strong>Belum ada data grafik</strong>
            <span>Data akan muncul setelah siswa mengisi survei.</span>
        </div>

        <div class="slide-navigation">
            <button type="button" class="slide-button"
                id="previousSlide" onclick="changeSlide(-1)">
                ← Sebelumnya
            </button>

            <div class="slide-info">
                <span id="slideNumber">Slide 1 dari 1</span>
                <small id="slideRange">Belum ada data survei</small>
            </div>

            <button type="button" class="slide-button"
                id="nextSlide" onclick="changeSlide(1)">
                Selanjutnya →
            </button>
        </div>

        <div class="slide-dots" id="slideDots"></div>
    </section>

    <!-- 2. GRAFIK LINGKARAN -->
    <section class="section">
        <h2>2. Grafik Lingkaran</h2>

        <p class="description">
            Perbandingan jumlah jawaban siswa pada setiap survei.
            Nomor survei menggunakan kode yang sama dengan grafik batang.
        </p>

        <div class="chart-container doughnut-container" id="doughnutContainer">
            <canvas id="grafikLingkaran"></canvas>
        </div>

        <div class="chart-empty" id="doughnutEmpty">
            <span class="empty-icon">🥧</span>
            <strong>Belum ada data grafik</strong>
            <span>Data akan muncul setelah siswa mengisi survei.</span>
        </div>
    </section>

    <!-- 3. PERSENTASE -->
    <section class="section">
        <h2>3. Persentase</h2>

        <p class="description">
            Persentase pilihan jawaban berdasarkan jumlah jawaban
            pada pertanyaan yang sama.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Survei</th>
                        <th>Pertanyaan</th>
                        <th>Pilihan Jawaban</th>
                        <th>Jumlah</th>
                        <th>Persentase</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($persentaseJawaban as $item)
                        <tr>
                            <td>{{ $item->nama_survei }}</td>
                            <td>{{ $item->pertanyaan }}</td>
                            <td>{{ $item->pilihan }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td class="percentage">
                                {{ number_format($item->persentase, 2, ',', '.') }}%
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data jawaban pilihan siswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- 4. NILAI RATA-RATA -->
    <section class="section">
        <h2>4. Nilai Rata-Rata</h2>

        <p class="description">
            Rata-rata nilai jawaban siswa untuk setiap pertanyaan skala Likert.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Survei</th>
                        <th>Pertanyaan</th>
                        <th>Nilai Rata-Rata</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($nilaiRataRata as $item)
                        <tr>
                            <td>{{ $item->nama_survei }}</td>
                            <td>{{ $item->pertanyaan }}</td>
                            <td class="average">
                                {{ number_format($item->rata_rata, 2, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty">
                                Belum ada data nilai Likert untuk dihitung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        console.error('Chart.js gagal dimuat.');
        return;
    }

    Chart.defaults.font.family = 'Arial, sans-serif';
    Chart.defaults.color = '#64748b';

    // DATA GRAFIK DARI DATABASE
    const idGrafikBatang = @json($grafikBatang->pluck('id')->values());
const namaGrafikBatang = @json($grafikBatang->pluck('label')->values());
const jumlahGrafikBatang = @json($grafikBatang->pluck('jumlah')->values());

const dataGrafik = namaGrafikBatang.map((nama, index) => ({
    kode: Number(idGrafikBatang[index]),
    nama: nama,
    jumlah: Number(jumlahGrafikBatang[index]) || 0
}));

    // MAKSIMAL 5 SURVEI SETIAP SLIDE
    const dataPerSlide = 5;
    const totalSlide = Math.ceil(dataGrafik.length / dataPerSlide);

    let currentSlide = 0;
    let chartBatang = null;
    let chartLingkaran = null;

    const warna = [
        '#2563eb',
        '#16a34a',
        '#f59e0b',
        '#9333ea',
        '#ec4899',
        '#0891b2',
        '#ef4444',
        '#84cc16',
        '#6366f1',
        '#d946ef'
    ];

    function isDarkMode() {
        return document.documentElement.getAttribute('data-guru-theme') === 'dark';
    }

    function warnaTeks() {
        return isDarkMode() ? '#cbd5e1' : '#64748b';
    }

    function warnaGaris() {
        return isDarkMode()
            ? 'rgba(148, 163, 184, 0.12)'
            : 'rgba(148, 163, 184, 0.20)';
    }

    // GRADASI WARNA GRAFIK BATANG
    function buatGradasi(chart) {
        const area = chart.chartArea;

        if (!area) {
            return '#2563eb';
        }

        const gradient = chart.ctx.createLinearGradient(
            area.left,
            0,
            area.right,
            0
        );

        gradient.addColorStop(0, '#2563eb');
        gradient.addColorStop(1, '#60a5fa');

        return gradient;
    }

    // GRAFIK BATANG
    function renderGrafikBatang() {

        const mulai = currentSlide * dataPerSlide;

        const dataSlide = dataGrafik.slice(
            mulai,
            mulai + dataPerSlide
        );

        const nomor = dataSlide.map(item => String(item.kode));
        const jumlah = dataSlide.map(item => item.jumlah);
        const nama = dataSlide.map(item => item.nama);

        const slideNumber = document.getElementById('slideNumber');
        const slideRange = document.getElementById('slideRange');
        const previousButton = document.getElementById('previousSlide');
        const nextButton = document.getElementById('nextSlide');
        const dots = document.getElementById('slideDots');

        slideNumber.textContent =
            `Slide ${currentSlide + 1} dari ${Math.max(totalSlide, 1)}`;

        slideRange.textContent = dataSlide.length > 0
            ? `Nomor survei ${dataSlide[0].kode} - ${dataSlide[dataSlide.length - 1].kode}`
            : 'Belum ada data survei';

        previousButton.disabled =
            currentSlide === 0 || totalSlide === 0;

        nextButton.disabled =
            currentSlide >= totalSlide - 1 || totalSlide === 0;

        // TITIK NAVIGASI SLIDE
        dots.innerHTML = '';

        for (let i = 0; i < totalSlide; i++) {
            const dot = document.createElement('button');

            dot.type = 'button';
            dot.className = 'slide-dot' +
                (i === currentSlide ? ' active' : '');

            dot.setAttribute('aria-label', `Buka slide ${i + 1}`);

            dot.addEventListener('click', function () {
                currentSlide = i;
                renderGrafikBatang();
            });

            dots.appendChild(dot);
        }

        const chartContainer = document.getElementById('barChartContainer');
        const emptyContainer = document.getElementById('barChartEmpty');

        if (chartBatang) {
            chartBatang.destroy();
            chartBatang = null;
        }

        if (dataSlide.length === 0) {
            chartContainer.style.display = 'none';
            emptyContainer.style.display = 'flex';
            return;
        }

        chartContainer.style.display = 'block';
        emptyContainer.style.display = 'none';

        chartBatang = new Chart(
            document.getElementById('grafikBatang'),
            {
                type: 'bar',

                data: {
                    labels: nomor,

                    datasets: [{
                        label: 'Jumlah Jawaban',
                        data: jumlah,

                        backgroundColor: function(context) {
                            return buatGradasi(context.chart);
                        },

                        borderRadius: 12,
                        borderSkipped: false,
                        barThickness: 32,
                        maxBarThickness: 42,
                        categoryPercentage: 0.72
                    }]
                },

                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,

                    animation: {
                        duration: 850,
                        easing: 'easeOutQuart'
                    },

                    interaction: {
                        intersect: false,
                        mode: 'nearest'
                    },

                    layout: {
                        padding: {
                            top: 8,
                            right: 18,
                            bottom: 5,
                            left: 5
                        }
                    },

                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',

                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 18,
                                color: warnaTeks(),
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            }
                        },

                        tooltip: {
                            backgroundColor: isDarkMode()
                                ? '#0f172a'
                                : '#1e293b',

                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            padding: 13,
                            cornerRadius: 10,
                            displayColors: false,

                            callbacks: {
                                title: function(items) {
                                    const index = items[0].dataIndex;
                                    return 'Nomor Survei ' + nomor[index];
                                },

                                afterTitle: function(items) {
                                    const index = items[0].dataIndex;
                                    return nama[index];
                                },

                                label: function(context) {
                                    return 'Jumlah Jawaban: ' + context.raw;
                                }
                            }
                        }
                    },

                    scales: {
                        x: {
                            beginAtZero: true,

                            ticks: {
                                precision: 0,
                                stepSize: 1,
                                color: warnaTeks(),
                                padding: 10
                            },

                            grid: {
                                color: warnaGaris(),
                                drawBorder: false
                            },

                            border: {
                                display: false
                            },

                            title: {
                                display: true,
                                text: 'Jumlah Jawaban',
                                color: warnaTeks(),
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            }
                        },

                        y: {
                            ticks: {
                                autoSkip: false,
                                color: warnaTeks(),
                                padding: 12,

                                font: {
                                    size: 13,
                                    weight: 'bold'
                                }
                            },

                            grid: {
                                display: false
                            },

                            border: {
                                display: false
                            },

                            title: {
                                display: true,
                                text: 'Nomor Survei',
                                color: warnaTeks(),
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            }
        );
    }

    // PINDAH SLIDE
    window.changeSlide = function(direction) {

        const tujuan = currentSlide + direction;

        if (tujuan < 0 || tujuan >= totalSlide) {
            return;
        }

        currentSlide = tujuan;
        renderGrafikBatang();
    };

    renderGrafikBatang();

   
    // GRAFIK LINGKARAN MODERN
    function renderGrafikLingkaran() {

        const chartContainer = document.getElementById('doughnutContainer');
        const emptyContainer = document.getElementById('doughnutEmpty');

        if (chartLingkaran) {
            chartLingkaran.destroy();
            chartLingkaran = null;
        }

        if (dataGrafik.length === 0) {
            chartContainer.style.display = 'none';
            emptyContainer.style.display = 'flex';
            return;
        }

        chartContainer.style.display = 'block';
        emptyContainer.style.display = 'none';

        const totalJawaban = dataGrafik.reduce(
            (total, item) => total + item.jumlah, 0
        );

        const labels = dataGrafik.map(item => String(item.kode));
        const jumlah = dataGrafik.map(item => item.jumlah);

        const warnaGrafik = [
            '#2563eb',
            '#10b981',
            '#f59e0b',
            '#8b5cf6',
            '#ec4899',
            '#06b6d4',
            '#ef4444',
            '#84cc16',
            '#6366f1',
            '#d946ef'
        ];

        // TEKS DI TENGAH LINGKARAN
        const tengahGrafik = {
            id: 'tengahGrafik',

            afterDraw(chart) {
                const { ctx, chartArea } = chart;

                if (!chartArea) return;

                const tengahX = (chartArea.left + chartArea.right) / 2;
                const tengahY = (chartArea.top + chartArea.bottom) / 2;

                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';

                ctx.font = 'bold 30px Arial';
                ctx.fillStyle = isDarkMode() ? '#f8fafc' : '#0f172a';

                ctx.fillText(
                    totalJawaban.toLocaleString('id-ID'),
                    tengahX,
                    tengahY - 10
                );

                ctx.font = '12px Arial';
                ctx.fillStyle = isDarkMode() ? '#94a3b8' : '#64748b';

                ctx.fillText(
                    'Total Jawaban',
                    tengahX,
                    tengahY + 19
                );

                ctx.restore();
            }
        };

        chartLingkaran = new Chart(
            document.getElementById('grafikLingkaran'),
            {
                type: 'doughnut',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Jumlah Jawaban',
                        data: jumlah,

                        backgroundColor: dataGrafik.map(
                            (_, index) => warnaGrafik[index % warnaGrafik.length]
                        ),

                        borderColor: isDarkMode() ? '#1e293b' : '#ffffff',
                        borderWidth: 5,
                        borderRadius: 7,
                        hoverOffset: 17,
                        spacing: 3
                    }]
                },

                plugins: [tengahGrafik],

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',

                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 1200,
                        easing: 'easeOutQuart'
                    },

                    interaction: {
                        intersect: true,
                        mode: 'nearest'
                    },

                    layout: {
                        padding: 15
                    },

                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',

                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 9,
                                boxHeight: 9,
                                padding: 20,

                                color: warnaTeks(),

                                font: {
                                    size: 12,
                                    weight: 'bold'
                                },

                                generateLabels(chart) {
                                    const dataset = chart.data.datasets[0];

                                    return chart.data.labels.map((label, index) => ({
                                        text: `Survei ${label} • ${dataset.data[index].toLocaleString('id-ID')} jawaban`,
                                        fillStyle: dataset.backgroundColor[index],
                                        strokeStyle: dataset.borderColor,
                                        lineWidth: 1,
                                        hidden: false,
                                        index: index,
                                        pointStyle: 'circle'
                                    }));
                                }
                            }
                        },

                        tooltip: {
                            backgroundColor: isDarkMode()
                                ? '#0f172a'
                                : '#1e293b',

                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            padding: 15,
                            cornerRadius: 12,
                            displayColors: true,
                            boxPadding: 5,

                            callbacks: {
                                title(items) {
                                    const index = items[0].dataIndex;

                                    return 'Survei ' + dataGrafik[index].kode;
                                },

                                beforeBody(items) {
                                    const index = items[0].dataIndex;

                                    return dataGrafik[index].nama;
                                },

                                label(context) {
                                    const nilai = Number(context.raw) || 0;

                                    const persentase = totalJawaban > 0
                                        ? (nilai / totalJawaban * 100).toFixed(2)
                                        : '0.00';

                                    return [
                                        'Jumlah: ' + nilai.toLocaleString('id-ID') + ' jawaban',
                                        'Persentase: ' + persentase + '%'
                                    ];
                                }
                            }
                        }
                    }
                }
            }
        );
    }


    renderGrafikLingkaran();

});
</script>

</body>
</html>