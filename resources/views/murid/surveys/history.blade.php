@extends('layouts.murid')

@section('title', 'Riwayat Survei')
@section('page-title', 'Riwayat Survei')
@section('page-description', 'Lihat seluruh survei yang pernah kamu kerjakan.')

@section('content')

<style>
    .history-page { display:flex; flex-direction:column; gap:22px; }

    .history-hero {
        padding:28px;
        border-radius:18px;
        color:white;
        background:linear-gradient(120deg,#102c52,#1d5590);
    }

    .history-hero h2 { font-size:25px; margin-bottom:9px; }
    .history-hero p { font-size:13px; line-height:1.8; color:#e2eaff; max-width:650px; }

    .history-summary {
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
        gap:15px;
    }

    .summary-card {
        display:flex;
        align-items:center;
        gap:15px;
        padding:20px;
        border-radius:15px;
        background:var(--surface);
        border:1px solid var(--border);
    }

    .summary-icon {
        width:48px;height:48px;
        display:grid;place-items:center;
        border-radius:13px;
        background:var(--primary-soft);
        font-size:22px;
    }

    .summary-card small { display:block;color:var(--muted);font-size:11px;margin-bottom:5px; }
    .summary-card strong { color:var(--text);font-size:23px; }

    .history-panel {
        padding:24px;
        border-radius:17px;
        background:var(--surface);
        border:1px solid var(--border);
        box-shadow:var(--shadow);
    }

    .history-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:14px;
        margin-bottom:22px;
    }

    .history-heading h2 { font-size:19px;color:var(--text);margin-bottom:5px; }
    .history-heading p { font-size:12px;color:var(--muted); }

    .history-button {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:10px 15px;
        border-radius:9px;
        background:#1d4ed8;
        color:white;
        text-decoration:none;
        font-size:12px;
        font-weight:700;
        border:0;
        cursor:pointer;
    }

    .history-button:hover { background:#1e40af;color:white; }

    .history-table-wrap { width:100%;overflow-x:auto; }

    .history-table { width:100%;min-width:750px;border-collapse:collapse; }

    .history-table th {
        padding:14px;
        text-align:left;
        background:var(--surface-soft);
        color:var(--muted);
        font-size:10px;
        text-transform:uppercase;
        letter-spacing:.5px;
    }

    .history-table td {
        padding:16px 14px;
        border-bottom:1px solid var(--border);
        color:var(--text);
        font-size:12px;
        vertical-align:middle;
    }

    .history-table tbody tr:hover { background:var(--surface-soft); }

    .history-number {
        display:inline-grid;
        place-items:center;
        width:30px;height:30px;
        border-radius:9px;
        background:var(--primary-soft);
        color:var(--primary);
        font-weight:800;
    }

    .history-title { font-weight:700;line-height:1.6; }

    .history-category {
        display:inline-block;
        padding:6px 10px;
        border-radius:20px;
        background:var(--surface-soft);
        color:var(--muted);
        font-size:10px;
    }

    .history-status {
        display:inline-block;
        padding:7px 10px;
        border-radius:20px;
        background:#e8f8ef;
        color:#15803d;
        font-size:10px;
        font-weight:800;
        white-space:nowrap;
    }

    .history-detail-link {
        display:inline-flex;
        padding:8px 11px;
        border-radius:8px;
        background:var(--primary-soft);
        color:var(--primary);
        text-decoration:none;
        font-size:11px;
        font-weight:800;
        white-space:nowrap;
    }

    .history-detail-link:hover { filter:brightness(.95); }

    .history-mobile-list { display:none; }

    .history-mobile-card {
        padding:16px;
        border:1px solid var(--border);
        border-radius:13px;
        margin-bottom:12px;
        background:var(--surface);
    }

    .history-mobile-card h3 {
        font-size:14px;
        line-height:1.6;
        color:var(--text);
        margin-bottom:12px;
    }

    .history-mobile-meta {
        display:flex;
        flex-direction:column;
        gap:9px;
        padding:12px 0;
        border-top:1px solid var(--border);
        color:var(--muted);
        font-size:11px;
    }

    .history-empty {
        padding:45px 20px;
        text-align:center;
        border:1px dashed var(--border);
        border-radius:14px;
    }

    .history-empty h3 { color:var(--text);margin:12px 0 7px; }
    .history-empty p { color:var(--muted);font-size:12px;line-height:1.8; }

    .history-pagination { margin-top:20px; }
    .history-pagination nav { display:flex;justify-content:center; }
    .history-pagination svg { width:18px;height:18px; }

    @media(max-width:650px) {
        .history-hero { padding:22px; }
        .history-hero h2 { font-size:21px; }
        .history-panel { padding:16px; }
        .history-table-wrap { display:none; }
        .history-mobile-list { display:block; }
        .history-heading .history-button { width:100%; }
    }
</style>

<div class="history-page">

    <section class="history-hero">
        <h2>Riwayat Pengisian Survei</h2>
        <p>
            Semua survei yang pernah kamu kirim tersimpan di sini.
            Kamu juga bisa membuka kembali pertanyaan dan jawaban yang telah dikirim.
        </p>
    </section>

    <div class="history-summary">
        <div class="summary-card">
            <div class="summary-icon">📋</div>
            <div>
                <small>Total Survei Dikerjakan</small>
                <strong>{{ $responses->total() }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">✓</div>
            <div>
                <small>Status Partisipasi</small>
                <strong style="font-size:18px;color:#15803d;">Aktif</strong>
            </div>
        </div>
    </div>

    <section class="history-panel">

        <div class="history-heading">
            <div>
                <h2>Daftar Riwayat</h2>
                <p>Pilih survei untuk melihat jawaban yang pernah kamu kirim.</p>
            </div>

            <a href="{{ route('murid.surveys.index') }}" class="history-button">
                + Lihat Survei Tersedia
            </a>
        </div>

        @if($responses->isEmpty())

            <div class="history-empty">
                <div style="font-size:38px;">📋</div>
                <h3>Belum Ada Riwayat Survei</h3>
                <p>Kamu belum mengisi survei apa pun.</p>

                <a href="{{ route('murid.surveys.index') }}"
                   class="history-button"
                   style="margin-top:18px;">
                    Mulai Isi Survei
                </a>
            </div>

        @else

            <div class="history-table-wrap">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Survei</th>
                            <th>Kategori</th>
                            <th>Tanggal Pengisian</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($responses as $response)
                            <tr>
                                <td>
                                    <span class="history-number">
                                        {{ $responses->firstItem() + $loop->index }}
                                    </span>
                                </td>

                                <td>
                                    <div class="history-title">
                                        {{ $response->survey->judul ?? 'Survei tidak ditemukan' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="history-category">
                                        {{ $response->survey->kategori ?? 'Umum' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $response->submitted_at
                                        ? \Carbon\Carbon::parse($response->submitted_at)->format('d M Y, H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="history-status">✓ Selesai</span>
                                </td>

                                <td>
                                    <a href="{{ route('murid.surveys.history.show', $response->id) }}"
                                       class="history-detail-link">
                                        Lihat Jawaban →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="history-mobile-list">
                @foreach($responses as $response)
                    <article class="history-mobile-card">
                        <h3>{{ $response->survey->judul ?? 'Survei tidak ditemukan' }}</h3>

                        <div class="history-mobile-meta">
                            <div>
                                Kategori:
                                <strong>{{ $response->survey->kategori ?? 'Umum' }}</strong>
                            </div>

                            <div>
                                Tanggal:
                                <strong>
                                    {{ $response->submitted_at
                                        ? \Carbon\Carbon::parse($response->submitted_at)->format('d M Y, H:i')
                                        : '-' }}
                                </strong>
                            </div>

                            <div>
                                Status: <span class="history-status">✓ Selesai</span>
                            </div>
                        </div>

                        <a href="{{ route('murid.surveys.history.show', $response->id) }}"
                           class="history-detail-link">
                            Lihat Pertanyaan & Jawaban →
                        </a>
                    </article>
                @endforeach
            </div>

            @if($responses->hasPages())
                <div class="history-pagination">
                    {{ $responses->links() }}
                </div>
            @endif

        @endif
    </section>
</div>

@endsection