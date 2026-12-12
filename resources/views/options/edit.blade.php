<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>Edit Opsi Jawaban | SMAKNIS</title>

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
            margin-bottom: 25px;
        }

        .topbar h1 {
            color: #172554;
            font-size: 25px;
            font-weight: 800;
        }

        .topbar p {
            margin-top: 6px;
            color: #64748b;
            font-size: 13px;
        }

        .hero {
            padding: 25px;
            margin-bottom: 22px;
            border-radius: 16px;
            background: linear-gradient(120deg, #172554, #2563eb);
            color: white;
        }

        .hero small {
            color: #bfdbfe;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .hero h2 {
            margin: 10px 0;
            font-size: 19px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .hero p {
            color: #dbeafe;
            font-size: 12px;
            line-height: 1.7;
        }

        .card {
            max-width: 850px;
            padding: 27px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 20px #00000006;
        }

        .card-title {
            margin-bottom: 22px;
            color: #172554;
            font-size: 17px;
            font-weight: 800;
        }

        .alert {
            padding: 13px 15px;
            margin-bottom: 18px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-info {
            color: #1e40af;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }

        .alert-warning {
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fde68a;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #334155;
            font-size: 13px;
            font-weight: 750;
        }

        .required {
            color: #dc2626;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            background: white;
            color: #1e293b;
            font-size: 13px;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px #2563eb15;
        }

        input:disabled {
            background: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
            opacity: 1;
        }

        .hint {
            margin-top: 7px;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.6;
        }

        .error {
            margin-top: 6px;
            color: #dc2626;
            font-size: 12px;
        }

        .actions {
            display: flex;
            gap: 10px;
            padding-top: 21px;
            margin-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 43px;
            padding: 11px 19px;
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .save {
            background: #2563eb;
            color: white;
        }

        .save:hover:not(:disabled) {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .save:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .back {
            background: #e2e8f0;
            color: #475569;
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .topbar h1,
        html[data-guru-theme="dark"] .card-title {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .topbar p {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .card {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] label {
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] input {
            background: #0f172a;
            border-color: #475569;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] input:disabled {
            background: #334155;
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .alert-info {
            background: #172554;
            border-color: #1e40af;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .alert-warning {
            background: #422006;
            border-color: #92400e;
            color: #fde68a;
        }

        html[data-guru-theme="dark"] .actions {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .back {
            background: #334155;
            color: #e2e8f0;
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

            .card {
                padding: 20px;
            }

            .actions {
                flex-direction: column;
            }

            .button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'surveys'])

@php
    $user = auth()->user();
    $isGuru = $user->role === 'guru';
    $sudahDigunakan = $option->answers()->exists();
@endphp

<main class="main">

    <div class="topbar">
        <h1>Edit Opsi Jawaban</h1>
        <p>Perbarui label dan nilai pilihan jawaban.</p>
    </div>

    <section class="hero">
        <small>PERTANYAAN YANG DIKELOLA</small>

        <h2>{{ $question->teks }}</h2>

        <p>
            Jenis soal: {{ strtoupper($question->type) }}
            ·
            {{ $isGuru ? 'Survei milik saya' : 'Administrator' }}
        </p>
    </section>

    <section class="card">

        <h3 class="card-title">Perbarui Informasi Opsi</h3>

        @if($sudahDigunakan)
            <div class="alert alert-warning">
                <strong>Opsi terkunci.</strong>
                Opsi ini sudah digunakan dalam jawaban siswa sehingga
                tidak dapat diubah. Data jawaban lama tetap dipertahankan.
            </div>
        @else
            <div class="alert alert-info">
                Pastikan label dan nilai pilihan jawaban sesuai dengan
                jenis pertanyaan survei.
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

        <form
            action="{{ route('questions.options.update', [$question, $option]) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="label">
                    Label Opsi <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="label"
                    name="label"
                    value="{{ old('label', $option->label) }}"
                    maxlength="150"
                    required
                    {{ $sudahDigunakan ? 'disabled' : '' }}
                >

                <p class="hint">
                    Label merupakan teks pilihan jawaban yang dilihat siswa.
                </p>

                @error('label')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="nilai">
                    Nilai
                    @if(in_array($question->type, ['likert', 'yes_no']))
                        <span class="required">*</span>
                    @else
                        (Opsional)
                    @endif
                </label>

                <input
                    type="number"
                    id="nilai"
                    name="nilai"
                    value="{{ old('nilai', $option->nilai) }}"
                    step="1"
                    @if($question->type === 'likert')
                        min="1"
                        max="5"
                        required
                    @elseif($question->type === 'yes_no')
                        min="0"
                        max="1"
                        required
                    @endif
                    {{ $sudahDigunakan ? 'disabled' : '' }}
                >

                <p class="hint">
                    @if($question->type === 'likert')
                        Nilai skala Likert harus berupa angka 1 sampai 5.
                    @elseif($question->type === 'yes_no')
                        Gunakan nilai 1 untuk Ya dan 0 untuk Tidak.
                    @else
                        Nilai angka boleh dikosongkan untuk pilihan ganda.
                    @endif
                </p>

                @error('nilai')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <button
                    type="submit"
                    class="button save"
                    {{ $sudahDigunakan ? 'disabled' : '' }}
                >
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('questions.options.index', $question) }}"
                    class="button back"
                >
                    Kembali
                </a>
            </div>

        </form>

    </section>

</main>

</body>
</html>