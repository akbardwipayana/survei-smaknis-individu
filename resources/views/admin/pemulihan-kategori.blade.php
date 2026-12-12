<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemulihan Kategori - SMAKNIS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f7fc;
            color: #1e293b;
        }

        .recovery-page {
            padding: 8px 5px 35px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-icon {
            width: 54px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #e8f0ff;
            font-size: 27px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 800;
            color: #172554;
            margin: 0 0 7px;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 12px;
            margin: 0;
        }

        .btn-back {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 17px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-back:hover {
            background: #1d4ed8;
            color: white;
        }

        .summary-card {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 19px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 90px;
            box-shadow: 0 3px 12px rgba(15,23,42,.035);
        }

        .summary-label {
            color: #64748b;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .summary-number {
            font-size: 27px;
            font-weight: 800;
            color: #1d4ed8;
            line-height: 1;
        }

        .summary-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            font-size: 22px;
        }

        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            border-radius: 11px;
            padding: 17px 19px;
            margin: 22px 0;
            display: flex;
            gap: 13px;
            align-items: flex-start;
        }

        .info-icon {
            font-size: 20px;
            flex-shrink: 0;
        }

        .info-box strong {
            font-size: 12px;
            display: block;
            margin-bottom: 5px;
        }

        .info-box p {
            font-size: 11px;
            line-height: 1.7;
            margin: 0;
        }

        .content-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15,23,42,.035);
        }

        .content-heading {
            padding: 19px 21px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .content-heading h5 {
            font-size: 14px;
            font-weight: 700;
            margin: 0 0 5px;
            color: #172554;
        }

        .content-heading p {
            color: #94a3b8;
            font-size: 11px;
            margin: 0;
        }

        .count-badge {
            background: #eff6ff;
            color: #2563eb;
            border-radius: 20px;
            padding: 7px 12px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .category-list {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .category-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px;
            border: 1px solid #e8edf5;
            border-radius: 11px;
            background: white;
            transition: .2s;
        }

        .category-item:hover {
            border-color: #bfdbfe;
            background: #f8fbff;
        }

        .category-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .category-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #eff6ff;
            font-size: 20px;
            flex-shrink: 0;
        }

        .category-name {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            overflow-wrap: anywhere;
        }

        .category-date {
            color: #94a3b8;
            font-size: 10px;
            margin-top: 5px;
        }

        .category-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .btn-restore {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 10px;
            font-weight: 700;
        }

        .btn-restore:hover {
            background: #059669;
            color: white;
            border-color: #059669;
        }

        .btn-permanent {
            background: #fff5f5;
            color: #dc2626;
            border: 1px solid #fee2e2;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 10px;
            font-weight: 700;
        }

        .btn-permanent:hover {
            background: #dc2626;
            color: white;
            border-color: #dc2626;
        }

        .empty-state {
            text-align: center;
            padding: 60px 15px;
        }

        .empty-icon {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 15px;
        }

        .empty-state h6 {
            color: #172554;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 11px;
            margin: 0;
        }

        .alert {
            font-size: 12px;
            border-radius: 9px;
        }

        .pagination {
            justify-content: center;
            padding-bottom: 20px;
        }

        .page-footer {
            color: #94a3b8;
            font-size: 10px;
            text-align: center;
            padding: 18px 0;
        }

        @media(max-width: 768px) {
            .recovery-page {
                padding: 0 0 25px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 21px;
            }

            .btn-back {
                width: 100%;
                text-align: center;
            }

            .category-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .category-actions {
                width: 100%;
            }

            .category-actions form {
                flex: 1;
            }

            .category-actions button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'category-trash'])

<main class="main">
    <div class="recovery-page">

        <div class="page-header">
            <div class="header-left">
                <div class="header-icon">♻️</div>
                <div>
                    <h2 class="page-title">Pemulihan Kategori</h2>
                    <p class="page-subtitle">
                        Kelola dan pulihkan kategori survei yang telah dihapus dari sistem.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.kategori-survei') }}" class="btn-back">
                ← Kembali ke Kategori Survei
            </a>
        </div>

        @if(session('ok'))
            <div class="alert alert-success">
                ✓ {{ session('ok') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                ⚠ {{ session('error') }}
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="summary-card">
                    <div>
                        <div class="summary-label">
                            Total Kategori di Tempat Sampah
                        </div>
                        <div class="summary-number">
                            {{ $totalTerhapus }}
                        </div>
                    </div>
                    <div class="summary-icon">🗑️</div>
                </div>
            </div>
        </div>

        <div class="info-box">
            <div class="info-icon">ℹ️</div>
            <div>
                <strong>Informasi Pemulihan Kategori</strong>
                <p>
                    Kategori yang dihapus masih tersimpan di tempat sampah dan dapat dipulihkan.
                    Pemulihan akan mengembalikan kategori ke daftar kategori aktif sistem.
                    Jika dihapus secara permanen, kategori tidak dapat dikembalikan.
                    Pastikan kategori yang dihapus permanen tidak lagi dibutuhkan.
                </p>
            </div>
        </div>

        <div class="content-card">

            <div class="content-heading">
                <div>
                    <h5>Daftar Kategori Terhapus</h5>
                    <p>Kategori yang pernah dihapus oleh administrator.</p>
                </div>

                <span class="count-badge">
                    {{ $categories->total() }} Kategori
                </span>
            </div>

            @if($categories->count() > 0)

                <div class="category-list">

                    @foreach($categories as $category)

                        <div class="category-item">

                            <div class="category-info">
                                <div class="category-icon">▦</div>

                                <div>
                                    <div class="category-name">
                                        {{ $category->nama }}
                                    </div>

                                    <div class="category-date">
                                        Dihapus:
                                        {{ $category->deleted_at?->format('d-m-Y H:i') ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="category-actions">

                                <form
                                    action="{{ route('admin.kategori-survei.restore', $category->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Pulihkan kategori {{ addslashes($category->nama) }}?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn-restore">
                                        ↶ Pulihkan
                                    </button>
                                </form>

                                <form
                                    action="{{ route('admin.kategori-survei.force-delete', $category->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('PERINGATAN! Kategori {{ addslashes($category->nama) }} akan dihapus permanen dan tidak bisa dikembalikan. Lanjutkan?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-permanent">
                                        ✕ Hapus Permanen
                                    </button>
                                </form>

                            </div>
                        </div>

                    @endforeach

                </div>

                <div class="px-3">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>

            @else

                <div class="empty-state">
                    <div class="empty-icon">🗑️</div>
                    <h6>Tempat Sampah Masih Kosong</h6>
                    <p>
                        Belum ada kategori yang dihapus.
                        Semua kategori masih tersimpan dengan aman.
                    </p>
                </div>

            @endif

        </div>

        <div class="page-footer">
            Sistem Informasi Survei Sekolah SMAKNIS
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>