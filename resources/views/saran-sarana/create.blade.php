<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Saran & Sarana | SMAKNIS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f3f6fc;
            color: #17233d;
        }

        .navbar {
            height: 72px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border-bottom: 1px solid #e8edf5;
        }

        .brand {
            color: #173b75;
            font-size: 20px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -.5px;
        }

        .nav-link {
            text-decoration: none;
            color: #52627b;
            font-size: 13px;
            font-weight: 700;
        }

        .hero {
            padding: 58px 20px 100px;
            color: white;
            text-align: center;
            background: linear-gradient(120deg, #102c59, #1765bd);
        }

        .hero small {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #ffffff45;
            border-radius: 30px;
            background: #ffffff15;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .hero h1 {
            margin: 20px 0 12px;
            font-size: clamp(27px, 5vw, 40px);
            font-weight: 800;
        }

        .hero p {
            max-width: 620px;
            margin: auto;
            color: #dceaff;
            font-size: 14px;
            line-height: 1.8;
        }

        .container {
            width: min(760px, calc(100% - 32px));
            margin: -55px auto 60px;
            position: relative;
        }

        .form-card {
            padding: 32px;
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 20px;
            box-shadow: 0 18px 50px #1b3b6814;
        }

        .section-heading {
            margin-bottom: 24px;
        }

        .section-heading h2 {
            margin: 0 0 8px;
            color: #18345f;
            font-size: 21px;
        }

        .section-heading p {
            margin: 0;
            color: #8190a7;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert {
            padding: 14px 16px;
            margin-bottom: 20px;
            border-radius: 11px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert-success {
            color: #12633d;
            background: #e8f8ef;
            border: 1px solid #bde9ce;
        }

        .alert-error {
            color: #a52d38;
            background: #fff0f0;
            border: 1px solid #ffd1d1;
        }

        .field { margin-bottom: 19px; }

        label {
            display: block;
            margin-bottom: 8px;
            color: #34445f;
            font-size: 12px;
            font-weight: 700;
        }

        .required { color: #e34d5b; }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce4ef;
            border-radius: 10px;
            outline: none;
            background: #fbfcfe;
            color: #263750;
            font: inherit;
            font-size: 13px;
            transition: .2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #3978ce;
            background: white;
            box-shadow: 0 0 0 3px #3978ce18;
        }

        textarea {
            min-height: 145px;
            resize: vertical;
            line-height: 1.7;
        }

        .choice-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }

        .choice-card {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 16px;
            border: 1px solid #dfe7f2;
            border-radius: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .choice-card:has(input:checked) {
            border-color: #3677cb;
            background: #f0f6ff;
            box-shadow: 0 0 0 2px #3677cb12;
        }

        .choice-card input {
            width: 16px;
            height: 16px;
            margin: 2px 0 0;
            accent-color: #2868b8;
        }

        .choice-card strong {
            display: block;
            margin-bottom: 5px;
            color: #243b60;
            font-size: 12px;
        }

        .choice-card span {
            display: block;
            color: #8491a5;
            font-size: 11px;
            line-height: 1.6;
        }

        .form-section {
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #e7edf5;
            border-radius: 13px;
            background: #fbfcff;
        }

        .form-section h3 {
            margin: 0 0 16px;
            color: #244675;
            font-size: 13px;
        }

        .info-note {
            padding: 13px 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #edf5ff;
            color: #315b8d;
            font-size: 12px;
            line-height: 1.7;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(110deg, #174783, #2878ce);
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px #2468b83b;
        }

        .footer {
            padding: 22px;
            color: #8794a8;
            text-align: center;
            font-size: 11px;
        }

        .hidden { display: none !important; }

        @media (max-width: 600px) {
            .navbar { padding: 0 18px; }
            .hero { padding-top: 42px; }
            .form-card { padding: 22px 17px; }
            .choice-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="/" class="brand">SMAKNIS</a>
    <a href="/" class="nav-link">Kembali ke Beranda</a>
</nav>

<section class="hero">
    <small>LAYANAN SEKOLAH</small>
    <h1>Saran & Sarana</h1>
    <p>
        Sampaikan masukan, kritik, atau kebutuhan survei untuk membantu
        meningkatkan kualitas pelayanan dan lingkungan sekolah.
    </p>
</section>

<main class="container">
    <div class="form-card">

        <div class="section-heading">
            <h2>Kirim Pengajuan</h2>
            <p>Lengkapi formulir berikut dengan informasi yang jelas dan benar.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Periksa kembali formulir:</strong>
                <ul style="margin:8px 0 0;padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('saran-sarana.store') }}" method="POST">
            @csrf

            @if(auth()->check() && auth()->user()->role === 'guru')
                <div class="field">
                    <label>Jenis Pengajuan <span class="required">*</span></label>

                    <div class="choice-grid">
                        <label class="choice-card">
                            <input type="radio" name="jenis_pengajuan"
                                value="masukan"
                                {{ old('jenis_pengajuan', 'masukan') === 'masukan' ? 'checked' : '' }}>
                            <div>
                                <strong>Masukan Umum</strong>
                                <span>Mengirim saran, kritik, atau kebutuhan sarana.</span>
                            </div>
                        </label>

                        <label class="choice-card">
                            <input type="radio" name="jenis_pengajuan"
                                value="permintaan_survei"
                                {{ old('jenis_pengajuan') === 'permintaan_survei' ? 'checked' : '' }}>
                            <div>
                                <strong>Permintaan Survei</strong>
                                <span>Mengajukan survei baru kepada Admin.</span>
                            </div>
                        </label>
                    </div>
                </div>
            @else
                <input type="hidden" name="jenis_pengajuan" value="masukan">
            @endif

            <div class="form-section">
                <h3>Informasi Pengirim</h3>

                <div class="field">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="nama"
                        value="{{ old('nama', auth()->user()->nama ?? auth()->user()->name ?? '') }}"
                        maxlength="100" required placeholder="Masukkan nama lengkap">
                </div>

                <div class="field" style="margin-bottom:0">
                    <label>Kelas</label>
                    <select name="kelas">
                        <option value="">Pilih kelas (opsional)</option>
                        @foreach($kelas as $item)
                            <option value="{{ $item->nama_kelas }}"
                                {{ old('kelas', auth()->user()->kelas ?? '') == $item->nama_kelas ? 'selected' : '' }}>
                                {{ $item->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="generalFields"
                class="{{ old('jenis_pengajuan', 'masukan') === 'permintaan_survei' && auth()->check() && auth()->user()->role === 'guru' ? 'hidden' : '' }}">

                <div class="field">
                    <label>Kategori Masukan <span class="required">*</span></label>
                    <select name="kategori" id="kategoriUmum">
                        <option value="">Pilih kategori</option>
                        <option value="saran" {{ old('kategori') === 'saran' ? 'selected' : '' }}>Saran</option>
                        <option value="kritik" {{ old('kategori') === 'kritik' ? 'selected' : '' }}>Kritik</option>
                        <option value="sarana" {{ old('kategori') === 'sarana' ? 'selected' : '' }}>Sarana</option>
                    </select>
                </div>

                <div class="field">
                    <label>Judul Masukan <span class="required">*</span></label>
                    <input type="text" name="judul" id="judulUmum"
                        value="{{ old('jenis_pengajuan') === 'permintaan_survei' ? '' : old('judul') }}"
                        maxlength="150" placeholder="Tuliskan judul masukan">
                </div>

                <div class="field">
                    <label>Isi Masukan <span class="required">*</span></label>
                    <textarea name="pesan" id="pesanUmum"
                        placeholder="Jelaskan masukan, kritik, atau kebutuhan sarana...">{{ old('jenis_pengajuan') === 'permintaan_survei' ? '' : old('pesan') }}</textarea>
                </div>
            </div>

            <div id="surveyFields"
                class="{{ old('jenis_pengajuan') === 'permintaan_survei' && auth()->check() && auth()->user()->role === 'guru' ? '' : 'hidden' }}">

                <div class="info-note">
                    Permintaan ini akan dikirim kepada Admin untuk ditinjau.
                    Jika disetujui, Admin akan membuat survei dan memberikan
                    akses kepada Guru untuk mengelola pertanyaan serta opsi jawaban.
                </div>

                <div class="field">
                    <label>Judul Survei yang Diajukan <span class="required">*</span></label>
                    <input type="text" name="judul" id="judulSurvei"
                        value="{{ old('jenis_pengajuan') === 'permintaan_survei' ? old('judul') : '' }}"
                        maxlength="150" placeholder="Contoh: Survei Evaluasi Pembelajaran">
                </div>

                <div class="field">
                    <label>Kategori Survei <span class="required">*</span></label>
                    <select name="kategori_survei" id="kategoriSurvei">
                        <option value="">Pilih kategori survei</option>
                        @foreach($kategoriSurvei as $kategori)
                            <option value="{{ $kategori->nama }}"
                                {{ old('kategori_survei') === $kategori->nama ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Alasan dan Deskripsi Permintaan <span class="required">*</span></label>
                    <textarea name="pesan" id="pesanSurvei"
                        placeholder="Jelaskan tujuan survei, alasan pengajuan, dan informasi yang ingin diperoleh...">{{ old('jenis_pengajuan') === 'permintaan_survei' ? old('pesan') : '' }}</textarea>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                Kirim Pengajuan
            </button>
        </form>
    </div>
</main>

<div class="footer">
    © {{ date('Y') }} Sistem Survei SMAKNIS. Seluruh hak cipta dilindungi.
</div>

<script>
    const jenisRadios = document.querySelectorAll('input[name="jenis_pengajuan"]');
    const generalFields = document.getElementById('generalFields');
    const surveyFields = document.getElementById('surveyFields');

    const kategoriUmum = document.getElementById('kategoriUmum');
    const judulUmum = document.getElementById('judulUmum');
    const pesanUmum = document.getElementById('pesanUmum');

    const judulSurvei = document.getElementById('judulSurvei');
    const kategoriSurvei = document.getElementById('kategoriSurvei');
    const pesanSurvei = document.getElementById('pesanSurvei');

    function updateForm() {
        const selected = document.querySelector('input[name="jenis_pengajuan"]:checked');
        const isSurvey = selected && selected.value === 'permintaan_survei';

        if (!generalFields || !surveyFields) return;

        generalFields.classList.toggle('hidden', isSurvey);
        surveyFields.classList.toggle('hidden', !isSurvey);

        if (kategoriUmum) kategoriUmum.required = !isSurvey;
        if (judulUmum) judulUmum.required = !isSurvey;
        if (pesanUmum) pesanUmum.required = !isSurvey;

        if (judulSurvei) judulSurvei.required = isSurvey;
        if (kategoriSurvei) kategoriSurvei.required = isSurvey;
        if (pesanSurvei) pesanSurvei.required = isSurvey;
    }

    jenisRadios.forEach(radio => {
        radio.addEventListener('change', updateForm);
    });

    updateForm();
</script>

</body>
</html>