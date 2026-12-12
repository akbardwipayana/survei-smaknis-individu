@extends('layouts.murid')

@section('title', ($mode ?? 'tersedia') === 'selesai' ? 'Survei Selesai' : 'Survei Tersedia')
@section('page-title', 'Survei')
@section('page-description', 'Kelola dan lihat seluruh aktivitas survei sekolah.')

@section('content')

@php
    $mode = $mode ?? 'tersedia';
    $isCompleted = $mode === 'selesai';
@endphp

<style>
    .survey-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .survey-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 20px;
        color: white;
        background: linear-gradient(120deg, #102c52, #1d5590);
        box-shadow: 0 12px 30px rgba(16, 44, 82, .13);
    }

    .survey-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        right: -65px;
        top: -105px;
        background: rgba(255,255,255,.07);
    }

    .survey-hero-content {
        position: relative;
        z-index: 1;
        max-width: 680px;
    }

    .survey-hero h2 {
        font-size: clamp(23px, 3vw, 30px);
        font-weight: 800;
        margin: 0 0 10px;
    }

    .survey-hero p {
        margin: 0;
        color: rgba(255,255,255,.82);
        font-size: 14px;
        line-height: 1.8;
    }

    .survey-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 6px;
        border-radius: 14px;
        background: var(--card, #fff);
        border: 1px solid var(--border, #e5eaf1);
        width: fit-content;
        max-width: 100%;
    }

    .survey-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 18px;
        border-radius: 10px;
        text-decoration: none;
        color: var(--text-secondary, #64748b);
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
    }

    .survey-tab:hover {
        background: var(--hover, #f1f5f9);
        color: var(--text, #1e293b);
    }

    .survey-tab.active {
        background: #1d4ed8;
        color: white;
        box-shadow: 0 4px 12px rgba(29,78,216,.2);
    }

    .survey-count {
        min-width: 23px;
        height: 23px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 0 6px;
        border-radius: 20px;
        background: rgba(255,255,255,.19);
        font-size: 11px;
    }

    .survey-tab:not(.active) .survey-count {
        background: var(--hover, #f1f5f9);
    }

    .survey-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 15px;
        flex-wrap: wrap;
    }

    .survey-section-heading h2 {
        margin: 0 0 6px;
        font-size: 20px;
        font-weight: 800;
        color: var(--text, #172b4d);
    }

    .survey-section-heading p {
        margin: 0;
        font-size: 13px;
        color: var(--text-secondary, #64748b);
    }

    .survey-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
        gap: 20px;
    }

    .survey-card {
        display: flex;
        flex-direction: column;
        padding: 22px;
        min-width: 0;
        border-radius: 17px;
        background: var(--card, #fff);
        border: 1px solid var(--border, #e5eaf1);
        box-shadow: 0 5px 18px rgba(15,23,42,.035);
        transition: transform .2s, box-shadow .2s;
    }

    .survey-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(15,23,42,.08);
    }

    .survey-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .survey-icon {
        width: 48px;
        height: 48px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 14px;
        background: #eaf2ff;
        color: #2563eb;
        font-size: 23px;
    }

    .survey-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .survey-status.available {
        background: #e8f8ef;
        color: #15803d;
    }

    .survey-status.completed {
        background: #eaf2ff;
        color: #1d4ed8;
    }

    .survey-card h3 {
        font-size: 17px;
        line-height: 1.5;
        font-weight: 800;
        color: var(--text, #172b4d);
        margin: 0 0 9px;
        overflow-wrap: anywhere;
    }

    .survey-description {
        font-size: 13px;
        line-height: 1.8;
        color: var(--text-secondary, #64748b);
        margin: 0 0 20px;
        overflow-wrap: anywhere;
    }

    .survey-info {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 14px 0;
        margin-top: auto;
        border-top: 1px solid var(--border, #e5eaf1);
        border-bottom: 1px solid var(--border, #e5eaf1);
    }

    .survey-info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 11px;
    }

    .survey-info-label {
        color: var(--text-secondary, #64748b);
    }

    .survey-info-value {
        color: var(--text, #334155);
        font-weight: 700;
        text-align: right;
    }

    .survey-action {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 12px 16px;
        margin-top: 17px;
        border-radius: 10px;
        background: #1d4ed8;
        color: white;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .2s;
    }

    .survey-action:hover {
        background: #1e40af;
        color: white;
    }

    .survey-action.completed-action {
        background: var(--hover, #f1f5f9);
        color: var(--text, #334155);
        cursor: default;
    }

    .survey-empty {
        text-align: center;
        padding: 55px 20px;
        border-radius: 18px;
        background: var(--card, #fff);
        border: 1px dashed var(--border, #dbe3ed);
    }

    .survey-empty-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        border-radius: 22px;
        background: var(--hover, #f1f5f9);
        font-size: 31px;
    }

    .survey-empty h3 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 800;
        color: var(--text, #172b4d);
    }

    .survey-empty p {
        max-width: 420px;
        margin: 0 auto;
        font-size: 13px;
        line-height: 1.8;
        color: var(--text-secondary, #64748b);
    }

    .survey-alert {
        padding: 14px 17px;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.7;
    }

    .survey-alert.success {
        background: #e8f8ef;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .survey-alert.error {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .survey-pagination {
        margin-top: 8px;
    }

    .survey-pagination nav {
        display: flex;
        justify-content: center;
    }

    .survey-pagination svg {
        width: 18px;
        height: 18px;
    }

    @media(max-width: 600px) {
        .survey-hero {
            padding: 23px 20px;
        }

        .survey-tabs {
            width: 100%;
        }

        .survey-tab {
            flex: 1;
            padding: 11px 9px;
            font-size: 11px;
        }

        .survey-card {
            padding: 18px;
        }

        .survey-section-heading h2 {
            font-size: 18px;
        }
    }

    /* Penyempurnaan visual halaman survei */
    .survey-page { gap: 26px; }
    .survey-hero {
        min-height: 150px; display:flex; align-items:center;
        padding:clamp(24px,4vw,38px);
        background:
            radial-gradient(circle at 88% 18%, rgba(96,165,250,.32), transparent 26%),
            radial-gradient(circle at 75% 115%, rgba(37,99,235,.45), transparent 38%),
            linear-gradient(118deg,#09295a 0%,#124b9b 58%,#1d65c7 100%);
        border:1px solid rgba(255,255,255,.12);
    }
    .survey-hero::before {
        content:"✓"; position:absolute; right:7%; top:50%; transform:translateY(-50%) rotate(-8deg);
        width:108px;height:108px;display:grid;place-items:center;
        border:1px solid rgba(255,255,255,.2);border-radius:30px;
        background:rgba(255,255,255,.1);color:rgba(255,255,255,.85);
        font-size:58px;font-weight:800;box-shadow:0 18px 40px rgba(0,0,0,.12);
    }
    .survey-hero::after { width:290px;height:290px;right:-105px;top:-175px; }
    .survey-hero h2 { letter-spacing:-.6px; }
    .survey-tabs { padding:6px;border-radius:15px;box-shadow:0 6px 20px rgba(15,23,42,.035); }
    .survey-tab { padding:11px 17px; }
    .survey-section-heading { align-items:center; }
    .survey-section-heading h2 { letter-spacing:-.35px; }
    .survey-toolbar { display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin:2px 0 0; }
    .survey-search { position:relative;width:min(100%,310px); }
    .survey-search input {
        width:100%;min-height:44px;padding:10px 14px 10px 42px;
        border:1px solid var(--border,#dce5f1);border-radius:13px;outline:none;
        background:var(--card,#fff);color:var(--text,#172b4d);font:inherit;font-size:13px;transition:.2s ease;
    }
    .survey-search input:focus { border-color:#3b82f6;box-shadow:0 0 0 4px rgba(59,130,246,.12); }
    .survey-search::before { content:"⌕";position:absolute;left:15px;top:7px;color:#64748b;font-size:23px;line-height:1; }
    .survey-result-count { color:var(--text-secondary,#64748b);font-size:12px;font-weight:600; }
    .survey-grid { gap:18px;align-items:stretch; }
    .survey-card { position:relative;padding:21px;border-radius:19px;box-shadow:0 7px 22px rgba(15,23,42,.045); }
    .survey-card::before {
        content:"";position:absolute;inset:0 18px auto;height:3px;border-radius:0 0 8px 8px;
        background:linear-gradient(90deg,#2563eb,#60a5fa);opacity:0;transition:opacity .2s ease;
    }
    .survey-card:hover::before { opacity:1; }
    .survey-icon { width:50px;height:50px;border-radius:15px;background:linear-gradient(145deg,#eaf2ff,#dbeafe);box-shadow:inset 0 1px 0 rgba(255,255,255,.9); }
    .survey-card h3 { letter-spacing:-.2px; }
    .survey-info { gap:11px; }
    .survey-info-item { font-size:12px; }
    .survey-action {
        min-height:43px;border-radius:12px;background:linear-gradient(105deg,#1d4ed8,#2563eb);
        box-shadow:0 5px 12px rgba(37,99,235,.16);
    }
    .survey-action:hover { background:linear-gradient(105deg,#1e40af,#1d4ed8);transform:translateY(-1px);box-shadow:0 8px 16px rgba(37,99,235,.22); }
    .survey-empty { box-shadow:0 8px 24px rgba(15,23,42,.035); }
    .survey-pagination { overflow-x:auto; }
    .survey-card[hidden] { display:none !important; }
    @media(max-width:900px) { .survey-grid { grid-template-columns:repeat(auto-fit,minmax(min(100%,245px),1fr)); } }
    @media(max-width:600px) {
        .survey-hero { min-height:135px;padding:22px 20px; }
        .survey-hero::before { right:18px;width:65px;height:65px;border-radius:20px;font-size:35px;opacity:.65; }
        .survey-hero-content { padding-right:50px; }
        .survey-search { width:100%; }
        .survey-card { padding:18px; }
    }

</style>

<div class="survey-page">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="survey-alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="survey-alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- HERO --}}
    <section class="survey-hero">
        <div class="survey-hero-content">
            <h2>
                {{ $isCompleted ? 'Survei Selesai' : 'Survei Sekolah SMAKNIS' }}
            </h2>

            <p>
                @if($isCompleted)
                    Terima kasih telah berpartisipasi. Berikut adalah survei yang sudah kamu kerjakan.
                @else
                    Sampaikan pendapat dan penilaianmu melalui survei sekolah. Setiap jawabanmu membantu meningkatkan kualitas SMAKNIS.
                @endif
            </p>
        </div>
    </section>

    {{-- TAB NAVIGASI --}}
    <div class="survey-tabs">

        <a href="{{ route('murid.surveys.index') }}"
           class="survey-tab {{ !$isCompleted ? 'active' : '' }}">

            <span>📋</span>
            Survei Tersedia

        </a>

        <a href="{{ route('murid.surveys.completed') }}"
           class="survey-tab {{ $isCompleted ? 'active' : '' }}">

            <span>✓</span>
            Survei Selesai

        </a>

    </div>

    {{-- JUDUL BAGIAN --}}
    <div class="survey-section-heading">
        <div>
            <h2>
                {{ $isCompleted ? 'Survei yang Sudah Dikerjakan' : 'Survei untuk Kamu' }}
            </h2>

            <p>
                {{ $isCompleted
                    ? 'Daftar survei yang telah kamu kirim jawabannya.'
                    : 'Pilih survei yang ingin kamu isi.'
                }}
            </p>
        </div>
    </div>

    @if(!$surveys->isEmpty())
        <div class="survey-toolbar">
            <span class="survey-result-count" id="surveyResultCount">
                Menampilkan {{ $surveys->count() }} survei pada halaman ini
            </span>
            <label class="survey-search">
                <input type="search" id="surveySearch"
                       placeholder="Cari judul atau kategori survei..."
                       aria-label="Cari survei">
            </label>
        </div>
    @endif

    {{-- DAFTAR SURVEI --}}
    @if($surveys->isEmpty())

        <div class="survey-empty">

            <div class="survey-empty-icon">
                {{ $isCompleted ? '🎉' : '📭' }}
            </div>

            <h3>
                {{ $isCompleted ? 'Belum Ada Survei Selesai' : 'Belum Ada Survei Tersedia' }}
            </h3>

            <p>
                {{ $isCompleted
                    ? 'Kamu belum menyelesaikan survei apa pun. Survei yang sudah kamu isi akan muncul di halaman ini.'
                    : 'Saat ini belum ada survei aktif yang dapat kamu isi. Silakan periksa kembali nanti.'
                }}
            </p>

            @if($isCompleted)
                <a href="{{ route('murid.surveys.index') }}"
                   class="survey-action"
                   style="max-width:220px;margin:20px auto 0;">
                    Lihat Survei Tersedia →
                </a>
            @endif

        </div>

    @else

        <div class="survey-grid">

            @foreach($surveys as $survey)

                <article class="survey-card" data-search="{{ \Illuminate\Support\Str::lower($survey->judul . ' ' . ($survey->kategori ?? '') . ' ' . ($survey->deskripsi ?? '')) }}">

                    <div class="survey-card-top">

                        <div class="survey-icon">
                            📋
                        </div>

                        @if($isCompleted)

                            <span class="survey-status completed">
                                ✓ Sudah Dikerjakan
                            </span>

                        @else

                            <span class="survey-status available">
                                ● Tersedia
                            </span>

                        @endif

                    </div>

                    <h3>
                        {{ $survey->judul }}
                    </h3>

                    <p class="survey-description">
                        {{ $survey->deskripsi ?: 'Tidak ada deskripsi survei.' }}
                    </p>

                    <div class="survey-info">

                        <div class="survey-info-item">
                            <span class="survey-info-label">
                                Kategori
                            </span>

                            <span class="survey-info-value">
                                {{ $survey->kategori ?: 'Umum' }}
                            </span>
                        </div>

                        <div class="survey-info-item">
                            <span class="survey-info-label">
                                Tanggal Mulai
                            </span>

                            <span class="survey-info-value">
                                {{ $survey->tanggal_mulai
                                    ? \Carbon\Carbon::parse($survey->tanggal_mulai)->format('d M Y')
                                    : 'Tidak ditentukan'
                                }}
                            </span>
                        </div>

                        <div class="survey-info-item">
                            <span class="survey-info-label">
                                Batas Pengisian
                            </span>

                            <span class="survey-info-value">
                                {{ $survey->tanggal_selesai
                                    ? \Carbon\Carbon::parse($survey->tanggal_selesai)->format('d M Y')
                                    : 'Tidak ditentukan'
                                }}
                            </span>
                        </div>

                    </div>

                    @if($isCompleted)

                        <div class="survey-action completed-action">
                            ✓ Jawaban Telah Dikirim
                        </div>

                    @else

                        <a href="{{ route('murid.surveys.show', $survey->id) }}"
                           class="survey-action">
                            Isi Survei Sekarang →
                        </a>

                    @endif

                </article>

            @endforeach

        </div>

        {{-- PAGINATION --}}
        @if($surveys->hasPages())
            <div class="survey-pagination">
                {{ $surveys->links() }}
            </div>
        @endif

    @endif

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('surveySearch');
    const cards = Array.from(document.querySelectorAll('.survey-card'));
    const count = document.getElementById('surveyResultCount');
    if (!search) return;

    search.addEventListener('input', function () {
        const keyword = this.value.trim().toLocaleLowerCase('id');
        let visible = 0;
        cards.forEach(function (card) {
            const match = (card.dataset.search || '').toLocaleLowerCase('id').includes(keyword);
            card.hidden = !match;
            if (match) visible++;
        });
        if (count) {
            count.textContent = keyword
                ? 'Menampilkan ' + visible + ' dari ' + cards.length + ' survei pada halaman ini'
                : 'Menampilkan ' + cards.length + ' survei pada halaman ini';
        }
    });
});
</script>

@endsection