<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>Kelola Opsi Jawaban | SMAKNIS</title>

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
            min-height: 100vh;
            margin-left: 260px;
            padding: 32px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            color: #172554;
            font-size: 25px;
            font-weight: 800;
        }

        .topbar p {
            color: #64748b;
            font-size: 13px;
            margin-top: 6px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: white;
            font-size: 12px;
            font-weight: 700;
        }

        .profile-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
        }

        .hero {
            padding: 26px;
            margin-bottom: 22px;
            border-radius: 16px;
            background: linear-gradient(120deg, #172554, #2563eb);
            color: white;
            box-shadow: 0 10px 25px #1e40af20;
        }

        .hero small {
            color: #bfdbfe;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .hero h2 {
            margin: 10px 0;
            font-size: 21px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .hero p {
            color: #dbeafe;
            font-size: 12px;
            line-height: 1.7;
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }

        .hero-badge {
            padding: 7px 11px;
            border: 1px solid #ffffff35;
            border-radius: 30px;
            background: #ffffff18;
            color: white;
            font-size: 10px;
            font-weight: 800;
        }

        .card {
            padding: 26px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 20px #00000006;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .toolbar h3 {
            color: #172554;
            font-size: 16px;
            font-weight: 800;
        }

        .toolbar p {
            color: #94a3b8;
            font-size: 11px;
            margin-top: 5px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 10px 14px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .button:hover:not(:disabled) {
            transform: translateY(-2px);
            filter: brightness(.96);
        }

        .button:disabled {
            cursor: not-allowed;
            opacity: .45;
        }

        .add {
            color: white;
            background: #2563eb;
            box-shadow: 0 4px 10px #2563eb20;
        }

        .edit {
            color: #2563eb;
            background: #eff6ff;
        }

        .delete {
            color: #dc2626;
            background: #fef2f2;
        }

        .locked {
            color: #92400e;
            background: #fef3c7;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e8edf5;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        th {
            padding: 15px;
            background: #f8faff;
            color: #64748b;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            border-bottom: 1px solid #e8edf5;
        }

        td {
            padding: 15px;
            color: #334155;
            font-size: 12px;
            border-bottom: 1px solid #edf1f7;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        .number {
            color: #94a3b8;
            font-weight: 800;
        }

        .option-label {
            color: #1e293b;
            font-weight: 750;
        }

        .value-badge {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 8px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 11px;
            font-weight: 800;
        }

        .usage-badge {
            display: inline-flex;
            padding: 6px 9px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 10px;
            font-weight: 800;
        }

        .usage-badge.used {
            background: #fef3c7;
            color: #92400e;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            padding: 45px 15px !important;
            color: #94a3b8;
            text-align: center;
        }

        .empty strong {
            display: block;
            margin-bottom: 6px;
            color: #475569;
        }

        .empty-icon {
            display: block;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .back {
            display: inline-flex;
            margin-top: 22px;
            color: #64748b;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
        }

        .back:hover {
            color: #2563eb;
        }

        @media(max-width: 900px) {
            .main {
                margin-left: 220px;
                padding: 22px;
            }
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 17px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 18px;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .toolbar .button {
                width: 100%;
            }

            .hero h2 {
                font-size: 18px;
            }
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .topbar h1,
        html[data-guru-theme="dark"] .toolbar h3 {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .topbar p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .profile,
        html[data-guru-theme="dark"] .card {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] th {
            background: #172554;
            color: #bfdbfe;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] td {
            color: #cbd5e1;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] tbody tr:hover {
            background: #263449;
        }

        html[data-guru-theme="dark"] .option-label {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .table-wrap {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .edit {
            background: #172554;
            color: #93c5fd;
        }

        html[data-guru-theme="dark"] .delete {
            background: #450a0a;
            color: #fca5a5;
        }

        html[data-guru-theme="dark"] .locked {
            background: #422006;
            color: #fde68a;
        }

        html[data-guru-theme="dark"] .value-badge {
            background: #172554;
            color: #93c5fd;
        }

        html[data-guru-theme="dark"] .usage-badge {
            background: #14532d;
            color: #bbf7d0;
        }

        html[data-guru-theme="dark"] .usage-badge.used {
            background: #422006;
            color: #fde68a;
        }

        html[data-guru-theme="dark"] .back {
            color: #94a3b8;
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'surveys'])

@php
    $user = auth()->user();
    $isGuru = $user->role === 'guru';
@endphp

<main class="main">

    <div class="topbar">
        <div>
            <h1>Kelola Opsi Jawaban</h1>
            <p>Atur pilihan jawaban untuk setiap pertanyaan survei.</p>
        </div>

        <div class="profile">
            <div class="profile-icon">
                {{ strtoupper(substr($user->nama, 0, 1)) }}
            </div>
            {{ $user->nama }}
        </div>
    </div>

    <section class="hero">
        <small>PENGELOLAAN PILIHAN JAWABAN</small>

        <h2>{{ $question->teks }}</h2>

        <p>
            {{ $isGuru
                ? 'Kelola pilihan jawaban pada pertanyaan dari survei milik Anda.'
                : 'Admin dapat mengelola pilihan jawaban pada seluruh survei sekolah.'
            }}
        </p>

        <div class="hero-badges">
            <span class="hero-badge">
                JENIS: {{ strtoupper($question->type) }}
            </span>

            <span class="hero-badge">
                {{ $options->count() }} OPSI
            </span>

            <span class="hero-badge">
                {{ $isGuru ? 'SURVEI SAYA' : 'ADMINISTRATOR' }}
            </span>
        </div>
    </section>

    <section class="card">

        @if(session('ok'))
            <div class="alert alert-success">
                ✓ {{ session('ok') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Periksa kembali data:</strong>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="toolbar">
            <div>
                <h3>Daftar Opsi Jawaban</h3>
                <p>
                    Opsi yang sudah digunakan siswa tidak dapat diedit atau dihapus.
                </p>
            </div>

            <a href="{{ route('questions.options.create', $question) }}"
               class="button add">
                + Tambah Opsi
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Label Opsi</th>
                        <th width="110">Nilai</th>
                        <th width="140">Penggunaan</th>
                        <th width="190">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($options as $option)
                        @php
                            $sudahDigunakan = (int) ($option->answers_count ?? 0) > 0;
                        @endphp

                        <tr>
                            <td class="number">{{ $loop->iteration }}</td>

                            <td class="option-label">
                                {{ $option->label }}
                            </td>

                            <td>
                                <span class="value-badge">
                                    {{ $option->nilai ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="usage-badge {{ $sudahDigunakan ? 'used' : '' }}">
                                    {{ $sudahDigunakan ? $option->answers_count . ' jawaban' : 'Belum digunakan' }}
                                </span>
                            </td>

                            <td>
                                <div class="actions">
                                    @if($sudahDigunakan)
                                        <button type="button" class="button locked" disabled>
                                            Terkunci
                                        </button>
                                    @else
                                        <a href="{{ route('questions.options.edit', [$question, $option]) }}"
                                           class="button edit">
                                            ✎ Edit
                                        </a>

                                        <form
                                            action="{{ route('questions.options.destroy', [$question, $option]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus opsi ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="button delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                <span class="empty-icon">📝</span>
                                <strong>Belum Ada Opsi Jawaban</strong>
                                Tambahkan pilihan jawaban untuk pertanyaan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('surveys.questions.index', $question->survey) }}"
           class="back">
            ← Kembali ke Daftar Soal
        </a>

    </section>

</main>

</body>
</html>