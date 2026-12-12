
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Monitoring Survei</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 15px;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eaf1fb;
            color: #1e3a8a;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>LAPORAN MONITORING SURVEI SMAKNIS</h2>
    <p class="subtitle">Rekapitulasi partisipasi siswa pada survei aktif</p>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}<br>
        <strong>Total Siswa:</strong> {{ $totalSiswa }}<br>
        <strong>Pencarian:</strong> {{ $filterCari ?: 'Semua' }}<br>
        <strong>Kategori:</strong> {{ $filterKategori ?: 'Semua Kategori' }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="center">No</th>
                <th width="35%">Nama Survei</th>
                <th width="20%">Kategori</th>
                <th width="15%" class="center">Sudah Mengisi</th>
                <th width="15%" class="center">Belum Mengisi</th>
                <th width="10%" class="center">Partisipasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($monitoringSurvei as $index => $survei)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $survei->judul }}</td>
                    <td>{{ $survei->kategori ?? '-' }}</td>
                    <td class="center">{{ $survei->jumlah_pengisi }}</td>
                    <td class="center">{{ $survei->belum_mengisi }}</td>
                    <td class="center">{{ $survei->persentase }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Tidak ada data monitoring survei.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Sistem Survei Siswa SMAKNIS
    </div>

</body>
</html>