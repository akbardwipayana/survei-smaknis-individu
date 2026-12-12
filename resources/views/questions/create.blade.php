<!DOCTYPE html>
<html lang="id" data-guru-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>Tambah Soal - SMAKNIS</title>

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
            font-size: 26px;
            font-weight: 750;
        }

        .topbar p {
            margin-top: 6px;
            color: #64748b;
            font-size: 13px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 800;
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 28px;
            margin-bottom: 22px;
            border-radius: 17px;
            background: linear-gradient(120deg, #172554, #2563eb);
            color: white;
            box-shadow: 0 10px 25px #1e40af20;
        }

        .hero small {
            color: #bfdbfe;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .hero h2 {
            margin: 10px 0;
            font-size: 23px;
        }

        .hero p {
            max-width: 750px;
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.7;
        }

        .owner-label {
            display: inline-flex;
            margin-top: 15px;
            padding: 7px 12px;
            border: 1px solid #ffffff35;
            border-radius: 30px;
            background: #ffffff18;
            color: white;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .card {
            width: 100%;
            padding: 28px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 20px #00000006;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 22px;
            margin-bottom: 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .heading-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 22px;
        }

        .survey-title {
            color: #1e40af;
            font-size: 18px;
            line-height: 1.5;
        }

        .card-description {
            margin-top: 5px;
            color: #94a3b8;
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .required {
            color: #dc2626;
        }

        textarea,
        select,
        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            background: white;
            color: #1e293b;
            font-size: 14px;
            transition: .2s;
        }

        textarea {
            min-height: 145px;
            resize: vertical;
            line-height: 1.7;
        }

        textarea:focus,
        select:focus,
        input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px #3b82f615;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .field-hint {
            margin-top: 7px;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.6;
        }

        .preview-box {
            display: none;
            padding: 20px;
            margin-bottom: 23px;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            background: #eff6ff;
        }

        .preview-box.show {
            display: block;
        }

        .preview-title {
            margin-bottom: 13px;
            color: #1e40af;
            font-size: 14px;
            font-weight: 800;
        }

        .preview-list {
            display: grid;
            gap: 9px;
        }

        .preview-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #334155;
            font-size: 13px;
        }

        .preview-number {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 8px;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 800;
        }

        .error-box {
            padding: 15px 18px;
            margin-bottom: 22px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 13px;
        }

        .error-box ul {
            padding-left: 20px;
            margin-top: 8px;
            line-height: 1.8;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-top: 22px;
            margin-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 12px 22px;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-save {
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 10px #2563eb20;
        }

        .btn-save:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-back {
            background: #e2e8f0;
            color: #475569;
        }

        .btn-back:hover {
            background: #cbd5e1;
        }

        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .topbar h1 {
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

        html[data-guru-theme="dark"] .card-heading,
        html[data-guru-theme="dark"] .actions {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .survey-title {
            color: #93c5fd;
        }

        html[data-guru-theme="dark"] label {
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] textarea,
        html[data-guru-theme="dark"] select,
        html[data-guru-theme="dark"] input {
            background: #0f172a;
            border-color: #475569;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .preview-box {
            background: #172554;
            border-color: #1e40af;
        }

        html[data-guru-theme="dark"] .preview-title,
        html[data-guru-theme="dark"] .preview-item {
            color: #dbeafe;
        }

        html[data-guru-theme="dark"] .btn-back {
            background: #334155;
            color: #e2e8f0;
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

            .card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .hero h2 {
                font-size: 19px;
            }

            .actions {
                align-items: stretch;
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'surveys'])

@php
    $isGuru = auth()->user()->role === 'guru';
@endphp

<main class="main">

    <div class="topbar">
        <div>
            <h1>{{ $isGuru ? 'Tambah Soal Saya' : 'Tambah Soal Survei' }}</h1>
            <p>Buat pertanyaan baru untuk mengumpulkan pendapat siswa.</p>
        </div>

        <div class="profile">
            <div class="profile-icon">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
            {{ auth()->user()->nama }}
        </div>
    </div>

    <section class="hero">
        <small>PEMBUATAN PERTANYAAN</small>

        <h2>{{ $survey->judul }}</h2>

        <p>
            {{ $isGuru
                ? 'Tambahkan pertanyaan ke survei milik Anda. Pertanyaan yang dibuat akan menjadi bagian dari survei ini.'
                : 'Tambahkan pertanyaan baru ke dalam survei sekolah dan atur jenis jawaban yang dibutuhkan.'
            }}
        </p>

        <span class="owner-label">
            {{ $isGuru ? 'SURVEI MILIK SAYA' : 'ADMINISTRATOR' }}
        </span>
    </section>

    <div class="card">

        <div class="card-heading">
            <div class="heading-icon">✎</div>

            <div>
                <h2 class="survey-title">{{ $survey->judul }}</h2>
                <p class="card-description">
                    Lengkapi informasi pertanyaan di bawah ini.
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data yang kamu masukkan:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('surveys.questions.store', $survey) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="teks">
                    Pertanyaan <span class="required">*</span>
                </label>

                <textarea
                    name="teks"
                    id="teks"
                    maxlength="5000"
                    placeholder="Tuliskan pertanyaan survei di sini..."
                    required
                >{{ old('teks') }}</textarea>

                <p class="field-hint">
                    Buat pertanyaan yang jelas, sopan, dan mudah dipahami siswa.
                </p>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="type">
                        Jenis Soal <span class="required">*</span>
                    </label>

                    <select name="type" id="type" required>
                        <option value="">Pilih Jenis Soal</option>

                        <option value="pg" {{ old('type') == 'pg' ? 'selected' : '' }}>
                            Pilihan Ganda
                        </option>

                        <option value="likert" {{ old('type') == 'likert' ? 'selected' : '' }}>
                            Skala Penilaian
                        </option>

                        <option value="yes_no" {{ old('type') == 'yes_no' ? 'selected' : '' }}>
                            Ya / Tidak
                        </option>

                        <option value="short_text" {{ old('type') == 'short_text' ? 'selected' : '' }}>
                            Isian Singkat
                        </option>

                        <option value="essay" {{ old('type') == 'essay' ? 'selected' : '' }}>
                            Isian Panjang
                        </option>
                    </select>

                    <p class="field-hint">
                        Pilih format jawaban yang akan diisi siswa.
                    </p>
                </div>

                <div class="form-group">
                    <label for="urutan">
                        Urutan Soal <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        name="urutan"
                        id="urutan"
                        min="0"
                        max="9999"
                        value="{{ old('urutan', 0) }}"
                        required
                    >

                    <p class="field-hint">
                        Menentukan posisi pertanyaan dalam survei.
                    </p>
                </div>

            </div>

            <div class="preview-box" id="previewBox">
                <h3 class="preview-title" id="previewTitle">
                    Contoh pilihan jawaban
                </h3>

                <div class="preview-list" id="previewList"></div>

                <p class="field-hint" id="previewHint">
                    Pilihan ini dibuat otomatis ketika soal disimpan.
                </p>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-save">
                    Simpan Soal
                </button>

                <a
                    href="{{ route('surveys.questions.index', $survey) }}"
                    class="btn btn-back"
                >
                    Batal
                </a>
            </div>

        </form>
    </div>

</main>

<script>
    const typeSelect = document.getElementById('type');
    const previewBox = document.getElementById('previewBox');
    const previewTitle = document.getElementById('previewTitle');
    const previewList = document.getElementById('previewList');

    const previews = {
        likert: {
            title: 'Contoh Skala Penilaian',
            items: [
                ['1', 'Sangat Tidak Puas'],
                ['2', 'Tidak Puas'],
                ['3', 'Cukup'],
                ['4', 'Puas'],
                ['5', 'Sangat Puas']
            ]
        },
        yes_no: {
            title: 'Contoh Pilihan Ya / Tidak',
            items: [
                ['1', 'Ya'],
                ['0', 'Tidak']
            ]
        }
    };

    function updatePreview() {
        const data = previews[typeSelect.value];

        previewList.innerHTML = '';

        if (!data) {
            previewBox.classList.remove('show');
            return;
        }

        previewTitle.textContent = data.title;

        data.items.forEach(item => {
            const row = document.createElement('div');
            row.className = 'preview-item';

            const number = document.createElement('span');
            number.className = 'preview-number';
            number.textContent = item[0];

            const label = document.createElement('span');
            label.textContent = item[1];

            row.append(number, label);
            previewList.appendChild(row);
        });

        previewBox.classList.add('show');
    }

    typeSelect.addEventListener('change', updatePreview);
    updatePreview();
</script>

</body>
</html>