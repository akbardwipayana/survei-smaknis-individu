<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Monitoring Survei SMAKNIS</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 30px 32px 45px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #26364b;
            font-size: 9px;
            line-height: 1.5;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 13px;
            margin-bottom: 20px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }

        .brand {
            color: #102b50;
            font-size: 19px;
            font-weight: bold;
        }

        .subtitle {
            color: #64748b;
            font-size: 8px;
            letter-spacing: 1px;
        }

        .document-label {
            text-align: right;
            color: #2563eb;
            font-size: 9px;
            font-weight: bold;
        }

        .title {
            color: #102b50;
            font-size: 19px;
            font-weight: bold;
            margin: 0 0 5px;
        }

        .description {
            color: #64748b;
            font-size: 9px;
            margin-bottom: 4px;
        }

        .date {
            color: #64748b;
            font-size: 8px;
            margin-bottom: 17px;
        }

        .summary-title {
            color: #102b50;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px 0;
            margin: 0 -7px 20px;
        }

        .summary-table td {
            width: 25%;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 12px;
            vertical-align: top;
        }

        .summary-label {
            color: #64748b;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .summary-value {
            color: #102b50;
            font-size: 17px;
            font-weight: bold;
            margin-top: 5px;
        }

        .summary-note {
            color: #64748b;
            font-size: 7px;
            margin-top: 3px;
        }

        .section-title {
            color: #102b50;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table th {
            background: #102b50;
            color: white;
            text-align: left;
            font-size: 8px;
            padding: 10px 8px;
            border: 1px solid #102b50;
        }

        .data-table td {
            border: 1px solid #dbe3ee;
            padding: 9px 8px;
            font-size: 8px;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) {
            background: #f1f5f9;
        }

        .center {
            text-align: center;
        }

        .progress {
            color: #2563eb;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 20px !important;
        }

        .filter-info {
            margin-top: 15px;
            padding: 9px 11px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 8px;
        }

        .footer {
            position: fixed;
            bottom: -27px;
            left: 0;
            right: 0;
            border-top: 1px solid #dbe3ee;
            padding-top: 7px;
            color: #64748b;
            font-size: 8px;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-table td {
            border: none;
            padding: 0;
        }

        .page-number {
            text-align: right;
        }
    </style>
</head>

<body>

    @php
        $logoPath = public_path('images/logo-smaknis.png');
        $totalPengisi = $surveys->sum('jumlah_pengisi');
        $totalBelumMengisi = $surveys->sum('belum_mengisi');
    @endphp

    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 70px;">
                    @if(file_exists($logoPath))
                        <img src="{{ $logoPath }}" class="logo">
                    @endif
                </td>

                <td>
                    <div class="brand">SMAKNIS</div>
                    <div class="subtitle">SISTEM INFORMASI SURVEI SISWA</div>
                </td>

                <td class="document-label">
                    DOKUMEN MONITORING<br>
                    DATA PARTISIPASI SISWA
                </td>
            </tr>
        </table>
    </div>

    <h1 class="title">Monitoring Pengisian Survei</h1>

    <div class="description">
        Ringkasan perkembangan pengisian survei siswa SMAKNIS.
    </div>

    <div class="date">
        Tanggal cetak:
        {{ $tanggalCetak->format('d-m-Y H:i') }}
    </div>

    <div class="summary-title">RINGKASAN MONITORING</div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Siswa</div>
                <div class="summary-value">{{ number_format($totalSiswa, 0, ',', '.') }}</div>
                <div class="summary-note">Seluruh siswa terdaftar</div>
            </td>

            <td>
                <div class="summary-label">Survei Ditampilkan</div>
                <div class="summary-value">{{ number_format($surveys->count(), 0, ',', '.') }}</div>
                <div class="summary-note">Sesuai filter monitoring</div>
            </td>

            <td>
                <div class="summary-label">Total Pengisian</div>
                <div class="summary-value">{{ number_format($totalPengisi, 0, ',', '.') }}</div>
                <div class="summary-note">Akumulasi pengisian survei</div>
            </td>

            <td>
                <div class="summary-label">Belum Mengisi</div>
                <div class="summary-value">{{ number_format($totalBelumMengisi, 0, ',', '.') }}</div>
                <div class="summary-note">Akumulasi per survei</div>
            </td>
        </tr>
    </table>

    <div class="section-title">DETAIL MONITORING SURVEI</div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="center">No.</th>
                <th width="32%">Nama Survei</th>
                <th width="18%">Kategori</th>
                <th width="15%" class="center">Sudah Mengisi</th>
                <th width="15%" class="center">Belum Mengisi</th>
                <th width="15%" class="center">Partisipasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($surveys as $index => $survey)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $survey->judul }}</td>
                    <td>{{ $survey->kategori ?: '-' }}</td>
                    <td class="center">
                        {{ number_format($survey->jumlah_pengisi, 0, ',', '.') }} siswa
                    </td>
                    <td class="center">
                        {{ number_format($survey->belum_mengisi, 0, ',', '.') }} siswa
                    </td>
                    <td class="center progress">
                        {{ number_format($survey->persentase, 1, ',', '.') }}%
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Tidak ada data monitoring yang sesuai dengan filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="filter-info">
        <strong>Informasi filter:</strong>
        Pencarian: {{ $filterCari ?: 'Semua survei' }}
        &nbsp; | &nbsp;
        Kategori: {{ $filterKategori ?: 'Semua kategori' }}
    </div>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>
                    SMAKNIS &copy; {{ now()->format('Y') }}
                    | Dokumen monitoring dibuat secara otomatis oleh sistem.
                </td>
                <td class="page-number">
                    Halaman <span class="page"></span>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>