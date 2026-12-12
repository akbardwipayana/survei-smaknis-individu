<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Periode Survei - SMAKNIS</title>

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

        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .page-header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .info-box {
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            color: #075985;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.6;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            color: #64748b;
            background: #f8fafc;
            font-size: 12px;
            text-transform: uppercase;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .green {
            background: #dcfce7;
            color: #166534;
        }

        .yellow {
            background: #fef3c7;
            color: #92400e;
        }

        .red {
            background: #fee2e2;
            color: #991b1b;
        }

        .gray {
            background: #e2e8f0;
            color: #475569;
        }

        .btn {
            display: inline-block;
            padding: 9px 13px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px 14px;
            }
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .page-header p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .table-card {
            background: #1e293b;
            box-shadow: none;
        }

        html[data-guru-theme="dark"] th {
            background: #334155;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] td {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .info-box {
            background: #172554;
            border-color: #1e40af;
            color: #bfdbfe;
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'periods'])

<main class="main-content">

    <div class="page-header">
        <h1>Pengaturan Periode Survei</h1>
        <p>Atur tanggal mulai dan tanggal berakhir pengisian setiap survei.</p>
    </div>

    <div class="info-box">
        <strong>Informasi:</strong>
        Periode survei menentukan kapan siswa dapat mengisi survei.
        Siswa hanya dapat mengisi survei jika statusnya aktif dan tanggal pengisian masih berada dalam periode yang ditentukan.
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Survei</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status Periode</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($surveys as $index => $survey)
                    @php
                        $today = now()->toDateString();
                        $mulai = $survey->tanggal_mulai
                            ? \Illuminate\Support\Carbon::parse($survey->tanggal_mulai)->toDateString()
                            : null;
                        $selesai = $survey->tanggal_selesai
                            ? \Illuminate\Support\Carbon::parse($survey->tanggal_selesai)->toDateString()
                            : null;

                        if ($survey->status !== 'aktif') {
                            $label = 'Nonaktif';
                            $class = 'gray';
                        } elseif (!$mulai && !$selesai) {
                            $label = 'Belum Diatur';
                            $class = 'gray';
                        } elseif ($mulai && $today < $mulai) {
                            $label = 'Belum Dimulai';
                            $class = 'yellow';
                        } elseif ($selesai && $today > $selesai) {
                            $label = 'Periode Berakhir';
                            $class = 'red';
                        } else {
                            $label = 'Sedang Berlangsung';
                            $class = 'green';
                        }
                    @endphp

                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $survey->judul }}</strong></td>
                        <td>
                            {{ $mulai ? \Illuminate\Support\Carbon::parse($mulai)->format('d-m-Y') : '-' }}
                        </td>
                        <td>
                            {{ $selesai ? \Illuminate\Support\Carbon::parse($selesai)->format('d-m-Y') : '-' }}
                        </td>
                        <td>
                            <span class="badge {{ $class }}">{{ $label }}</span>
                        </td>
                        <td>
                            <a href="{{ route('surveys.edit', $survey) }}" class="btn">
                                Atur Periode
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data survei.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>

</body>
</html>