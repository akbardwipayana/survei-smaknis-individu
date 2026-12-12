<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $survey ? 'Edit Survei' : 'Buat Survei' }} - SMAKNIS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        .main {
            margin-left: 260px;
            padding: 35px;
            min-height: 100vh;
        }

        .topbar {
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 27px;
            margin-bottom: 8px;
            color: #172554;
        }

        .topbar p {
            color: #64748b;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            max-width: 850px;
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .card-description {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 9px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            color: #1e293b;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.10);
        }

        .date-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .required-survey {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 18px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .required-survey input[type="checkbox"] {
            width: 19px;
            height: 19px;
            margin-top: 2px;
            accent-color: #2563eb;
            cursor: pointer;
            flex-shrink: 0;
        }

        .required-survey label {
            margin: 0;
            color: #1e40af;
            cursor: pointer;
            font-size: 14px;
        }

        .required-survey p {
            margin-top: 6px;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
            font-weight: normal;
        }

        .warning-note {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            padding: 13px 15px;
            border-radius: 8px;
            margin-top: 12px;
            font-size: 12px;
            line-height: 1.6;
        }

        .error-box {
            background: #fee2e2;
            color: #b91c1c;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .success-box {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
            flex-wrap: wrap;
        }

        button, .btn-back {
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        button {
            background: #2563eb;
            color: white;
        }

        button:hover {
            background: #1d4ed8;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-back:hover {
            background: #cbd5e1;
        }

        @media(max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 20px;
            }

            .date-group {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .card {
                padding: 20px;
            }
        }

        /* DARK MODE */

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

        html[data-guru-theme="dark"] .card {
            background: #1e293b;
            color: #e2e8f0;
            border: 1px solid #334155;
            box-shadow: 0 4px 15px rgba(0,0,0,.15);
        }

        html[data-guru-theme="dark"] .card h2,
        html[data-guru-theme="dark"] label {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .card-description {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] input,
        html[data-guru-theme="dark"] textarea,
        html[data-guru-theme="dark"] select {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] input::placeholder,
        html[data-guru-theme="dark"] textarea::placeholder {
            color: #64748b;
        }

        html[data-guru-theme="dark"] select option {
            background: #1e293b;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] input:focus,
        html[data-guru-theme="dark"] textarea:focus,
        html[data-guru-theme="dark"] select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.15);
        }

        html[data-guru-theme="dark"] .required-survey {
            background: #172554;
            border-color: #1e40af;
        }

        html[data-guru-theme="dark"] .required-survey label {
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .required-survey p {
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .warning-note {
            background: #422006;
            border-color: #854d0e;
            color: #fde68a;
        }

        html[data-guru-theme="dark"] .actions {
            border-top-color: #334155;
        }

        html[data-guru-theme="dark"] .btn-back {
            background: #334155;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .btn-back:hover {
            background: #475569;
        }

        html[data-guru-theme="dark"] .error-box {
            background: #451a1a;
            color: #fecaca;
            border: 1px solid #7f1d1d;
        }

        html[data-guru-theme="dark"] .success-box {
            background: #143b2a;
            color: #bbf7d0;
            border: 1px solid #166534;
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'surveys'])

<main class="main">

    <div class="topbar">
        <h1>{{ $survey ? 'Edit Survei' : 'Buat Survei Baru' }}</h1>
        <p>Kelola informasi, kategori, dan jadwal survei SMAKNIS.</p>
    </div>

    <div class="card">

        <h2>Informasi Survei</h2>
        <p class="card-description">
            Lengkapi informasi survei pada kolom berikut.
        </p>

        @if($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="margin:10px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
            action="{{ $survey ? route('surveys.update', $survey) : route('surveys.store') }}">

            @csrf

            @if($survey)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="judul">Judul Survei *</label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    value="{{ old('judul', $survey->judul ?? '') }}"
                    maxlength="150"
                    placeholder="Masukkan judul survei"
                    required
                >
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Survei</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    placeholder="Jelaskan tujuan dan isi survei"
                >{{ old('deskripsi', $survey->deskripsi ?? '') }}</textarea>
            </div>


<div class="form-group">
    <label for="kategori">Kategori Survei *</label>

    <select id="kategori" name="kategori" required>
        <option value="">-- Pilih Kategori --</option>

        @foreach($categories as $kategori)
            <option value="{{ $kategori }}"
                {{ old('kategori', $survey->kategori ?? '') === $kategori ? 'selected' : '' }}>
                {{ $kategori }}
                @if(
                    auth()->user()->role === 'guru' &&
                    $survey &&
                    $survey->kategori === $kategori &&
                    !in_array($kategori, array_diff($categories, [$survey->kategori]), true)
                )
                    (Kategori survei saat ini)
                @endif
            </option>
        @endforeach
    </select>

    @if(auth()->user()->role === 'guru')
        <p style="margin-top:8px;color:#64748b;font-size:12px;">
            Kategori baru hanya dapat dipilih berdasarkan akses yang diberikan administrator.
        </p>
    @endif
</div>

            <!-- PENGATURAN WAJIB DIISI -->

            <div class="required-survey">
                <input
                    type="hidden"
                    name="wajib_diisi"
                    value="0"
                >

                <input
                    type="checkbox"
                    id="wajib_diisi"
                    name="wajib_diisi"
                    value="1"
                    {{ old('wajib_diisi', $survey->wajib_diisi ?? false) ? 'checked' : '' }}
                >

                <div>
                    <label for="wajib_diisi">
                        Jadikan Survei Wajib Diisi oleh Siswa
                    </label>

                    <p>
                        Jika diaktifkan, seluruh siswa yang memenuhi ketentuan
                        wajib mengisi survei sebelum batas waktu berakhir.
                    </p>

                    <div class="warning-note">
                        <strong>Informasi:</strong>
                        Catatan pelanggaran hanya akan dibuat jika survei wajib
                        sudah melewati tanggal selesai dan siswa belum mengisinya.
                        Siswa tetap dapat memberikan penjelasan jika memiliki
                        kendala atau alasan yang sah.
                    </div>
                </div>
            </div>

            @if($survey)
                <div style="
                    background:#eff6ff;
                    color:#1e40af;
                    padding:15px;
                    border-radius:9px;
                    margin-bottom:20px;
                    font-size:13px;
                    line-height:1.7;
                ">
                    <strong>Pengaturan Periode Survei</strong>
                    <p>
                        Atur tanggal mulai dan tanggal selesai pengisian.
                        Siswa hanya dapat mengisi survei selama periode
                        yang telah ditentukan dan ketika status survei aktif.
                    </p>
                </div>
            @endif

            <div class="date-group">
                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input
                        type="date"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ old('tanggal_mulai', $survey->tanggal_mulai ?? '') }}"
                    >
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input
                        type="date"
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        value="{{ old('tanggal_selesai', $survey->tanggal_selesai ?? '') }}"
                        min="{{ old('tanggal_mulai', $survey->tanggal_mulai ?? '') }}"
                    >
                </div>
            </div>

            <div class="actions">
                <button type="submit">
                    {{ $survey ? 'Simpan Perubahan' : 'Buat Survei' }}
                </button>

                <a href="{{ route('surveys.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</main>

</body>
</html>