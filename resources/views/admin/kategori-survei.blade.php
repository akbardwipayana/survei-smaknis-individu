<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori Survei - SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f4f7fc; color: #1e293b; }
        .category-page { padding: 8px 5px 35px; }
        .page-header { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:25px; }
        .page-title { font-size:25px; font-weight:800; color:#172554; margin:0 0 7px; }
        .page-subtitle { color:#64748b; font-size:13px; margin:0; }
        .header-label { background:#e8f0ff; color:#2563eb; padding:9px 14px; border-radius:30px; font-size:11px; font-weight:700; white-space:nowrap; }
        .welcome-card { background:linear-gradient(120deg,#1d4ed8,#3b82f6); color:white; border-radius:16px; padding:25px 28px; margin-bottom:22px; box-shadow:0 8px 20px rgba(37,99,235,.15); position:relative; overflow:hidden; }
        .welcome-card::after { content:"▦"; position:absolute; right:30px; top:-18px; font-size:115px; color:rgba(255,255,255,.10); }
        .welcome-card h3 { font-size:19px; font-weight:700; margin-bottom:8px; position:relative; z-index:1; }
        .welcome-card p { font-size:12px; color:#dbeafe; margin:0; max-width:550px; line-height:1.7; position:relative; z-index:1; }
        .summary-card { background:white; border:1px solid #e8edf5; border-radius:14px; padding:20px; display:flex; align-items:center; gap:15px; height:100%; box-shadow:0 3px 12px rgba(15,23,42,.035); }
        .summary-icon { width:48px; height:48px; border-radius:12px; background:#eaf1ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:23px; flex-shrink:0; }
        .summary-label { color:#64748b; font-size:11px; margin-bottom:5px; }
        .summary-number { font-size:25px; font-weight:800; color:#172554; line-height:1; }
        .content-card { background:white; border:1px solid #e8edf5; border-radius:15px; padding:23px; box-shadow:0 3px 12px rgba(15,23,42,.035); margin-bottom:20px; }
        .section-heading { display:flex; align-items:center; gap:11px; margin-bottom:20px; }
        .section-icon { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; background:#eaf1ff; color:#2563eb; font-size:18px; }
        .section-heading h5 { font-size:15px; font-weight:700; color:#1e293b; margin:0 0 4px; }
        .section-heading p { color:#94a3b8; font-size:11px; margin:0; }
        .form-label { color:#334155; font-size:12px; font-weight:700; margin-bottom:8px; }
        .form-control { min-height:45px; border:1px solid #dbe3ef; border-radius:9px; font-size:13px; padding:10px 13px; }
        .form-control:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
        .btn-add { min-height:45px; border:none; border-radius:9px; background:#2563eb; color:white; font-size:12px; font-weight:700; padding:10px 18px; transition:.2s; }
        .btn-add:hover { background:#1d4ed8; color:white; transform:translateY(-1px); }
        .category-count { background:#eaf1ff; color:#2563eb; border-radius:20px; padding:7px 12px; font-size:11px; font-weight:700; }
        .category-list { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
        .category-item { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:15px; border:1px solid #e8edf5; border-radius:11px; background:#fff; transition:.2s; min-width:0; }
        .category-item:hover { border-color:#bfdbfe; background:#f8fbff; transform:translateY(-2px); box-shadow:0 5px 13px rgba(37,99,235,.06); }
        .category-item.inactive { background:#f8fafc; opacity:.82; }
        .category-info { display:flex; align-items:center; gap:11px; min-width:0; }
        .category-icon { width:37px; height:37px; border-radius:10px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:17px; }
        .category-name { font-size:12px; font-weight:700; color:#334155; overflow-wrap:anywhere; }
        .category-description { color:#94a3b8; font-size:10px; margin-top:4px; }
        .status-badge { display:inline-block; margin-top:6px; border-radius:20px; padding:4px 9px; font-size:10px; font-weight:700; }
        .status-active { color:#047857; background:#d1fae5; }
        .status-inactive { color:#64748b; background:#e2e8f0; }
        .category-actions { display:flex; align-items:center; gap:7px; flex-shrink:0; }
        .btn-toggle { min-height:33px; border:1px solid #bfdbfe; border-radius:8px; background:#eff6ff; color:#1d4ed8; padding:6px 10px; font-size:10px; font-weight:700; }
        .btn-toggle:hover { background:#2563eb; border-color:#2563eb; color:white; }
        .btn-toggle.activate { border-color:#a7f3d0; background:#ecfdf5; color:#047857; }
        .btn-toggle.activate:hover { background:#059669; border-color:#059669; color:white; }
        .btn-delete { width:34px; height:34px; flex-shrink:0; border:1px solid #fee2e2; border-radius:8px; background:#fff5f5; color:#dc2626; font-size:15px; transition:.2s; }
        .btn-delete:hover { background:#dc2626; color:white; }
        .btn-guru {
    min-height:33px;
    border:1px solid #a7f3d0;
    border-radius:8px;
    background:#ecfdf5;
    color:#047857;
    padding:6px 10px;
    font-size:10px;
    font-weight:700;
}

.btn-guru:hover {
    background:#059669;
    border-color:#059669;
    color:white;
}

.btn-guru.remove {
    border-color:#fecaca;
    background:#fff1f2;
    color:#be123c;
}

.btn-guru.remove:hover {
    background:#e11d48;
    border-color:#e11d48;
    color:white;
}

.btn-guru:disabled {
    opacity:.55;
    cursor:not-allowed;
}
        .empty-state { text-align:center; padding:45px 15px; color:#94a3b8; border:1px dashed #cbd5e1; border-radius:12px; background:#f8fafc; }
        .empty-icon { font-size:35px; margin-bottom:10px; color:#94a3b8; }
        .empty-state h6 { color:#475569; font-weight:700; font-size:13px; }
        .empty-state p { font-size:11px; margin:0; }
        .page-footer { color:#94a3b8; font-size:10px; text-align:center; padding:12px 0; }

        @media(max-width:900px) {
            .category-list { grid-template-columns:1fr; }
        }

        @media(max-width:768px) {
            .category-page { padding:0 0 25px; }
            .page-header { align-items:flex-start; flex-direction:column; }
            .page-title { font-size:21px; }
            .welcome-card { padding:22px; }
            .content-card { padding:17px; }
            .btn-add { width:100%; }
        }

        @media(max-width:480px) {
            .category-item { align-items:flex-start; flex-direction:column; }
            .category-actions { width:100%; justify-content:flex-end; }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'categories'])

<main class="main">
    <div class="category-page">

        <div class="page-header">
            <div>
                <h2 class="page-title">Manajemen Kategori Survei</h2>
                <p class="page-subtitle">Kelola dan atur kategori survei sekolah SMAKNIS.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
   <a
    href="{{ route('surveys.trash', ['tab' => 'categories']) }}"
    class="btn btn-outline-primary btn-sm"
    style="border-radius:9px;padding:10px 14px;font-size:11px;font-weight:700;"
>
    Pemulihan Data
</a>

    <div class="header-label">ADMINISTRATOR</div>
</div>
        </div>

        @if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('ok') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

        <div class="welcome-card">
            <h3>Pengelolaan Kategori Survei</h3>
            <p>
                Tambahkan kategori baru atau kelola kategori yang sudah tersedia.
                Kategori digunakan untuk mengelompokkan survei berdasarkan bidang
                dan kebutuhan sekolah. Kategori nonaktif tidak dapat dipilih saat membuat survei.
            </p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon">▦</div>
                    <div>
                        <div class="summary-label">Total Kategori</div>
                        <div class="summary-number">{{ $totalKategori ?? $categories->count() }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon">✓</div>
                    <div>
                        <div class="summary-label">Kategori Aktif</div>
                        <div class="summary-number">{{ $totalAktif ?? $categories->where('is_active', true)->count() }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon">Ⅱ</div>
                    <div>
                        <div class="summary-label">Kategori Nonaktif</div>
                        <div class="summary-number">{{ $totalNonaktif ?? $categories->where('is_active', false)->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="section-heading">
                <div class="section-icon">＋</div>
                <div>
                    <h5>Tambah Kategori Baru</h5>
                    <p>Masukkan nama kategori yang ingin ditambahkan.</p>
                </div>
            </div>

            <form action="{{ route('admin.kategori-survei.store') }}" method="POST">
                @csrf

                <div class="row g-3 align-items-end">
                    <div class="col-md-9">
                        <label class="form-label">Nama Kategori</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Contoh: Kedisiplinan Siswa"
                            value="{{ old('nama') }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-add w-100">
                            ＋ Tambah Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div class="section-heading mb-0">
                    <div class="section-icon">▤</div>
                    <div>
                        <h5>Daftar Kategori</h5>
                        <p>Aktifkan atau nonaktifkan kategori sesuai kebutuhan.</p>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
    <span class="category-count">
        {{ $categories->count() }} Kategori Admin
    </span>

    <span class="category-count">
        {{ $totalKategoriGuru ?? 0 }} Kategori Guru
    </span>
</div>
            </div>

            @if($categories->isNotEmpty())
                <div class="category-list">

                    @foreach($categories as $category)
                        <div class="category-item {{ $category->is_active ? '' : 'inactive' }}">

                            <div class="category-info">
                                <div class="category-icon">▦</div>

                                <div>
                                    <div class="category-name">{{ $category->nama }}</div>
                                    <div class="category-description">Kategori survei SMAKNIS</div>

                                    @if($category->is_active)
                                        <span class="status-badge status-active">● Aktif</span>
                                    @else
                                        <span class="status-badge status-inactive">● Tidak Aktif</span>
                                    @endif
                                </div>
                            </div>

                            <div class="category-actions">

                                {{-- TAMBAH / KELUARKAN KATEGORI DARI GURU --}}
@if(in_array($category->id, $guruCategoryIds ?? []))

    <form
        action="{{ route('admin.kategori-survei.remove-guru', $category->id) }}"
        method="POST"
        class="form-konfirmasi"
        data-title="Keluarkan dari Guru?"
        data-message="Kategori {{ $category->nama }} akan dikeluarkan dari daftar Guru. Kategori asli Admin dan survei yang sudah ada tidak dihapus."
        data-button="Ya, Keluarkan"
        data-type="warning"
    >
        @csrf
        @method('DELETE')

        <button type="submit" class="btn-guru remove">
            Keluarkan dari Guru
        </button>
    </form>

@elseif($category->is_active)

    <form
        action="{{ route('admin.kategori-survei.add-guru', $category->id) }}"
        method="POST"
        class="form-konfirmasi"
        data-title="Tambahkan ke Guru?"
        data-message="Kategori {{ $category->nama }} akan ditambahkan ke daftar kategori Guru."
        data-button="Ya, Tambahkan"
        data-type="question"
    >
        @csrf

        <button type="submit" class="btn-guru">
            + Tambahkan ke Guru
        </button>
    </form>

@else

    <button type="button" class="btn-guru" disabled title="Aktifkan kategori terlebih dahulu">
        Kategori Nonaktif
    </button>

@endif

                                {{-- KONFIRMASI AKTIF / NONAKTIF --}}
                                <form
                                    action="{{ route('admin.kategori-survei.toggle', $category->id) }}"
                                    method="POST"
                                    class="form-konfirmasi"
                                    data-title="{{ $category->is_active ? 'Nonaktifkan Kategori?' : 'Aktifkan Kategori?' }}"
                                    data-message="Yakin ingin {{ $category->is_active ? 'menonaktifkan' : 'mengaktifkan' }} kategori {{ $category->nama }}?"
                                    data-button="{{ $category->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}"
                                    data-type="warning"
                                >
                                    @csrf
                                    @method('PATCH')

                                    @if($category->is_active)
                                        <button type="submit" class="btn-toggle">
                                            Nonaktifkan
                                        </button>
                                    @else
                                        <button type="submit" class="btn-toggle activate">
                                            Aktifkan
                                        </button>
                                    @endif
                                </form>

                                {{-- KONFIRMASI HAPUS --}}
                                <form
                                    action="{{ route('admin.kategori-survei.destroy', $category->id) }}"
                                    method="POST"
                                    class="form-konfirmasi"
                                    data-title="Hapus Kategori?"
                                    data-message="Yakin ingin menghapus kategori {{ $category->nama }}? Kategori yang masih digunakan survei tidak dapat dihapus."
                                    data-button="Ya, Hapus"
                                    data-type="warning"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete" title="Hapus kategori">
                                        ✕
                                    </button>
                                </form>

                            </div>
                        </div>
                    @endforeach

                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">▦</div>
                    <h6>Belum Ada Kategori</h6>
                    <p>Silakan tambahkan kategori survei melalui formulir di atas.</p>
                </div>
            @endif
        </div>

        <div class="page-footer">
            Sistem Informasi Survei Sekolah SMAKNIS
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.form-konfirmasi').forEach(function (form) {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const title = form.dataset.title;
            const message = form.dataset.message;
            const buttonText = form.dataset.button;
            const iconType = form.dataset.type || 'warning';

            if (typeof Swal === 'undefined') {
                if (confirm(message)) {
                    form.submit();
                }
                return;
            }

            Swal.fire({
                title: title,
                text: message,
                icon: iconType,
                showCancelButton: true,
                confirmButtonText: buttonText,
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'rounded-4'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

    });

});
</script>

</body>
</html>