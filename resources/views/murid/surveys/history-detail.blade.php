 @extends('layouts.murid')

@section('title', 'Detail Riwayat Survei')
@section('page-title', 'Detail Riwayat Survei')
@section('page-description', 'Lihat kembali pertanyaan dan jawaban survei yang telah kamu kirim.')

@section('content')

<style>
    .detail-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .detail-hero {
        padding: 28px;
        border-radius: 18px;
        color: white;
        background: linear-gradient(120deg, #102c52, #1d5590);
    }

    .detail-hero h2 {
        font-size: 23px;
        margin-bottom: 9px;
    }

    .detail-hero p {
        color: #e2eaff;
        font-size: 13px;
        line-height: 1.8;
    }

    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        color: white;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .detail-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
    }

    .info-card {
        padding: 19px;
        border-radius: 14px;
        background: var(--surface);
        border: 1px solid var(--border);
    }

    .info-card small {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 8px;
    }

    .info-card strong {
        color: var(--text);
        font-size: 14px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .detail-panel {
        padding: 24px;
        border-radius: 17px;
        background: var(--surface);
        border: 1px solid var(--border);
        box-shadow: var(--shadow);
    }

    .detail-heading {
        margin-bottom: 22px;
    }

    .detail-heading h2 {
        color: var(--text);
        font-size: 19px;
        margin-bottom: 6px;
    }

    .detail-heading p {
        color: var(--muted);
        font-size: 12px;
    }

    .answer-card {
        padding: 20px;
        margin-bottom: 14px;
        border: 1px solid var(--border);
        border-radius: 13px;
        background: var(--surface);
    }

    .answer-number {
        display: inline-grid;
        place-items: center;
        width: 30px;
        height: 30px;
        margin-bottom: 12px;
        border-radius: 9px;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 12px;
        font-weight: 800;
    }

    .answer-question {
        color: var(--text);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.7;
        margin-bottom: 13px;
    }

    .answer-result {
        padding: 14px 16px;
        border-radius: 10px;
        background: var(--surface-soft);
        border: 1px solid var(--border);
        color: var(--text);
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .answer-label {
        display: block;
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 8px;
    }

    .detail-empty {
        padding: 35px 20px;
        text-align: center;
        border: 1px dashed var(--border);
        border-radius: 13px;
        color: var(--muted);
        font-size: 13px;
    }

    .detail-actions {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 22px;
    }

    .detail-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 11px 16px;
        border-radius: 9px;
        background: #1d4ed8;
        color: white;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .detail-button:hover {
        background: #1e40af;
        color: white;
    }

    .detail-button.secondary {
        background: var(--surface-soft);
        color: var(--text);
        border: 1px solid var(--border);
    }

    @media(max-width: 600px) {
        .detail-hero {
            padding: 22px;
        }

        .detail-hero h2 {
            font-size: 20px;
        }

        .detail-panel {
            padding: 16px;
        }

        .answer-card {
            padding: 15px;
        }

        .detail-actions {
            flex-direction: column;
        }

        .detail-button {
            width: 100%;
        }
    }
</style>

<div class="detail-page">

    <section class="detail-hero">
        <a href="{{ route('murid.surveys.history') }}" class="detail-back">
            ← Kembali ke Riwayat
        </a>

        <h2>{{ $response->survey->judul ?? 'Survei tidak ditemukan' }}</h2>

        <p>
            Berikut adalah rincian pertanyaan dan jawaban yang telah kamu kirim.
            Data ini merupakan riwayat pengisian surveimu.
        </p>
    </section>

    <div class="detail-info">
        <div class="info-card">
            <small>Kategori Survei</small>
            <strong>{{ $response->survey->kategori ?? 'Umum' }}</strong>
        </div>

        <div class="info-card">
            <small>Tanggal Pengisian</small>
            <strong>
                {{ $response->submitted_at
                    ? \Carbon\Carbon::parse($response->submitted_at)->format('d M Y, H:i')
                    : '-' }}
            </strong>
        </div>

        <div class="info-card">
            <small>Status</small>
            <strong style="color:#15803d;">✓ Selesai</strong>
        </div>

        <div class="info-card">
            <small>Total Pertanyaan</small>
            <strong>{{ $answers->count() }} Pertanyaan</strong>
        </div>
    </div>

    <section class="detail-panel">

        <div class="detail-heading">
            <h2>Pertanyaan & Jawaban</h2>
            <p>Jawaban yang tersimpan berdasarkan pengisian survei.</p>
        </div>

        @forelse($answers as $answer)
            <article class="answer-card">

                <span class="answer-number">
                    {{ $loop->iteration }}
                </span>

                <div class="answer-question">
                    {{ $answer->question->pertanyaan
                        ?? $answer->question->judul
                        ?? 'Pertanyaan tidak ditemukan' }}
                </div>

                <span class="answer-label">Jawaban kamu</span>

                <div class="answer-result">
                    @if($answer->option)
                        {{ $answer->option->label ?? $answer->option->nama ?? '-' }}
                    @elseif($answer->teks !== null && $answer->teks !== '')
                        {{ $answer->teks }}
                    @else
                        <span style="color:var(--muted);">Tidak ada jawaban.</span>
                    @endif
                </div>

            </article>
        @empty
            <div class="detail-empty">
                Belum ada data jawaban yang dapat ditampilkan.
            </div>
        @endforelse

        <div class="detail-actions">
            <a href="{{ route('murid.surveys.history') }}"
               class="detail-button secondary">
                ← Kembali ke Riwayat
            </a>

            <a href="{{ route('murid.surveys.index') }}"
               class="detail-button">
                Lihat Survei Tersedia →
            </a>
        </div>

    </section>

</div>

@endsection