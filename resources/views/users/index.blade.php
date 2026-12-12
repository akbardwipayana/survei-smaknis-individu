<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Pengguna - Survei SMAKNIS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #263247;
            min-height: 100vh;
        }

        .main {
            margin-left: 260px;
            padding: 35px 38px;
            max-width: 1600px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #0f172a;
            margin-bottom: 7px;
        }

        .topbar p, .description {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 10px 17px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            font-weight: bold;
        }

        .profile-icon {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 50%;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 12px #00000006;
        }

        .stat-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #0f172a;
        }

        .stat-admin { border-left: 4px solid #2563eb; }
        .stat-guru { border-left: 4px solid #7c3aed; }
        .stat-murid { border-left: 4px solid #16a34a; }

        .content {
            background: white;
            padding: 28px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 14px #00000008;
        }

        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .content-heading h2 {
            color: #0f172a;
            font-size: 19px;
            margin-bottom: 7px;
        }

        .heading-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .add-button, .selection-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 17px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .add-button {
            background: #2563eb;
            color: white;
        }

        .add-button:hover { background: #1d4ed8; }

        .selection-button {
            background: #e0ecff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .selection-button:hover {
            background: #bfdbfe;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .filters {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filters input, .filters select {
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            background: white;
        }

        .filters input {
            flex: 1;
            min-width: 190px;
        }

        .filters input:focus, .filters select:focus {
            border-color: #2563eb;
        }

        .filter-button, .reset-filter {
            padding: 11px 16px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .filter-button {
            background: #2563eb;
            color: white;
        }

        .reset-filter {
            background: #e2e8f0;
            color: #334155;
        }

        .bulk-action-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 15px 17px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .bulk-action-bar.show {
            display: flex;
        }

        .bulk-info {
            color: #1e40af;
            font-size: 13px;
            font-weight: bold;
        }

        .bulk-delete-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #dc2626;
            color: white;
            border: none;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .bulk-delete-button:hover { background: #b91c1c; }

        .checkbox-cell {
            width: 45px;
            text-align: center !important;
        }

        .selection-column {
            display: none;
        }

        .selection-column.visible {
            display: table-cell;
        }

        .user-checkbox, #selectAllUsers {
            width: 17px;
            height: 17px;
            cursor: pointer;
            accent-color: #2563eb;
            vertical-align: middle;
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
            text-align: left;
            font-size: 12px;
            white-space: nowrap;
        }

        th, td {
            padding: 15px 13px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f8fafc; }

        .number, .nis { color: #64748b; }
        .user-name { color: #0f172a; font-weight: bold; }

        .role-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .role-admin { background: #dbeafe; color: #1d4ed8; }
        .role-guru { background: #ede9fe; color: #6d28d9; }
        .role-murid { background: #dcfce7; color: #166534; }

        .action {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .action a, .action button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 9px 11px;
            border-radius: 7px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .edit { background: #2563eb; }
        .delete { background: #dc2626; }
        .reset { background: #d97706; }

        .reset-form {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .reset-form input {
            width: 125px;
            padding: 9px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }

        .pagination nav {
            display: flex;
            gap: 5px;
        }

        .pagination nav a, .pagination nav span {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            text-decoration: none;
            color: #334155;
            background: white;
        }

        .pagination nav span[aria-current="page"] {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .pagination nav span[aria-disabled="true"] {
            color: #94a3b8;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .65);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-overlay.show { display: flex; }

        .modal-box {
            background: white;
            width: 100%;
            max-width: 390px;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
        }

        .modal-icon { font-size: 38px; margin-bottom: 15px; }
        .modal-box h3 { color: #172554; margin-bottom: 10px; }

        .modal-box p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 23px;
        }

        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .modal-actions button {
            border: none;
            padding: 11px 17px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .cancel-btn { background: #e2e8f0; color: #334155; }
        .confirm-btn { background: #dc2626; color: white; }
        .confirm-warning { background: #d97706; color: white; }

        @media (max-width: 1100px) {
            .main { padding: 28px; }
        }

        @media (max-width: 700px) {
            .main { margin-left: 0; padding: 22px 16px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .topbar h1 { font-size: 23px; }
            .stats { grid-template-columns: 1fr; }
            .content { padding: 19px; }
            .content-heading { align-items: flex-start; flex-direction: column; }
            .heading-actions { width: 100%; }
            .add-button, .selection-button { flex: 1; }
            .filters { align-items: stretch; flex-direction: column; }
            .filters input, .filters select,
            .filter-button, .reset-filter { width: 100%; }
            .bulk-action-bar { align-items: stretch; flex-direction: column; }
            .bulk-delete-button { width: 100%; }
        }

        /* MODE GELAP */
        html[data-guru-theme="dark"] body {
            background: #0b1120;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .topbar h1,
        html[data-guru-theme="dark"] .content-heading h2,
        html[data-guru-theme="dark"] .stat-number,
        html[data-guru-theme="dark"] .user-name {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .topbar p,
        html[data-guru-theme="dark"] .description,
        html[data-guru-theme="dark"] .stat-label {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .profile,
        html[data-guru-theme="dark"] .stat-card,
        html[data-guru-theme="dark"] .content {
            background: #111c2e;
            border-color: #293548;
            color: #e2e8f0;
            box-shadow: none;
        }

        html[data-guru-theme="dark"] .profile-icon {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .filters input,
        html[data-guru-theme="dark"] .filters select,
        html[data-guru-theme="dark"] .reset-form input {
            background: #0b1220;
            border-color: #334155;
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .filters input::placeholder,
        html[data-guru-theme="dark"] .reset-form input::placeholder {
            color: #64748b;
        }

        html[data-guru-theme="dark"] .filters select option {
            background: #111c2e;
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .reset-filter {
            background: #263449;
            color: #e2e8f0;
            border: 1px solid #334155;
        }

        html[data-guru-theme="dark"] .table-wrapper {
            border-color: #334155;
            background: #0f172a;
        }

        html[data-guru-theme="dark"] table {
            background: #0f172a;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] thead th {
            background: #1e293b !important;
            color: #bfdbfe !important;
            border-color: #334155 !important;
        }

        html[data-guru-theme="dark"] tbody tr,
        html[data-guru-theme="dark"] tbody td {
            background: #0f172a !important;
            color: #cbd5e1;
            border-color: #334155 !important;
        }

        html[data-guru-theme="dark"] tbody tr:hover td {
            background: #1e293b !important;
        }

        html[data-guru-theme="dark"] .number,
        html[data-guru-theme="dark"] .nis {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .user-name {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .empty,
        html[data-guru-theme="dark"] .pagination {
            color: #94a3b8;
        }

        html[data-guru-theme="dark"] .pagination nav a,
        html[data-guru-theme="dark"] .pagination nav span {
            background: #172338;
            border-color: #334155;
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .pagination nav span[aria-current="page"] {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }

        html[data-guru-theme="dark"] .pagination nav span[aria-disabled="true"] {
            color: #64748b;
        }

        html[data-guru-theme="dark"] .modal-box {
            background: #111c2e;
            border: 1px solid #334155;
        }

        html[data-guru-theme="dark"] .modal-box h3 {
            color: #f8fafc;
        }

        html[data-guru-theme="dark"] .modal-box p {
            color: #cbd5e1;
        }

        html[data-guru-theme="dark"] .cancel-btn {
            background: #334155;
            color: #e2e8f0;
        }

        html[data-guru-theme="dark"] .bulk-action-bar {
            background: #172554;
            border-color: #1e40af;
        }

        html[data-guru-theme="dark"] .bulk-info {
            color: #bfdbfe;
        }

        html[data-guru-theme="dark"] .selection-button {
            background: #1e3a8a;
            border-color: #1d4ed8;
            color: #dbeafe;
        }

        html[data-guru-theme="dark"] .alert.success {
            background: #052e24;
            border-color: #166534;
            color: #bbf7d0;
        }

        html[data-guru-theme="dark"] .alert.error {
            background: #450a0a;
            border-color: #991b1b;
            color: #fecaca;
        }
    </style>
</head>

<body>

@php
    $roleFilter = request('role');

    $pageTitle = match ($roleFilter) {
        'murid' => 'Data Siswa',
        'guru' => 'Data Guru',
        'admin' => 'Data Admin',
        default => 'Manajemen Pengguna',
    };

    $entityLabel = match ($roleFilter) {
        'murid' => 'Siswa',
        'guru' => 'Guru',
        'admin' => 'Admin',
        default => 'Pengguna',
    };
@endphp

@include('layouts.sidebar', ['active' => 'users'])

<main class="main">

    <header class="topbar">
        <div>
            <h1>{{ $pageTitle }}</h1>
            <p>Kelola data {{ strtolower($entityLabel) }} dalam sistem survei sekolah.</p>
        </div>

        <div class="profile">
            <div class="profile-icon">
                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
            </div>
            {{ auth()->user()->nama }}
        </div>
    </header>

    @if (session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="stats">
        <div class="stat-card stat-admin">
            <div class="stat-label">Total Admin</div>
            <div class="stat-number">{{ $totalAdmin }}</div>
        </div>

        <div class="stat-card stat-guru">
            <div class="stat-label">Total Guru</div>
            <div class="stat-number">{{ $totalGuru }}</div>
        </div>

        <div class="stat-card stat-murid">
            <div class="stat-label">Total Siswa</div>
            <div class="stat-number">{{ $totalMurid }}</div>
        </div>
    </section>

    <section class="content">

        <div class="content-heading">
            <div>
                <h2>Daftar {{ $entityLabel }}</h2>
                <p class="description">
                    Cari, filter, tambah, dan kelola data {{ strtolower($entityLabel) }}.
                </p>
            </div>

            <div class="heading-actions">
                <a href="{{ route('admin.users.create') }}" class="add-button">
                    + Tambah {{ $entityLabel }}
                </a>

                <button type="button" class="selection-button" id="toggleSelection">
                    ☑ Pilih Pengguna
                </button>
            </div>
        </div>

        <form action="{{ route('admin.users.index') }}" method="GET" class="filters">
            <input
                type="text"
                name="cari"
                placeholder="Cari nama atau NIS {{ strtolower($entityLabel) }}..."
                value="{{ request('cari') }}">

            <select name="role">
                <option value="">Semua Peran</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                <option value="murid" {{ request('role') == 'murid' ? 'selected' : '' }}>Siswa</option>
            </select>

            <button type="submit" class="filter-button">Cari / Filter</button>
            <a href="{{ route('admin.users.index') }}" class="reset-filter">Reset</a>
        </form>

        <form id="bulkDeleteForm"
              action="{{ route('admin.users.bulk-destroy') }}"
              method="POST">
            @csrf
            @method('DELETE')
        </form>

        <div class="bulk-action-bar" id="bulkActionBar">
            <div class="bulk-info">
                <span id="selectedCount">0</span> pengguna dipilih
            </div>

            <button
                type="button"
                class="bulk-delete-button"
                onclick="showConfirm(
                    document.getElementById('bulkDeleteForm'),
                    'Hapus Pengguna Terpilih?',
                    'Akun Guru dan Siswa yang dipilih akan dihapus jika tidak memiliki riwayat survei atau survei yang dibuat. Akun Admin tetap aman.',
                    'Ya, Hapus',
                    'delete'
                )">
                Hapus yang Dipilih
            </button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th class="checkbox-cell selection-column">
                            <input
                                type="checkbox"
                                id="selectAllUsers"
                                title="Pilih semua Guru dan Siswa di halaman ini">
                        </th>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Peran</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="checkbox-cell selection-column">
                                @if (in_array($user->role, ['guru', 'murid']))
                                    <input
                                        type="checkbox"
                                        class="user-checkbox"
                                        name="selected_users[]"
                                        value="{{ $user->id }}"
                                        form="bulkDeleteForm"
                                        aria-label="Pilih {{ $user->nama }}">
                                @else
                                    <span style="color:#94a3b8;">—</span>
                                @endif
                            </td>

                            <td class="number">
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td class="user-name">{{ $user->nama }}</td>
                            <td class="nis">{{ $user->nis }}</td>

                            <td>
                                <span class="role-badge role-{{ $user->role }}">
                                    {{ $user->role == 'murid' ? 'Siswa' : ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>{{ $user->kelas ?? '-' }}</td>

                            <td>
                                <div class="action">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.users.reset-password', $user->id) }}"
                                        method="POST"
                                        class="reset-form">
                                        @csrf

                                        <input
                                            type="password"
                                            name="password"
                                            placeholder="Password baru"
                                            required
                                            minlength="8"
                                            aria-label="Password baru">

                                        <button
                                            type="button"
                                            class="reset"
                                            onclick="showConfirm(this.closest('form'), 'Reset Password?', 'Password pengguna akan diganti dengan password baru yang dimasukkan.', 'Ya, Reset', 'warning')">
                                            Reset
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('admin.users.destroy', $user->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            class="delete"
                                            onclick="showConfirm(this.closest('form'), 'Hapus Pengguna?', 'Pengguna ini akan dihapus dari sistem jika tidak memiliki riwayat survei atau survei yang dibuat.', 'Ya, Hapus', 'delete')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Tidak ada {{ strtolower($entityLabel) }} yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <div>
                Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                dari {{ $users->total() }} {{ strtolower($entityLabel) }}
            </div>

            {{ $users->links() }}
        </div>

    </section>
</main>

<div class="modal-overlay" id="confirmModal">
    <div class="modal-box">
        <div class="modal-icon" id="modalIcon">!</div>
        <h3 id="modalTitle">Konfirmasi</h3>
        <p id="modalMessage">Apakah kamu yakin ingin melanjutkan?</p>

        <div class="modal-actions">
            <button type="button" class="cancel-btn" onclick="closeConfirm()">
                Batal
            </button>

            <button
                type="button"
                class="confirm-btn"
                id="confirmButton"
                onclick="submitConfirmedForm()">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
    let selectedForm = null;

    function showConfirm(form, title, message, buttonText, type) {
        if (!form.reportValidity()) {
            return;
        }

        selectedForm = form;

        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalMessage').textContent = message;
        document.getElementById('confirmButton').textContent = buttonText;

        const button = document.getElementById('confirmButton');
        const icon = document.getElementById('modalIcon');

        if (type === 'warning') {
            button.className = 'confirm-btn confirm-warning';
            icon.textContent = '!';
        } else {
            button.className = 'confirm-btn';
            icon.textContent = '?';
        }

        document.getElementById('confirmModal').classList.add('show');
    }

    function closeConfirm() {
        document.getElementById('confirmModal').classList.remove('show');
        selectedForm = null;
    }

    function submitConfirmedForm() {
        if (selectedForm) {
            HTMLFormElement.prototype.submit.call(selectedForm);
        }
    }

    document.getElementById('confirmModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeConfirm();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const toggleButton = document.getElementById('toggleSelection');
        const selectionColumns = document.querySelectorAll('.selection-column');
        const selectAll = document.getElementById('selectAllUsers');
        const checkboxes = document.querySelectorAll('.user-checkbox');
        const actionBar = document.getElementById('bulkActionBar');
        const selectedCount = document.getElementById('selectedCount');

        let selectionMode = false;

        function updateSelection() {
            const checked = document.querySelectorAll('.user-checkbox:checked');
            const total = checked.length;

            selectedCount.textContent = total;
            actionBar.classList.toggle('show', selectionMode && total > 0);

            selectAll.checked =
                checkboxes.length > 0 &&
                total === checkboxes.length;

            selectAll.indeterminate =
                total > 0 &&
                total < checkboxes.length;
        }

        toggleButton.addEventListener('click', function () {
            selectionMode = !selectionMode;

            selectionColumns.forEach(function (column) {
                column.classList.toggle('visible', selectionMode);
            });

            toggleButton.textContent = selectionMode
                ? '✕ Batal Pilih'
                : '☑ Pilih Pengguna';

            if (!selectionMode) {
                checkboxes.forEach(function (checkbox) {
                    checkbox.checked = false;
                });
            }

            updateSelection();
        });

        selectAll.addEventListener('change', function () {
            checkboxes.forEach(function (checkbox) {
                checkbox.checked = selectAll.checked;
            });

            updateSelection();
        });

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateSelection);
        });

        updateSelection();
    });
</script>

</body>
</html>