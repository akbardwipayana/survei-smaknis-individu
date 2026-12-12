<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Survei SMAKNIS</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 28px 30px 48px 30px;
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
            background: #102b50;
            color: #ffffff;
            padding: 17px 19px;
            border-bottom: 4px solid #3b82f6;
        }

        .header-table,
        .info-table,
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            vertical-align: middle;
        }

        .logo-cell {
            width: 65px;
        }

        .logo {
            width: 53px;
            height: 53px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0 0 4px;
            color: #ffffff;
        }

        .header p {
            margin: 0;
            color: #dbeafe;
            font-size: 9px;
        }

        .document-label {
            text-align: right;
            color: #bfdbfe;
            font-size: 8px;
            font-weight: bold;
        }

        .info {
            margin-top: 15px;
            padding: 11px 13px;
            background: #f1f5f9;
            border-left: 3px solid #2563eb;
        }

        .info-title {
            color: #102b50;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .info-table td {
            padding: 3px 5px 3px 0;
            border: none;
            vertical-align: top;
        }

        .info-label {
            width: 110px;
            color: #64748b;
        }

        .info-value {
            color: #1e293b;
            font-weight: bold;
        }

        h2 {
            color: #102b50;
            font-size: 12px;
            margin: 20px 0 9px;
            padding-bottom: 6px;
            border-bottom: 1px solid #dbe3ee;
        }

        h3 {
            color: #102b50;
            font-size: 10px;
            margin: 0 0 7px;
        }

        .summary {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px 0;
            margin: 5px -7px 15px;
        }

        .summary td {
            width: 33.33%;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-top: 3px solid #2563eb;
            padding: 12px 8px;
            text-align: center;
        }

        .summary-label {
            color: #64748b;
            font-size: 8px;
            margin-bottom: 5px;
        }

        .summary-value {
            color: #102b50;
            font-size: 21px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data thead {
            display: table-header-group;
        }

        table.data th {
            background: #102b50;
            color: #ffffff;
            padding: 8px 6px;
            border: 1px solid #102b50;
            font-size: 8px;
            text-align: left;
        }

        table.data td {
            padding: 7px 6px;
            border: 1px solid #dbe3ee;
            font-size: 8px;
            vertical-align: top;
            word-wrap: break-word;
        }

        table.data tr:nth-child(even) {
            background: #f1f5f9;
        }

        .center {
            text-align: center;
        }

        .status {
            font-weight: bold;
        }

        .aktif {
            color: #15803d;
        }

        .nonaktif {
            color: #dc2626;
        }

        .selesai {
            color: #1d4ed8;
        }

        .question {
            border: 1px solid #dbe3ee;
            border-left: 3px solid #2563eb;
            padding: 12px;
            margin: 12px 0;
        }

        .question-meta {
            color: #64748b;
            font-size: 8px;
            margin: 7px 0 9px;
        }

        .question-title {
            color: #102b50;
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .answer-text {
            padding: 7px 4px;
            border-bottom: 1px solid #e2e8f0;
            line-height: 1.6;
            word-wrap: break-word;
        }

        .empty {
            text-align: center;
            padding: 18px;
            border: 1px dashed #94a3b8;
            color: #64748b;
            background: #f8fafc;
        }

        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            padding-top: 7px;
            border-top: 1px solid #cbd5e1;
            color: #64748b;
            font-size: 8px;
        }

        .footer-table td {
            border: none;
            padding: 0;
        }

        .footer-right {
            text-align: right;
        }

        .muted {
            color: #64748b;
        }
    </style>
</head>

<body>

@php
    $logoPath = public_path('images/logo-smaknis.png');

    $tanggalDokumen = $tanggalCetak instanceof \DateTimeInterface
        ? $tanggalCetak->format('d-m-Y H:i')
        : \Carbon\Carbon::parse($tanggalCetak)->format('d-m-Y H:i');
@endphp

<div class="header">
    <table class="header-table">
        <tr>
            @if(file_exists($logoPath))
                <td class="logo-cell">
                    <img src="{{ $logoPath }}" class="logo" alt="Logo SMAKNIS">
                </td>
            @endif

            <td>
                <h1>LAPORAN HASIL SURVEI</h1>
                <p>Sistem Informasi Survei Siswa SMAKNIS</p>
            </td>

            <td class="document-label">
                DOKUMEN RESMI<br>
                SMAKNIS
            </td>
        </tr>
    </table>
</div>

<div class="info">
    <div class="info-title">INFORMASI DOKUMEN</div>

    <table class="info-table">
        <tr>
            <td class="info-label">Tanggal Cetak</td>
            <td class="info-value">: {{ $tanggalDokumen }}</td>
        </tr>
        <tr>
            <td class="info-label">Filter Pencarian</td>
            <td>: {{ $filterCari ?: 'Semua judul' }}</td>
        </tr>
        <tr>
            <td class="info-label">Kategori</td>
            <td>: {{ $filterKategori ?: 'Semua kategori' }}</td>
        </tr>
        <tr>
            <td class="info-label">Status Survei</td>
            <td>: {{ $filterStatus ? strtoupper($filterStatus) : 'Semua status' }}</td>
        </tr>
    </table>
</div>

<h2>01. Ringkasan Laporan</h2>

<table class="summary">
    <tr>
        <td>
            <div class="summary-label">TOTAL SURVEI</div>
            <div class="summary-value">{{ $totalSurveys }}</div>
        </td>
        <td>
            <div class="summary-label">RESPONDEN UNIK</div>
            <div class="summary-value">{{ $totalResponden }}</div>
        </td>
        <td>
            <div class="summary-label">TOTAL JAWABAN</div>
            <div class="summary-value">{{ $totalJawaban }}</div>
        </td>
    </tr>
</table>

<h2>02. Rekapitulasi Seluruh Survei</h2>

@if($surveys->isEmpty())
    <div class="empty">
        Tidak ada data survei yang sesuai dengan filter.
    </div>
@else
    <table class="data">
        <thead>
            <tr>
                <th width="5%" class="center">No</th>
                <th width="29%">Judul Survei</th>
                <th width="19%">Kategori</th>
                <th width="12%" class="center">Status</th>
                <th width="12%" class="center">Pertanyaan</th>
                <th width="11%" class="center">Responden</th>
                <th width="12%" class="center">Jawaban</th>
            </tr>
        </thead>
        <tbody>
            @foreach($surveys as $survey)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $survey->judul }}</strong></td>
                    <td>{{ $survey->kategori ?: '-' }}</td>
                    <td class="center status {{ $survey->status }}">
                        {{ strtoupper($survey->status) }}
                    </td>
                    <td class="center">{{ $survey->questions_count }}</td>
                    <td class="center">{{ $survey->total_responden }}</td>
                    <td class="center">{{ $survey->total_jawaban }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<h2>03. Hasil Survei Berdasarkan Pertanyaan</h2>

@if($questionReports->isEmpty())
    <div class="empty">
        Belum ada pertanyaan untuk ditampilkan.
    </div>
@else
    @foreach($questionReports as $question)
        <div class="question">

            <h3>{{ $question->judul_survei }}</h3>

            <div class="question-title">
                {{ $question->teks }}
            </div>

            <div class="question-meta">
                Tipe:
                @switch($question->type)
                    @case('pg') Pilihan Ganda @break
                    @case('likert') Skala Penilaian @break
                    @case('yes_no') Ya/Tidak @break
                    @case('short_text') Isian Singkat @break
                    @case('essay') Isian Panjang @break
                    @default {{ $question->type }}
                @endswitch

                &nbsp; | &nbsp;
                Total jawaban: {{ $question->total_jawaban }}

                @if($question->type === 'likert')
                    &nbsp; | &nbsp;
                    Rata-rata nilai:
                    {{ $question->rata_rata !== null
                        ? number_format($question->rata_rata, 2) . ' / 5'
                        : 'Belum ada nilai' }}
                @endif
            </div>

            @if(in_array($question->type, ['pg', 'likert', 'yes_no']))

                @if($question->rekap_pilihan->isEmpty())
                    <div class="answer-text">Belum ada jawaban.</div>
                @else
                    <table class="data">
                        <thead>
                            <tr>
                                <th>Pilihan Jawaban</th>
                                <th width="20%" class="center">Jumlah</th>
                                <th width="20%" class="center">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($question->rekap_pilihan as $option)
                                <tr>
                                    <td>{{ $option->label ?? 'Pilihan tidak tersedia' }}</td>
                                    <td class="center">{{ $option->jumlah }}</td>
                                    <td class="center">{{ $option->persentase }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            @elseif(in_array($question->type, ['short_text', 'essay']))

                @if($question->jawaban_teks->isEmpty())
                    <div class="answer-text">Belum ada jawaban isian.</div>
                @else
                    @foreach($question->jawaban_teks as $answer)
                        <div class="answer-text">
                            {{ $answer->teks }}
                        </div>
                    @endforeach

                    @if($question->total_jawaban > 100)
                        <div class="question-meta">
                            Maksimal 100 jawaban terbaru ditampilkan.
                        </div>
                    @endif
                @endif

            @endif

        </div>
    @endforeach
@endif

<div class="footer">
    <table class="footer-table">
        <tr>
            <td>
                <strong>SMAKNIS</strong> · Sistem Informasi Survei Siswa
            </td>
            <td class="footer-right">
                Dokumen laporan · Halaman
                <script type="text/php">
                    if (isset($pdf)) {
                        $font = $fontMetrics->get_font("DejaVu Sans", "normal");
                        $pdf->page_text(
                            755,
                            570,
                            "{PAGE_NUM} / {PAGE_COUNT}",
                            $font,
                            8,
                            array(100, 116, 139)
                        );
                    }
                </script>
            </td>
        </tr>
    </table>
</div>

</body>
</html>