<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>Kelola Soal - SMAKNIS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .main {
            margin-left: 260px;
            padding: 32px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #172554;
            font-size: 25px;
        }

        .topbar p, .muted {
            color: #64748b;
            font-size: 13px;
            margin-top: 6px;
        }

        .profile {
            background: white;
            padding: 11px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .profile-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: grid;
            place-items: center;
        }

        .hero {
            background: linear-gradient(120deg, #172554, #2563eb);
            color: white;
            padding: 29px;
            border-radius: 18px;
            margin-bottom: 22px;
            box-shadow: 0 10px 25px #1e40af20;
        }

        .hero small {
            color: #bfdbfe;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .hero h2 {
            margin: 10px 0;
            font-size: 24px;
        }

        .hero p {
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.7;
        }

        .owner-label {
            display: inline-flex;
            margin-top: 15px;
            padding: 7px 12px;
            border-radius: 30px;
            background: #ffffff20;
            color: white;
            font-size: 11px;
            font-weight: 700;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card, .content {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            box-shadow: 0 2px 10px #00000008;
        }

        .stat-card {
            padding: 21px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-card h3 {
            color: #172554;
            font-size: 29px;
            margin-top: 8px;
        }

        .content {
            padding: 25px;
        }

        .message {
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 17px;
            font-size: 13px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .content-header h2 {
            font-size: 18px;
            color: #172554;
        }

        .tabs {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .tab, .add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 16px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .tab {
            color: #475569;
            background: #f1f5f9;
        }

        .tab:hover {
            background: #e2e8f0;
        }

        .tab.active, .add-button {
            color: white;
            background: #2563eb;
        }

        .add-button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            color: #475569;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            font-size: 13px;
            color: #334155;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .question-text {
            max-width: 350px;
            font-weight: 600;
            line-height: 1.5;
        }

        .type-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e0e7ff;
            color: #3730a3;
            font-size: 11px;
            font-weight: 700;
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .actions form {
            display: inline-block;
        }

        .actions a, .actions button {
            display: inline-block;
            border: none;
            padding: 9px 11px;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .actions a:hover, .actions button:hover {
            filter: brightness(.9);
        }

        .edit { background: #2563eb; }
        .options { background: #0891b2; }
        .archive { background: #d97706; }
        .restore { background: #059669; }
        .delete { background: #dc2626; }

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #64748b;
        }

        .empty strong {
            display: block;
            color: #334155;
            margin-bottom: 7px;
        }

        .back-button {
            display: inline-flex;
            margin-top: 22px;
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .main {
                margin-left: 220px;
                padding: 22px;
            }
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 17px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .content {
                padding: 16px;
            }

            .hero h2 {
                font-size: 19px;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] h1,
        html[data-guru-theme="dark"] .content-header h2,
        html[data-guru-theme="dark"] .stat-card h3 {
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .profile,
        html[data-guru-theme="dark"] .stat-card,
        html[data-guru-theme="dark"] .content {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .muted,
        html[data-guru-theme="dark"] .topbar p,
        html[data-guru-theme="dark"] .stat-card p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] th,
        html[data-guru-theme="dark"] tr:hover td {
            background: #263449;
        }

        html[data-guru-theme="dark"] td {
            color: #cbd5e1;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .table-wrapper {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .tab {
            background: #334155;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .tab.active {
            background: #2563eb;
            color: white;
        }

        html[data-guru-theme="dark"] .empty strong {
            color: #e2e8f0;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'surveys'])

@php
    $isAdmin = auth()->user()->role === 'admin';
    $isGuru = auth()->user()->role === 'guru';
@endphp

<main class="main">

    <div class="topbar">
        <div>
            <h1>{{ $isGuru ? 'Kelola Soal Saya' : 'Kelola Soal Survei' }}</h1>
            <p>Atur pertanyaan dan pilihan jawaban survei.</p>
        </div>

        <div class="profile">
            <div class="profile-icon">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
            {{ auth()->user()->nama }}
        </div>
    </div>

    <section class="hero">
        <small>MANAJEMEN PERTANYAAN</small>

        <h2>{{ $survey->judul }}</h2>

        <p>
            {{ $isGuru
                ? 'Kelola pertanyaan pada survei yang Anda buat sendiri. Anda dapat menambahkan, mengubah, mengarsipkan, dan mengatur pilihan jawaban.'
                : 'Kelola seluruh pertanyaan survei sekolah. Riwayat jawaban siswa tetap dijaga.' }}
        </p>

        <span class="owner-label">
            {{ $isGuru ? 'SURVEI MILIK SAYA' : 'ADMINISTRATOR' }}
        </span>
    </section>

    <section class="stats">
        <div class="stat-card">
            <p>📝 Pertanyaan Aktif</p>
            <h3>{{ $totalQuestions }}</h3>
        </div>

        <div class="stat-card">
            <p>📦 Pertanyaan Diarsipkan</p>
            <h3>{{ $archivedQuestions }}</h3>
        </div>
    </section>

    <section class="content">

        @if (session('ok'))
            <div class="message success">
                {{ session('ok') }}
            </div>
        @endif

        @if (session('error'))
            <div class="message error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="message error">
                Ada data yang perlu diperiksa. Silakan coba lagi.
            </div>
        @endif

        <div class="content-header">
            <div>
                <h2>
                    {{ $status === 'arsip' ? 'Arsip Pertanyaan' : 'Daftar Pertanyaan Aktif' }}
                </h2>

                <p class="muted">
                    {{ $status === 'arsip'
                        ? 'Pertanyaan yang tidak lagi ditampilkan kepada siswa.'
                        : 'Pertanyaan yang masih digunakan dalam survei.' }}
                </p>
            </div>

            @if ($status === 'aktif')
                <a href="{{ route('surveys.questions.create', $survey) }}"
                   class="add-button">
                    + Tambah Soal
                </a>
            @endif
        </div>

        <div class="tabs">
            <a href="{{ route('surveys.questions.index', ['survey' => $survey->id, 'status' => 'aktif']) }}"
               class="tab {{ $status === 'aktif' ? 'active' : '' }}">
                Pertanyaan Aktif ({{ $totalQuestions }})
            </a>

            <a href="{{ route('surveys.questions.index', ['survey' => $survey->id, 'status' => 'arsip']) }}"
               class="tab {{ $status === 'arsip' ? 'active' : '' }}">
                Arsip ({{ $archivedQuestions }})
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pertanyaan</th>
                        <th>Jenis</th>
                        <th>Urutan</th>
                        <th>Jawaban</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($questions as $question)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="question-text">
                                {{ $question->teks }}
                            </td>

                            <td>
                                <span class="type-badge">
                                    {{ strtoupper($question->type) }}
                                </span>
                            </td>

                            <td>{{ $question->urutan }}</td>

                            <td>{{ $question->answers_count }}</td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('surveys.questions.edit', [$survey, $question]) }}"
                                       class="edit">
                                        Edit
                                    </a>

                                    @if ($question->type !== 'essay')
                                        <a href="{{ route('questions.options.index', $question) }}"
                                           class="options">
                                            Opsi
                                        </a>
                                    @endif

                                    @if ($status === 'aktif')

                                        <form action="{{ route('surveys.questions.archive', [$survey, $question]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Arsipkan pertanyaan ini? Jawaban siswa yang lama tetap tersimpan.')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="archive">
                                                Arsipkan
                                            </button>
                                        </form>

                                        @if ((int) $question->answers_count === 0)
                                            <form action="{{ route('surveys.questions.destroy', [$survey, $question]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus permanen pertanyaan ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    @else

                                        <form action="{{ route('surveys.questions.restore', [$survey, $question]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Pulihkan pertanyaan ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="restore">
                                                Pulihkan
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <strong>
                                        {{ $status === 'arsip'
                                            ? 'Belum Ada Pertanyaan Diarsipkan'
                                            : 'Belum Ada Pertanyaan Aktif' }}
                                    </strong>

                                    {{ $status === 'arsip'
                                        ? 'Pertanyaan yang diarsipkan akan muncul di sini.'
                                        : 'Silakan tambahkan pertanyaan untuk survei ini.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('surveys.index') }}" class="back-button">
            ← Kembali ke Data Survei
        </a>

    </section>
</main>

</body>
</html>