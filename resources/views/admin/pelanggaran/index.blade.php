<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102B50">
    <title>Pelanggaran Siswa - SMAKNIS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fc;
            color: #243247;
            min-height: 100vh;
        }

        .main {
            margin-left: 260px;
            padding: 30px 28px;
            max-width: 1800px;
        }

        .topbar {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .heading-icon {
            width: 50px;
            height: 50px;
            display: grid;
            place-items: center;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 15px;
            font-size: 23px;
        }

        h1 {
            color: #102b50;
            font-size: 25px;
            margin-bottom: 5px;
        }

        .topbar p {
            color: #78879b;
            font-size: 13px;
        }

        .intro {
            background: linear-gradient(115deg, #102b50, #173f83, #2563eb);
            color: white;
            border-radius: 17px;
            padding: 26px 28px;
            margin-bottom: 22px;
            box-shadow: 0 8px 22px rgba(30, 64, 175, .13);
        }

        .intro h2 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .intro p {
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.8;
            max-width: 800px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 17px;
            font-size: 13px;
            line-height: 1.6;
        }

        .alert.success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .alert.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert.validation {
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid #fed7aa;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 22px;
        }

        .summary-card {
            position: relative;
            background: white;
            border: 1px solid #e5eaf2;
            border-radius: 15px;
            padding: 21px;
            min-height: 112px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        }

        .summary-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #2563eb;
        }

        .summary-card.orange::before {
            background: #f59e0b;
        }

        .summary-card.green::before {
            background: #16a34a;
        }

        .summary-card p {
            color: #718096;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            color: #1d4ed8;
            font-size: 29px;
        }

        .summary-card.orange h2 {
            color: #d97706;
        }

        .summary-card.green h2 {
            color: #15803d;
        }

        .section {
            background: white;
            border: 1px solid #e5eaf2;
            border-radius: 16px;
            margin-bottom: 22px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .035);
        }

        .section-header {
            padding: 21px 23px;
            border-bottom: 1px solid #e9edf4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .section-header h2 {
            color: #102b50;
            font-size: 17px;
            margin-bottom: 6px;
        }

        .section-header p {
            color: #8291a8;
            font-size: 12px;
            line-height: 1.6;
        }

        .count-badge {
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 20px;
            padding: 8px 13px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .section-body {
            padding: 22px;
        }

        .notice {
            padding: 13px 16px;
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 19px;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 19px;
        }

        .filters input,
        .filters select {
            flex: 1;
            min-width: 180px;
            padding: 12px 13px;
            border: 1px solid #dce3ed;
            border-radius: 9px;
            background: white;
            color: #334155;
            outline: none;
            font-size: 12px;
        }

        .filters input:focus,
        .filters select:focus,
        .action-form input:focus,
        .action-form select:focus,
        .action-form textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .10);
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 15px;
            border: none;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s;
        }

        .button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .button.dark {
            background: #334155;
        }

        .button.dark:hover {
            background: #1e293b;
        }

        .button.green {
            background: #15803d;
        }

        .button.green:hover {
            background: #166534;
        }

        .button.light {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
        }

        .button.light:hover {
            background: #dbeafe;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e5eaf2;
            border-radius: 11px;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        th {
            background: #f1f6fd;
            color: #23436e;
            text-align: left;
            font-size: 11px;
            white-space: nowrap;
            font-weight: 700;
        }

        th, td {
            padding: 15px 13px;
            border-bottom: 1px solid #edf0f5;
            font-size: 12px;
            vertical-align: middle;
        }

        td {
            color: #536174;
            line-height: 1.6;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        .student-name {
            color: #18365d;
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
        }

        .student-sub {
            color: #94a3b8;
            font-size: 10px;
        }

        .survey-name {
            max-width: 260px;
            color: #475569;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            background: #fef3c7;
            color: #92400e;
            white-space: nowrap;
        }

        .status.ditangani {
            background: #dbeafe;
            color: #1e40af;
        }

        .status.selesai {
            background: #dcfce7;
            color: #166534;
        }

        .status.perlu_verifikasi {
            background: #fff7ed;
            color: #c2410c;
        }

        .decision-text {
            max-width: 180px;
            overflow-wrap: anywhere;
        }

        .action-button {
            padding: 9px 12px;
            font-size: 10px;
        }

        .empty {
            padding: 55px 20px;
            text-align: center;
            color: #8291a8;
        }

        .empty-icon {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: #334155;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .empty p {
            font-size: 12px;
            line-height: 1.6;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 21px;
        }

        .pagination a,
        .pagination span {
            padding: 9px 13px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            text-decoration: none;
            color: #1e3a8a;
            background: white;
            font-size: 11px;
        }

        .pagination .current {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            padding: 22px;
            font-size: 11px;
        }

        /* Modal penanganan */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(15, 23, 42, .58);
            backdrop-filter: blur(4px);
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-card {
            width: 100%;
            max-width: 530px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            border-radius: 17px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, .25);
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 21px 23px;
            border-bottom: 1px solid #e9edf4;
        }

        .modal-header h2 {
            color: #102b50;
            font-size: 17px;
            margin-bottom: 6px;
        }

        .modal-header p {
            color: #8291a8;
            font-size: 11px;
            line-height: 1.6;
        }

        .modal-close {
            border: none;
            background: #f1f5f9;
            color: #475569;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 19px;
        }

        .modal-body {
            padding: 22px 23px;
        }

        .student-info {
            background: #f3f7fd;
            border: 1px solid #e1eaf7;
            border-radius: 11px;
            padding: 13px 15px;
            margin-bottom: 19px;
        }

        .student-info strong {
            display: block;
            color: #18365d;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .student-info span {
            color: #718096;
            font-size: 11px;
            line-height: 1.6;
        }

        .action-form {
            display: grid;
            gap: 9px;
        }

        .action-form label {
            color: #475569;
            font-size: 11px;
            font-weight: bold;
            margin-top: 5px;
        }

        .action-form select,
        .action-form input,
        .action-form textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dce3ed;
            border-radius: 9px;
            background: white;
            color: #334155;
            font-size: 12px;
            outline: none;
        }

        .action-form textarea {
            min-height: 105px;
            resize: vertical;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 12px;
            padding-top: 16px;
            border-top: 1px solid #edf0f5;
        }

        @media(max-width: 900px) {
            .main {
                margin-left: 0;
                padding: 22px 16px;
            }
        }

        @media(max-width: 700px) {
            .main {
                padding: 18px 13px;
            }

            h1 {
                font-size: 21px;
            }

            .intro {
                padding: 21px;
            }

            .summary {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .summary-card {
                min-height: 95px;
            }

            .section-body {
                padding: 14px;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .filters input,
            .filters select,
            .filters .button {
                width: 100%;
            }

            .section-header {
                padding: 16px;
            }

            .modal-card {
                max-height: 94vh;
            }

            .modal-header,
            .modal-body {
                padding: 17px;
            }
        }

        @media print {
            body {
                background: white;
            }

            .sidebar,
            .filters,
            .pagination,
            .footer,
            .action-column,
            .modal-overlay,
            .notice {
                display: none !important;
            }

            .main {
                margin: 0 !important;
                padding: 0 !important;
                max-width: none;
            }

            .section,
            .summary-card {
                box-shadow: none;
                break-inside: avoid;
            }

            table {
                min-width: 0;
            }

            th, td {
                font-size: 9px;
                padding: 8px;
            }
        }
    </style>
</head>

<body>

@include('layouts.sidebar', ['active' => 'violations'])

<main class="main">

    <header class="topbar">
        <div class="heading-icon">⚠</div>
        <div>
            <h1>Pelanggaran Siswa</h1>
            <p>Pemantauan pengisian survei wajib siswa SMAKNIS.</p>
        </div>
    </header>

    <section class="intro">
        <h2>Pusat Pemantauan Pengisian Survei</h2>
        <p>
            Sistem mencatat siswa yang belum mengisi survei wajib setelah
            melewati batas waktu. Admin dapat memeriksa setiap catatan,
            menentukan tindak lanjut, dan menyimpan hasil penanganan.
        </p>
    </section>

    @if(session('ok'))
        <div class="alert success">{{ session('ok') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert validation">
            <strong>Data belum berhasil disimpan:</strong>
            <ul style="margin: 7px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="summary">
        <div class="summary-card">
            <p>Total Catatan Pelanggaran</p>
            <h2>{{ $totalPelanggaran }}</h2>
        </div>

        <div class="summary-card orange">
            <p>Menunggu Ditinjau</p>
            <h2>{{ $menunggu }}</h2>
        </div>

        <div class="summary-card green">
            <p>Sudah Ditangani / Selesai</p>
            <h2>{{ $ditangani }}</h2>
        </div>
    </div>

    <section class="section">
        <div class="section-header">
            <div>
                <h2>Daftar Catatan Pelanggaran</h2>
                <p>Periksa siswa dan atur keputusan tindak lanjut melalui tombol penanganan.</p>
            </div>
            <span class="count-badge">{{ $violations->total() }} Data</span>
        </div>

        <div class="section-body">

            <div class="notice">
                <strong>Informasi:</strong>
                Sistem hanya mendeteksi dan mencatat pelanggaran.
                Jenis tindak lanjut, status penanganan, dan catatan pemeriksaan
                ditentukan oleh Admin.
            </div>

            <form method="GET" action="{{ route('admin.pelanggaran.index') }}" class="filters">
                <input
                    type="text"
                    name="cari"
                    placeholder="Cari nama, NIS, atau survei..."
                    value="{{ request('cari') }}"
                >

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected(request('status') == 'menunggu')>Menunggu</option>
                    <option value="perlu_verifikasi" @selected(request('status') == 'perlu_verifikasi')>Perlu Verifikasi</option>
                    <option value="ditangani" @selected(request('status') == 'ditangani')>Ditangani</option>
                    <option value="selesai" @selected(request('status') == 'selesai')>Selesai</option>
                </select>

                <button type="submit" class="button">Terapkan</button>
                <a href="{{ route('admin.pelanggaran.index') }}" class="button dark">Reset</a>
                <button type="button" class="button dark" onclick="window.print()">Cetak</button>
            </form>

            @if($violations->isEmpty())
                <div class="empty">
                    <div class="empty-icon">📋</div>
                    <h3>Belum Ada Catatan Pelanggaran</h3>
                    <p>Belum ada data yang sesuai dengan pencarian atau filter.</p>
                </div>
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
                                <th>Kelas</th>
                                <th>Survei</th>
                                <th>Tanggal Terdeteksi</th>
                                <th>Status</th>
                                <th>Jenis Tindak Lanjut</th>
                                <th>Penanganan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($violations as $violation)
                                @php
                                    $status = $violation->status_penanganan;

                                    $statusTampil = $status === 'perlu_verifikasi'
                                        ? 'Perlu Verifikasi'
                                        : ucfirst(str_replace('_', ' ', $status));

                                    $modalId = 'penanganan-' . $violation->id;
                                @endphp

                                <tr>
                                    <td>
                                        {{ ($violations->currentPage() - 1) * $violations->perPage() + $loop->iteration }}
                                    </td>

                                    <td>
                                        <span class="student-name">{{ $violation->nama_siswa }}</span>
                                        <span class="student-sub">Data siswa SMAKNIS</span>
                                    </td>

                                    <td>{{ $violation->nis ?? '-' }}</td>
                                    <td>{{ $violation->kelas ?? '-' }}</td>

                                    <td>
                                        <div class="survey-name">{{ $violation->judul_survei }}</div>
                                    </td>

                                    <td>
                                        @if($violation->terdeteksi_pada)
                                            {{ \Carbon\Carbon::parse($violation->terdeteksi_pada)->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        <span class="status {{ $status }}">
                                            {{ $statusTampil }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="decision-text">
                                            {{ $violation->jenis_sanksi ?: 'Belum ditentukan' }}
                                        </div>
                                    </td>

                                    <td class="action-column">
                                        <button
                                            type="button"
                                            class="button action-button"
                                            data-modal-target="{{ $modalId }}"
                                        >
                                            Atur Penanganan
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    @if($violations->onFirstPage())
                        <span>Sebelumnya</span>
                    @else
                        <a href="{{ $violations->previousPageUrl() }}">Sebelumnya</a>
                    @endif

                    <span class="current">
                        Halaman {{ $violations->currentPage() }} dari {{ $violations->lastPage() }}
                    </span>

                    @if($violations->hasMorePages())
                        <a href="{{ $violations->nextPageUrl() }}">Selanjutnya</a>
                    @else
                        <span>Selanjutnya</span>
                    @endif
                </div>

                {{-- Modal formulir penanganan setiap siswa --}}
                @foreach($violations as $violation)
                    @php
                        $modalId = 'penanganan-' . $violation->id;
                    @endphp

                    <div class="modal-overlay" id="{{ $modalId }}">
                        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="judul-{{ $violation->id }}">

                            <div class="modal-header">
                                <div>
                                    <h2 id="judul-{{ $violation->id }}">Atur Penanganan Siswa</h2>
                                    <p>Tentukan status dan tindak lanjut berdasarkan hasil pemeriksaan Admin.</p>
                                </div>

                                <button type="button" class="modal-close" data-modal-close aria-label="Tutup">
                                    &times;
                                </button>
                            </div>

                            <div class="modal-body">

                                <div class="student-info">
                                    <strong>{{ $violation->nama_siswa }}</strong>
                                    <span>
                                        NIS: {{ $violation->nis ?? '-' }}
                                        &nbsp; | &nbsp;
                                        Kelas: {{ $violation->kelas ?? '-' }}
                                    </span>
                                    <br>
                                    <span>Survei: {{ $violation->judul_survei }}</span>
                                </div>

                                <form
                                    method="POST"
                                    action="{{ route('admin.pelanggaran.update', $violation->id) }}"
                                    class="action-form"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <label for="status-{{ $violation->id }}">Status Penanganan</label>

                                    <select
                                        name="status_penanganan"
                                        id="status-{{ $violation->id }}"
                                        required
                                    >
                                        <option
                                            value="menunggu"
                                            @selected(in_array($violation->status_penanganan, ['menunggu', 'perlu_verifikasi']))
                                        >
                                            Menunggu Verifikasi
                                        </option>

                                        <option
                                            value="ditangani"
                                            @selected($violation->status_penanganan === 'ditangani')
                                        >
                                            Sedang Ditangani
                                        </option>

                                        <option
                                            value="selesai"
                                            @selected($violation->status_penanganan === 'selesai')
                                        >
                                            Selesai
                                        </option>
                                    </select>

                                    <label for="sanksi-{{ $violation->id }}">Jenis Tindak Lanjut / Sanksi</label>

                                    <input
                                        type="text"
                                        name="jenis_sanksi"
                                        id="sanksi-{{ $violation->id }}"
                                        maxlength="150"
                                        placeholder="Contoh: Pengingat, pembinaan..."
                                        value="{{ $violation->jenis_sanksi }}"
                                    >

                                    <label for="catatan-{{ $violation->id }}">Catatan Pemeriksaan Admin</label>

                                    <textarea
                                        name="catatan"
                                        id="catatan-{{ $violation->id }}"
                                        maxlength="2000"
                                        placeholder="Tuliskan hasil pemeriksaan atau alasan tindak lanjut..."
                                    >{{ $violation->catatan }}</textarea>

                                    <div class="modal-actions">
                                        <button type="button" class="button dark" data-modal-close>
                                            Batal
                                        </button>

                                        <button type="submit" class="button green">
                                            Simpan Penanganan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    <footer class="footer">
        &copy; {{ date('Y') }} Survei SMAKNIS. Sistem Informasi Survei Sekolah.
    </footer>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openButtons = document.querySelectorAll('[data-modal-target]');
        const closeButtons = document.querySelectorAll('[data-modal-close]');

        function closeAllModals() {
            document.querySelectorAll('.modal-overlay.show').forEach(function (modal) {
                modal.classList.remove('show');
            });
            document.body.style.overflow = '';
        }

        openButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                closeAllModals();

                const modalId = button.getAttribute('data-modal-target');
                const modal = document.getElementById(modalId);

                if (modal) {
                    modal.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }
            });
        });

        closeButtons.forEach(function (button) {
            button.addEventListener('click', closeAllModals);
        });

        document.querySelectorAll('.modal-overlay').forEach(function (modal) {
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeAllModals();
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAllModals();
            }
        });
    });
</script>

</body>
</html>