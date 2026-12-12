<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Penilaian Siswa - SMAKNIS</title>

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
        .detail-page { padding: 28px; }
        .detail-container { max-width: 1250px; margin: auto; }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 22px;
            color: var(--primary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
        }

        .back-link:hover { color: var(--primary-dark); }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 31px;
            margin-bottom: 23px;
            border-radius: 21px;
            color: white;
            background: linear-gradient(120deg, #123d7a, #1d58b5 58%, #397df0);
            box-shadow: 0 14px 35px rgba(37, 99, 235, .15);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            right: -45px;
            top: -100px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 50%;
            box-shadow: 0 0 0 30px rgba(255,255,255,.035),
                        0 0 0 65px rgba(255,255,255,.025);
        }

        .hero-content { position: relative; z-index: 1; }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            margin-bottom: 16px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 30px;
            background: rgba(255,255,255,.13);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .hero h1 {
            margin: 0 0 9px;
            font-size: clamp(23px, 3vw, 29px);
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .hero p {
            margin: 0;
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert {
            border-radius: 12px;
            font-size: 13px;
        }

        .section-card {
            margin-bottom: 21px;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .025);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 21px 24px;
            border-bottom: 1px solid var(--border);
        }

        .heading-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: var(--soft-blue);
            font-size: 19px;
        }

        .section-heading h2 {
            margin: 0 0 4px;
            color: var(--text);
            font-size: 15px;
            font-weight: 800;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
        }

        .section-body { padding: 23px 24px; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .info-item {
            min-width: 0;
            padding: 16px;
            border: 1px solid #edf1f6;
            border-radius: 13px;
            background: #f8faff;
        }

        .info-label {
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .info-value {
            color: var(--text);
            font-size: 13px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .category-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 11px;
            border-radius: 30px;
            background: #e8f1ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 800;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .summary-card {
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #fbfdff;
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
        }

        .summary-icon {
            width: 33px;
            height: 33px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #e8f1ff;
            font-size: 15px;
        }

        .summary-value {
            color: var(--primary-dark);
            font-size: 25px;
            font-weight: 850;
            line-height: 1.2;
        }

        .summary-description {
            margin-top: 5px;
            color: #94a3b8;
            font-size: 10px;
        }

        .progress-track {
            height: 6px;
            margin-top: 13px;
            overflow: hidden;
            border-radius: 20px;
            background: #e8edf5;
        }

        .progress-fill {
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #2563eb, #60a5fa);
        }

        .question-card {
            padding: 21px;
            margin-bottom: 16px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: #fff;
            transition: .2s;
        }

        .question-card:last-child { margin-bottom: 0; }

        .question-card:hover {
            border-color: #c7d9f8;
            box-shadow: 0 7px 20px rgba(37, 99, 235, .05);
        }

        .question-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }

        .question-number {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border-radius: 8px;
            background: #eaf2ff;
            color: #1d4ed8;
            font-size: 10px;
            font-weight: 850;
            letter-spacing: .4px;
        }

        .grade-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 30px;
            background: #fff7e6;
            color: #b45309;
            font-size: 10px;
            font-weight: 800;
        }

        .grade-status.done {
            background: #e9f9ef;
            color: #15803d;
        }

        .question-text {
            margin-bottom: 17px;
            color: var(--text);
            font-size: 14px;
            font-weight: 750;
            line-height: 1.7;
        }

        .answer-label {
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 850;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .answer-box {
            padding: 16px;
            border: 1px solid #dceaff;
            border-left: 4px solid var(--primary);
            border-radius: 11px;
            background: #f4f8ff;
            color: #334155;
            font-size: 13px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .saved-score {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            padding: 9px 13px;
            border-radius: 10px;
            background: #e9f9ef;
            color: #15803d;
            font-size: 12px;
            font-weight: 850;
        }

        .note-box {
            margin-top: 14px;
            padding: 14px;
            border: 1px solid #e7edf5;
            border-radius: 11px;
            background: #fafcff;
        }

        .note-box p {
            margin: 0;
            color: #475569;
            font-size: 12px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .grading-meta {
            margin-top: 12px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.8;
        }

        .grading-box {
            margin-top: 19px;
            padding: 19px;
            border: 1px solid #dce8fa;
            border-radius: 13px;
            background: #f8fbff;
        }

        .grading-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 17px;
            color: var(--primary-dark);
            font-size: 13px;
            font-weight: 850;
        }

        .grading-box label {
            display: block;
            margin-bottom: 7px;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
        }

        .grading-box .form-control {
            min-height: 43px;
            border: 1px solid #dce4ef;
            border-radius: 9px;
            background: #fff;
            color: #1e293b;
            font-size: 12px;
            box-shadow: none;
        }

        .grading-box .form-control:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        .grading-box textarea.form-control {
            min-height: 75px;
        }

        .grading-help {
            margin-top: 7px;
            color: #94a3b8;
            font-size: 10px;
        }

        .btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 17px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(120deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 11px;
            font-weight: 850;
            transition: .2s;
        }

        .btn-save:hover {
            transform: translateY(-1px);
            background: #164e9b;
            color: white;
            box-shadow: 0 5px 14px rgba(37,99,235,.2);
        }

        .empty-state {
            padding: 45px 20px;
            border: 1px dashed #cbd5e1;
            border-radius: 13px;
            background: #f8fafc;
            text-align: center;
            color: var(--muted);
        }

        .empty-icon {
            width: 57px;
            height: 57px;
            display: grid;
            place-items: center;
            margin: 0 auto 13px;
            border-radius: 18px;
            background: #eaf2ff;
            font-size: 25px;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 6px;
            color: var(--text);
            font-size: 13px;
        }

        .empty-state p { margin: 0; font-size: 11px; }

        .page-footer {
            padding: 18px 0 5px;
            color: #94a3b8;
            text-align: center;
            font-size: 10px;
        }

        /* DARK MODE */
        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .section-card {
            background: #1e293b;
            border-color: #334155;
            box-shadow: none;
        }

        html[data-guru-theme="dark"] .section-heading {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .section-heading h2,
        html[data-guru-theme="dark"] .info-value,
        html[data-guru-theme="dark"] .question-text,
        html[data-guru-theme="dark"] .empty-state strong {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .section-heading p,
        html[data-guru-theme="dark"] .info-label,
        html[data-guru-theme="dark"] .summary-label {
            color: #a8b5c8;
        }

        html[data-guru-theme="dark"] .heading-icon,
        html[data-guru-theme="dark"] .summary-icon {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .info-item,
        html[data-guru-theme="dark"] .summary-card,
        html[data-guru-theme="dark"] .question-card {
            background: #263449;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] .category-badge,
        html[data-guru-theme="dark"] .question-number {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .summary-value { color: #93c5fd; }
        html[data-guru-theme="dark"] .progress-track { background: #334155; }

        html[data-guru-theme="dark"] .answer-box {
            background: #172554;
            border-color: #1e40af;
            border-left-color: #60a5fa;
            color: #dbeafe;
        }

        html[data-guru-theme="dark"] .saved-score {
            background: #14532d;
            color: #bbf7d0;
        }

        html[data-guru-theme="dark"] .note-box {
            background: #1e293b;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] .note-box p { color: #cbd5e1; }

        html[data-guru-theme="dark"] .grading-box {
            background: #263449;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] .grading-heading { color: #93c5fd; }
        html[data-guru-theme="dark"] .grading-box label { color: #cbd5e1; }

        html[data-guru-theme="dark"] .grading-box .form-control {
            background: #172033;
            border-color: #475569;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .empty-state {
            background: #263449;
            border-color: #475569;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .empty-icon {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .back-link { color: #93c5fd; }

        @media(max-width: 900px) {
            .detail-page { padding: 20px; }
        }

        @media(max-width: 650px) {
            .detail-page { padding: 14px; }
            .hero { padding: 24px 20px; border-radius: 17px; }
            .section-heading { padding: 17px; }
            .section-body { padding: 17px; }
            .info-grid, .summary-grid { grid-template-columns: 1fr; }
            .question-card { padding: 16px; }
            .grading-box { padding: 15px; }
            .question-top { align-items: flex-start; flex-wrap: wrap; }
            .btn-save { width: 100%; }
            .summary-value { overflow-wrap: anywhere; }
        }
    </style>
</head>

<body>
    @include('layouts.sidebar')

    <main class="main">
        <div class="detail-page">
            <div class="detail-container">

<a href="{{ route((auth()->user()->role === 'admin' ? 'admin' : 'guru') . '.rekap-penilaian.index') }}"
    class="back-link">
    ← Kembali ke Rekap Penilaian
</a>

                <section class="hero">
                    <div class="hero-content">
                        <div class="hero-tag">📝 DETAIL EVALUASI SISWA</div>
                        <h1>Detail Penilaian Siswa</h1>
                        <p>
                            Periksa setiap jawaban dan berikan penilaian secara manual
                            dengan catatan evaluasi yang jelas.
                        </p>
                    </div>
                </section>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Berhasil!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Penilaian gagal disimpan.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="section-card">
                    <div class="section-heading">
                        <div class="heading-icon">👤</div>
                        <div>
                            <h2>Informasi Siswa</h2>
                            <p>Identitas peserta dan informasi survei yang diisi</p>
                        </div>
                    </div>

                    <div class="section-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Nama Siswa</div>
                                <div class="info-value">{{ $data->nama_siswa }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Nomor Induk Siswa</div>
                                <div class="info-value">{{ $data->nis }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Nama Survei</div>
                                <div class="info-value">{{ $data->nama_survei }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Kategori Survei</div>
                                <div class="info-value">
                                    <span class="category-badge">{{ $data->kategori }}</span>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">Tanggal Pengisian</div>
                                <div class="info-value">
                                    {{ $data->submitted_at
                                        ? \Carbon\Carbon::parse($data->submitted_at)->format('d M Y, H:i')
                                        : '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                @php
                    $jumlahJawaban = $totalJawaban ?? $jawaban->count();
                    $jumlahDinilai = $totalDinilai ?? 0;
                    $persentaseDinilai = $jumlahJawaban > 0
                        ? min(100, ($jumlahDinilai / $jumlahJawaban) * 100)
                        : 0;
                @endphp

                <section class="section-card">
                    <div class="section-heading">
                        <div class="heading-icon">📊</div>
                        <div>
                            <h2>Ringkasan Penilaian</h2>
                            <p>Progres pemeriksaan jawaban siswa</p>
                        </div>
                    </div>

                    <div class="section-body">
                        <div class="summary-grid">
                            <div class="summary-card">
                                <div class="summary-top">
                                    <span class="summary-label">Jawaban Dinilai</span>
                                    <span class="summary-icon">✓</span>
                                </div>
                                <div class="summary-value">
                                    {{ $jumlahDinilai }} / {{ $jumlahJawaban }}
                                </div>
                                <div class="summary-description">Jawaban yang sudah diperiksa</div>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width: {{ $persentaseDinilai }}%"></div>
                                </div>
                            </div>

                            <div class="summary-card">
                                <div class="summary-top">
                                    <span class="summary-label">Rata-rata Nilai</span>
                                    <span class="summary-icon">⭐</span>
                                </div>
                                <div class="summary-value">
                                    {{ $rataRataNilai !== null && $rataRataNilai !== ''
                                        ? number_format((float) $rataRataNilai, 2)
                                        : '-' }}
                                </div>
                                <div class="summary-description">Dari jawaban yang telah dinilai</div>
                            </div>

                            <div class="summary-card">
                                <div class="summary-top">
                                    <span class="summary-label">Status Penilaian</span>
                                    <span class="summary-icon">📌</span>
                                </div>
                                <div class="summary-value" style="font-size: 17px;">
                                    @if($jumlahJawaban > 0 && $jumlahDinilai >= $jumlahJawaban)
                                        Selesai
                                    @elseif($jumlahDinilai > 0)
                                        Berlangsung
                                    @else
                                        Belum Dinilai
                                    @endif
                                </div>
                                <div class="summary-description">
                                    {{ number_format($persentaseDinilai, 0) }}% jawaban telah dinilai
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section-card">
                    <div class="section-heading">
                        <div class="heading-icon">📋</div>
                        <div>
                            <h2>Jawaban dan Penilaian Manual</h2>
                            <p>Periksa jawaban satu per satu dan masukkan nilai 0–100</p>
                        </div>
                    </div>

                    <div class="section-body">
                        @forelse($jawaban as $index => $item)
                            <article class="question-card">

                                <div class="question-top">
                                    <span class="question-number">
                                        PERTANYAAN {{ $index + 1 }}
                                    </span>

                                    @if($item->nilai_manual !== null)
                                        <span class="grade-status done">✓ Sudah Dinilai</span>
                                    @else
                                        <span class="grade-status">● Belum Dinilai</span>
                                    @endif
                                </div>

                                <div class="question-text">
                                    {{ $item->pertanyaan }}
                                </div>

                                <div class="answer-label">Jawaban Siswa</div>

                                <div class="answer-box">@if($item->jawaban_pilihan !== null){{ $item->jawaban_pilihan }}@elseif($item->jawaban_teks !== null && $item->jawaban_teks !== ''){{ $item->jawaban_teks }}@else Belum ada jawaban.@endif</div>

                                @if($item->nilai_manual !== null)
                                    <div class="saved-score">
                                        ✓ Nilai Manual: {{ number_format((float) $item->nilai_manual, 2) }}
                                    </div>
                                @endif

                                @if(!empty($item->catatan_penilaian))
                                    <div class="note-box">
                                        <div class="answer-label">Catatan Penilaian Sebelumnya</div>
                                        <p>{{ $item->catatan_penilaian }}</p>
                                    </div>
                                @endif

                                @if(!empty($item->nama_penilai))
                                    <div class="grading-meta">
                                        Terakhir dinilai oleh: <strong>{{ $item->nama_penilai }}</strong>
                                        @if(!empty($item->dinilai_pada))
                                            <br>
                                            Waktu penilaian:
                                            {{ \Carbon\Carbon::parse($item->dinilai_pada)->format('d M Y, H:i') }}
                                        @endif
                                    </div>
                                @endif

                                <div class="grading-box">
                                    <div class="grading-heading">
                                        ✎ {{ $item->nilai_manual !== null ? 'Perbarui Penilaian' : 'Berikan Penilaian' }}
                                    </div>

                                    <form method="POST"
                                          action="{{ route((auth()->user()->role === 'admin' ? 'admin' : 'guru') . '.rekap-penilaian.nilai', ['response' => $data->response_id, 'answer' => $item->answer_id]) }}">
                                        @csrf

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label for="nilai_manual_{{ $item->answer_id }}">
                                                    Nilai Manual (0–100)
                                                </label>
                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    id="nilai_manual_{{ $item->answer_id }}"
                                                    name="nilai_manual"
                                                    min="0"
                                                    max="100"
                                                    step="0.01"
                                                    value="{{ old('nilai_manual', $item->nilai_manual) }}"
                                                    placeholder="Masukkan nilai"
                                                    required
                                                >
                                                <div class="grading-help">Masukkan nilai antara 0 sampai 100.</div>
                                            </div>

                                            <div class="col-md-8">
                                                <label for="catatan_{{ $item->answer_id }}">
                                                    Catatan Penilaian (Opsional)
                                                </label>
                                                <textarea
                                                    class="form-control"
                                                    id="catatan_{{ $item->answer_id }}"
                                                    name="catatan_penilaian"
                                                    rows="2"
                                                    maxlength="2000"
                                                    placeholder="Tuliskan evaluasi atau masukan untuk jawaban siswa..."
                                                >{{ old('catatan_penilaian', $item->catatan_penilaian) }}</textarea>
                                            </div>

                                            <div class="col-12">
                                                <button type="submit" class="btn-save">
                                                    Simpan Penilaian <span>→</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <div class="empty-state">
                                <div class="empty-icon">📝</div>
                                <strong>Belum Ada Jawaban</strong>
                                <p>Belum ada jawaban yang tersimpan untuk survei ini.</p>
                            </div>
                        @endforelse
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