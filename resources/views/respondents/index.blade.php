<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Responden - SMAKNIS</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background: #f1f5f9; color: #1e293b; }
        .main { margin-left: 260px; padding: 35px; }
        h1 { font-size: 26px; margin-bottom: 8px; color: #0f172a; }
        .subtitle { color: #64748b; margin-bottom: 25px; font-size: 14px; }
        .stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; margin-bottom: 25px; }
        .stat, .panel { background: white; padding: 23px; border-radius: 13px; border: 1px solid #e2e8f0; }
        .stat p { color: #64748b; font-size: 13px; margin-bottom: 10px; }
        .stat h2 { color: #2563eb; font-size: 29px; }
        .panel { margin-bottom: 22px; }
        .filters { display: flex; gap: 10px; flex-wrap: wrap; }
        input, select { padding: 11px 13px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; }
        input { flex: 1; min-width: 180px; }
        button, .button { padding: 11px 16px; border: none; border-radius: 8px; background: #2563eb; color: white; text-decoration: none; cursor: pointer; font-size: 13px; }
        .reset { background: #64748b; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 750px; }
        th, td { padding: 14px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 13px; }
        th { background: #eff6ff; color: #1e40af; }
        .detail { color: #2563eb; text-decoration: none; font-weight: bold; }
        .detail:hover { text-decoration: underline; }
        .empty { text-align: center; padding: 30px; color: #64748b; }
        .pagination { margin-top: 20px; }
        @media(max-width: 700px) {
            .main { margin-left: 0; padding: 20px 14px; }
            .stats { grid-template-columns: 1fr; }
        }

        /* DARK MODE MANAJEMEN RESPONDEN */
html[data-guru-theme="dark"] body {
    background: #0f172a;
    color: #e2e8f0;
}

html[data-guru-theme="dark"] h1 {
    color: #f8fafc;
}

html[data-guru-theme="dark"] .subtitle {
    color: #94a3b8;
}

html[data-guru-theme="dark"] .stat,
html[data-guru-theme="dark"] .panel {
    background: #1e293b;
    border-color: #334155;
    color: #e2e8f0;
}

html[data-guru-theme="dark"] .stat p {
    color: #94a3b8;
}

html[data-guru-theme="dark"] .stat h2 {
    color: #60a5fa;
}

html[data-guru-theme="dark"] input,
html[data-guru-theme="dark"] select {
    background: #0f172a;
    color: #e2e8f0;
    border-color: #475569;
}

html[data-guru-theme="dark"] input::placeholder {
    color: #64748b;
}

html[data-guru-theme="dark"] input:focus,
html[data-guru-theme="dark"] select:focus {
    outline: none;
    border-color: #3b82f6;
}

html[data-guru-theme="dark"] th {
    background: #273449;
    color: #93c5fd;
}

html[data-guru-theme="dark"] td {
    color: #e2e8f0;
    border-bottom-color: #334155;
}

html[data-guru-theme="dark"] tr:hover td {
    background: #273449;
}

html[data-guru-theme="dark"] .detail {
    color: #60a5fa;
}

html[data-guru-theme="dark"] .empty {
    color: #94a3b8;
}

html[data-guru-theme="dark"] .pagination {
    color: #cbd5e1;
}

html[data-guru-theme="dark"] .pagination a,
html[data-guru-theme="dark"] .pagination span {
    background: #273449;
    color: #e2e8f0;
    border-color: #475569;
}
    </style>
</head>
<body>

@include('layouts.sidebar', ['active' => 'respondents'])

<main class="main">
    <h1>Manajemen Responden</h1>
    <p class="subtitle">Daftar siswa yang telah mengisi survei sekolah.</p>

    <section class="stats">
        <div class="stat">
            <p>Total Pengisian Survei</p>
            <h2>{{ $totalPengisian }}</h2>
        </div>
        <div class="stat">
            <p>Total Siswa yang Pernah Mengisi</p>
            <h2>{{ $totalResponden }}</h2>
        </div>
    </section>

    <section class="panel">
        <form method="GET" action="{{ route('admin.respondents.index') }}" class="filters">
            <input type="text" name="cari" value="{{ request('cari') }}"
                placeholder="Cari nama atau NIS siswa...">

            <select name="survey_id">
                <option value="">Semua Survei</option>
                @foreach($surveys as $survey)
                    <option value="{{ $survey->id }}"
                        {{ request('survey_id') == $survey->id ? 'selected' : '' }}>
                        {{ $survey->judul }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Cari</button>
            <a href="{{ route('admin.respondents.index') }}" class="button reset">Reset</a>
        </form>
    </section>

    <section class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Survei</th>
                        <th>Tanggal Pengisian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($responses as $index => $response)
                        <tr>
                            <td>{{ $responses->firstItem() + $index }}</td>
                            <td>{{ $response->user->nama }}</td>
                            <td>{{ $response->user->nis }}</td>
                            <td>{{ $response->user->kelas ?? '-' }}</td>
                            <td>{{ $response->survey->judul ?? '-' }}</td>
                            <td>
                                {{ $response->submitted_at
                                    ? \Carbon\Carbon::parse($response->submitted_at)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>
                            <td>
                                <a class="detail"
                                   href="{{ route('admin.respondents.show', $response->id) }}">
                                    Detail Jawaban
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada data responden yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $responses->links() }}
        </div>
    </section>
</main>

</body>
</html>
