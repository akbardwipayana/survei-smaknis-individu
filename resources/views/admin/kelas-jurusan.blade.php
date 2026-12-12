<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelas & Jurusan | SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f4f7fc;
            color: #25344b;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .main {
            margin-left: 218px;
            padding: 32px;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 27px;
        }

        .page-header h2 {
            color: #173b70;
            font-weight: 750;
            font-size: 27px;
            margin-bottom: 7px;
        }

        .page-header p {
            color: #8190a5;
            font-size: 14px;
            margin: 0;
        }

        .header-icon {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e3edff;
            color: #2459a6;
            font-size: 23px;
        }

        .stat-card {
            background: #fff;
            padding: 21px;
            border-radius: 15px;
            border: 1px solid #edf1f7;
            box-shadow: 0 4px 15px rgba(31, 59, 100, .045);
            display: flex;
            align-items: center;
            gap: 16px;
            height: 100%;
        }

        .stat-icon {
            width: 49px;
            height: 49px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .icon-blue { background: #e8f0ff; color: #2860ad; }
        .icon-green { background: #e5f8ef; color: #15945c; }

        .stat-label {
            color: #8290a3;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .stat-number {
            color: #193b6b;
            font-size: 25px;
            font-weight: 750;
            line-height: 1.2;
        }

        .content-card {
            background: #fff;
            border: 1px solid #edf1f7;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(31, 59, 100, .045);
            overflow: hidden;
            height: 100%;
        }

        .card-heading {
            padding: 21px 23px;
            border-bottom: 1px solid #edf1f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .heading-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .heading-icon {
            width: 39px;
            height: 39px;
            border-radius: 11px;
            background: #eaf1ff;
            color: #2459a6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-heading h5 {
            color: #173b70;
            font-size: 16px;
            font-weight: 750;
            margin: 0 0 3px;
        }

        .card-heading small {
            color: #91a0b3;
            font-size: 12px;
        }

        .card-body-custom { padding: 23px; }

        .form-label {
            color: #43536a;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            min-height: 43px;
            border: 1px solid #dfe6f0;
            border-radius: 9px;
            font-size: 13px;
            color: #334155;
            box-shadow: none !important;
        }

        .form-control:focus, .form-select:focus {
            border-color: #5d91d8;
        }

        .btn-add {
            min-height: 43px;
            background: #2459a6;
            color: #fff;
            border: 0;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 650;
            padding: 0 17px;
        }

        .btn-add:hover { background: #194783; color: white; }

        .table { margin-bottom: 0; }

        .table thead th {
            background: #f6f8fc;
            color: #718096;
            font-size: 11px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 14px 12px;
            border-bottom: 1px solid #e9eef5;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 13px 12px;
            vertical-align: middle;
            border-color: #edf1f6;
            font-size: 13px;
        }

        .table tbody tr:hover { background: #f9fbff; }

        .number-badge {
            width: 27px;
            height: 27px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
            background: #edf3ff;
            color: #2459a6;
            font-size: 11px;
            font-weight: 700;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: white;
            font-size: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .edit-btn { color: #2563a9; }
        .edit-btn:hover { background: #eaf2ff; }

        .save-btn { color: #15945c; }
        .save-btn:hover { background: #e5f8ef; }

        .cancel-btn { color: #64748b; }
        .cancel-btn:hover { background: #f1f5f9; }

        .delete-btn { color: #dc4545; }
        .delete-btn:hover { background: #fff0f0; }

        .empty-data {
            padding: 35px 15px !important;
            text-align: center;
            color: #9aa8b9;
        }

        .empty-data i {
            font-size: 27px;
            display: block;
            margin-bottom: 10px;
            color: #bdc9d8;
        }

        .alert {
            border: 0;
            border-radius: 11px;
            font-size: 13px;
        }

        .section-caption {
            color: #91a0b3;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .edit-field {
            background: #f8fafc;
            border-color: transparent;
            color: #263b58;
            font-weight: 600;
            cursor: default;
        }

        .edit-field:disabled {
            opacity: 1;
            background: #f8fafc;
            color: #263b58;
        }

        .edit-field.is-editing {
            background: #fff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #2563eb12 !important;
            cursor: text;
        }

        .edit-select:disabled {
            opacity: 1;
            background-color: #f8fafc;
            color: #263b58;
        }

        .edit-select.is-editing {
            background-color: white;
            border-color: #2563eb;
        }

        .table-responsive { border-radius: 0 0 15px 15px; }

        .action-group {
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        @media (max-width: 992px) {
            .main { padding: 23px; }
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 18px;
            }

            .page-header h2 { font-size: 22px; }
            .card-body-custom { padding: 17px; }
            .card-heading { padding: 17px; }
        }

        /* DARK MODE */
        html[data-guru-theme="dark"] body {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .page-header h2,
        html[data-guru-theme="dark"] .card-heading h5,
        html[data-guru-theme="dark"] .stat-number {
            color: #f1f5f9;
        }

        html[data-guru-theme="dark"] .page-header p,
        html[data-guru-theme="dark"] .card-heading small,
        html[data-guru-theme="dark"] .section-caption,
        html[data-guru-theme="dark"] .stat-label {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .stat-card,
        html[data-guru-theme="dark"] .content-card {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .card-heading,
        html[data-guru-theme="dark"] .table tbody td {
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .table thead th {
            background: #263449;
            color: #cbd5e1;
            border-color: #334155;
        }

        html[data-guru-theme="dark"] .table tbody tr:hover {
            background: #263449;
        }

        html[data-guru-theme="dark"] .edit-field:disabled {
            background: #263449;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .edit-field.is-editing,
        html[data-guru-theme="dark"] .edit-select.is-editing {
            background: #0f172a;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .form-control,
        html[data-guru-theme="dark"] .form-select {
            background-color: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] .action-btn {
            background: #1e293b;
            border-color: #475569;
        }

        html[data-guru-theme="dark"] .action-btn:hover {
            background: #334155;
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'classes'])

<div class="main">

    <div class="page-header">
        <div>
            <h2>Kelas & Jurusan</h2>
            <p>Kelola data kelas dan program keahlian siswa SMAKNIS.</p>
        </div>

        <div class="header-icon">
            <i class="fa-solid fa-school"></i>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fa-solid fa-triangle-exclamation me-2"></i>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                    <div class="stat-label">Total Jurusan</div>
                    <div class="stat-number">{{ $jurusans->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <div class="stat-label">Total Kelas</div>
                    <div class="stat-number">{{ $kelas->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- DATA JURUSAN --}}
        <div class="col-xl-5">
            <div class="content-card">

                <div class="card-heading">
                    <div class="heading-left">
                        <div class="heading-icon">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <div>
                            <h5>Data Jurusan</h5>
                            <small>Daftar program keahlian sekolah</small>
                        </div>
                    </div>

                    <span class="badge rounded-pill text-bg-light">
                        {{ $jurusans->count() }} Data
                    </span>
                </div>

                <div class="card-body-custom">
                    <p class="section-caption">
                        Tambahkan jurusan baru ke dalam sistem.
                    </p>

                    <form action="{{ route('admin.kelas-jurusan.store-jurusan') }}"
                          method="POST" class="mb-4">
                        @csrf

                        <label class="form-label">Nama Jurusan</label>

                        <div class="d-flex gap-2">
                            <input type="text"
                                   name="nama_jurusan"
                                   class="form-control"
                                   placeholder="Contoh: Rekayasa Perangkat Lunak"
                                   value="{{ old('nama_jurusan') }}"
                                   required>

                            <button type="submit" class="btn-add text-nowrap">
                                <i class="fa-solid fa-plus me-1"></i> Tambah
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Jurusan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($jurusans as $index => $jurusan)
                                <tr>
                                    <td class="ps-4">
                                        <span class="number-badge">{{ $index + 1 }}</span>
                                    </td>

                                    <td>
                                        <form id="jurusan-{{ $jurusan->id }}"
                                              action="{{ route('admin.kelas-jurusan.update-jurusan', $jurusan->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')

                                            <input type="text"
                                                   name="nama_jurusan"
                                                   class="form-control form-control-sm edit-field"
                                                   value="{{ $jurusan->nama_jurusan }}"
                                                   data-original="{{ $jurusan->nama_jurusan }}"
                                                   disabled required>
                                        </form>
                                    </td>

                                    <td>
                                        <div class="action-group">

                                            <button type="button"
                                                    class="action-btn edit-btn"
                                                    id="edit-jurusan-{{ $jurusan->id }}"
                                                    onclick="enableEdit('jurusan-{{ $jurusan->id }}')"
                                                    title="Edit jurusan">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>

                                            <button type="submit"
                                                    form="jurusan-{{ $jurusan->id }}"
                                                    class="action-btn save-btn d-none"
                                                    id="save-jurusan-{{ $jurusan->id }}"
                                                    title="Simpan perubahan">
                                                <i class="fa-solid fa-floppy-disk"></i>
                                            </button>

                                            <button type="button"
                                                    class="action-btn cancel-btn d-none"
                                                    id="cancel-jurusan-{{ $jurusan->id }}"
                                                    onclick="cancelEdit('jurusan-{{ $jurusan->id }}')"
                                                    title="Batalkan edit">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>

                                            <form action="{{ route('admin.kelas-jurusan.destroy-jurusan', $jurusan->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus jurusan ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="action-btn delete-btn"
                                                        title="Hapus jurusan">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-data">
                                        <i class="fa-solid fa-folder-open"></i>
                                        Belum ada data jurusan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        {{-- DATA KELAS --}}
        <div class="col-xl-7">
            <div class="content-card">

                <div class="card-heading">
                    <div class="heading-left">
                        <div class="heading-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <h5>Data Kelas</h5>
                            <small>Daftar kelas berdasarkan jurusan</small>
                        </div>
                    </div>

                    <span class="badge rounded-pill text-bg-light">
                        {{ $kelas->count() }} Data
                    </span>
                </div>

                <div class="card-body-custom">
                    <p class="section-caption">
                        Masukkan nama kelas dan pilih jurusannya.
                    </p>

                    <form action="{{ route('admin.kelas-jurusan.store-kelas') }}"
                          method="POST" class="mb-4">
                        @csrf

                        <div class="row g-2">
                            <div class="col-md-5">
                                <label class="form-label">Nama Kelas</label>
                                <input type="text"
                                       name="nama_kelas"
                                       class="form-control"
                                       placeholder="Contoh: X RPL 1"
                                       value="{{ old('nama_kelas') }}"
                                       required>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label">Jurusan</label>
                                <select name="jurusan_id" class="form-select" required>
                                    <option value="">Pilih Jurusan</option>
                                    @foreach($jurusans as $jurusan)
                                        <option value="{{ $jurusan->id }}"
                                            {{ old('jurusan_id') == $jurusan->id ? 'selected' : '' }}>
                                            {{ $jurusan->nama_jurusan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn-add w-100">
                                    <i class="fa-solid fa-plus"></i> Tambah
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Kelas</th>
                                <th>Jurusan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($kelas as $index => $item)
                                <tr>
                                    <td class="ps-4">
                                        <span class="number-badge">{{ $index + 1 }}</span>
                                    </td>

                                    <td>
                                        <form id="kelas-{{ $item->id }}"
                                              action="{{ route('admin.kelas-jurusan.update-kelas', $item->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')

                                            <input type="text"
                                                   name="nama_kelas"
                                                   class="form-control form-control-sm edit-field"
                                                   value="{{ $item->nama_kelas }}"
                                                   data-original="{{ $item->nama_kelas }}"
                                                   disabled required>
                                        </form>
                                    </td>

                                    <td>
                                        <select name="jurusan_id"
                                                form="kelas-{{ $item->id }}"
                                                class="form-select form-select-sm edit-field edit-select"
                                                data-original="{{ $item->jurusan_id }}"
                                                disabled required>
                                            @foreach($jurusans as $jurusan)
                                                <option value="{{ $jurusan->id }}"
                                                    {{ $item->jurusan_id == $jurusan->id ? 'selected' : '' }}>
                                                    {{ $jurusan->nama_jurusan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td>
                                        <div class="action-group">

                                            <button type="button"
                                                    class="action-btn edit-btn"
                                                    id="edit-kelas-{{ $item->id }}"
                                                    onclick="enableEdit('kelas-{{ $item->id }}')"
                                                    title="Edit kelas">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>

                                            <button type="submit"
                                                    form="kelas-{{ $item->id }}"
                                                    class="action-btn save-btn d-none"
                                                    id="save-kelas-{{ $item->id }}"
                                                    title="Simpan perubahan">
                                                <i class="fa-solid fa-floppy-disk"></i>
                                            </button>

                                            <button type="button"
                                                    class="action-btn cancel-btn d-none"
                                                    id="cancel-kelas-{{ $item->id }}"
                                                    onclick="cancelEdit('kelas-{{ $item->id }}')"
                                                    title="Batalkan edit">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>

                                            <form action="{{ route('admin.kelas-jurusan.destroy-kelas', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="action-btn delete-btn"
                                                        title="Hapus kelas">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-data">
                                        <i class="fa-solid fa-folder-open"></i>
                                        Belum ada data kelas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

    <div class="text-center mt-4">
        <small class="text-secondary">
            SMAKNIS &copy; {{ date('Y') }} - Sistem Informasi Survei Sekolah
        </small>
    </div>

</div>

<script>
    function enableEdit(formId) {
        const form = document.getElementById(formId);

        if (!form) return;

        const fields = document.querySelectorAll(
            '[form="' + formId + '"], #' + formId + ' input, #' + formId + ' select'
        );

        fields.forEach(field => {
            field.disabled = false;
            field.classList.add('is-editing');
        });

        const prefix = formId.startsWith('jurusan-') ? 'jurusan' : 'kelas';
        const id = formId.replace(prefix + '-', '');

        document.getElementById('edit-' + prefix + '-' + id).classList.add('d-none');
        document.getElementById('save-' + prefix + '-' + id).classList.remove('d-none');
        document.getElementById('cancel-' + prefix + '-' + id).classList.remove('d-none');

        const firstInput = form.querySelector('input');
        if (firstInput) firstInput.focus();
    }

    function cancelEdit(formId) {
        const form = document.getElementById(formId);

        if (!form) return;

        form.reset();

        const fields = document.querySelectorAll(
            '[form="' + formId + '"], #' + formId + ' input, #' + formId + ' select'
        );

        fields.forEach(field => {
            field.disabled = true;
            field.classList.remove('is-editing');
        });

        const prefix = formId.startsWith('jurusan-') ? 'jurusan' : 'kelas';
        const id = formId.replace(prefix + '-', '');

        document.getElementById('edit-' + prefix + '-' + id).classList.remove('d-none');
        document.getElementById('save-' + prefix + '-' + id).classList.add('d-none');
        document.getElementById('cancel-' + prefix + '-' + id).classList.add('d-none');
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>