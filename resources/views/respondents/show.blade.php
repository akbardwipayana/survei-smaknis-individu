<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Jawaban - SMAKNIS</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background: #f1f5f9; color: #1e293b; }
        .main { margin-left: 260px; padding: 35px; }
        h1 { color: #0f172a; font-size: 26px; margin-bottom: 8px; }
        .subtitle { color: #64748b; margin-bottom: 25px; }
        .panel { background: white; border: 1px solid #e2e8f0; border-radius: 13px; padding: 25px; margin-bottom: 20px; }
        .info-row { display: flex; justify-content: space-between; gap: 15px; padding: 13px 0; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        .info-row:last-child { border: none; }
        .info-row span { color: #64748b; }
        .answer { padding: 19px; border: 1px solid #e2e8f0; border-radius: 10px; margin-top: 15px; }
        .answer h3 { font-size: 15px; margin-bottom: 12px; color: #1e40af; }
        .answer p { font-size: 14px; line-height: 1.7; white-space: pre-wrap; }
        .button { display: inline-block; padding: 11px 17px; background: #2563eb; color: white; border-radius: 8px; text-decoration: none; font-size: 13px; }
        .empty { color: #64748b; padding: 15px 0; }
        @media(max-width: 700px) { .main { margin-left: 0; padding: 20px 14px; } .info-row { flex-direction: column; } }

        /* DARK MODE DETAIL RESPONDEN */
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

html[data-guru-theme="dark"] .panel {
    background: #1e293b;
    border-color: #334155;
    color: #e2e8f0;
}

html[data-guru-theme="dark"] .panel > h3 {
    color: #f1f5f9;
}

html[data-guru-theme="dark"] .info-row {
    border-bottom-color: #334155;
}

html[data-guru-theme="dark"] .info-row span {
    color: #94a3b8;
}

html[data-guru-theme="dark"] .info-row strong {
    color: #e2e8f0;
}

html[data-guru-theme="dark"] .answer {
    background: #172337;
    border-color: #334155;
}

html[data-guru-theme="dark"] .answer h3 {
    color: #60a5fa;
}

html[data-guru-theme="dark"] .answer p {
    color: #e2e8f0;
}

html[data-guru-theme="dark"] .empty {
    color: #94a3b8;
}
    </style>
</head>
<body>

@include('layouts.sidebar', ['active' => 'respondents'])

<main class="main">
    <h1>Detail Jawaban Responden</h1>
    <p class="subtitle">Informasi siswa dan jawaban survei yang telah dikirim.</p>

    <section class="panel">
        <h3 style="margin-bottom: 15px;">Informasi Responden</h3>

        <div class="info-row">
            <span>Nama Siswa</span>
            <strong>{{ $response->user->nama }}</strong>
        </div>
        <div class="info-row">
            <span>NIS</span>
            <strong>{{ $response->user->nis }}</strong>
        </div>
        <div class="info-row">
            <span>Kelas</span>
            <strong>{{ $response->user->kelas ?? '-' }}</strong>
        </div>
        <div class="info-row">
            <span>Survei</span>
            <strong>{{ $response->survey->judul ?? '-' }}</strong>
        </div>
        <div class="info-row">
            <span>Tanggal Pengisian</span>
            <strong>
                {{ $response->submitted_at
                    ? \Carbon\Carbon::parse($response->submitted_at)->format('d-m-Y H:i')
                    : '-' }}
            </strong>
        </div>
    </section>

    <section class="panel">
        <h3>Jawaban Survei</h3>

        @forelse($response->answers as $index => $answer)
            <div class="answer">
                <h3>Pertanyaan {{ $index + 1 }}</h3>
                <p><strong>{{ $answer->question->teks ?? 'Pertanyaan tidak tersedia' }}</strong></p>
                <p style="margin-top: 10px;">
                    {{ $answer->option->label ?? $answer->teks ?? 'Tidak ada jawaban' }}
                </p>
            </div>
        @empty
            <p class="empty">Belum ada jawaban yang tersimpan untuk pengisian ini.</p>
        @endforelse
    </section>

    <a href="{{ route('admin.respondents.index') }}" class="button">
        Kembali ke Daftar Responden
    </a>
</main>

</body>
</html>
