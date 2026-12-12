@extends('layouts.murid')

@section('title', 'Isi Survei')
@section('page-title', 'Formulir Survei')
@section('page-description', 'Isi pertanyaan survei dengan jawaban yang sesuai.')

@section('content')

<style>
    .form-survey {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .form-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 20px;
        color: #fff;
        background: linear-gradient(120deg, #102c52, #1d5590);
        box-shadow: 0 12px 30px rgba(16,44,82,.13);
    }

    .form-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: -65px;
        top: -105px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .form-hero-content {
        position: relative;
        z-index: 1;
    }

    .form-hero-label {
        display: inline-flex;
        padding: 7px 12px;
        margin-bottom: 14px;
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        font-size: 11px;
        font-weight: 700;
    }

    .form-hero h2 {
        margin: 0 0 10px;
        font-size: clamp(23px,3vw,30px);
        font-weight: 800;
        line-height: 1.4;
    }

    .form-hero p {
        max-width: 700px;
        margin: 0;
        color: rgba(255,255,255,.83);
        font-size: 13px;
        line-height: 1.8;
    }

    .form-information {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(150px,1fr));
        gap: 13px;
    }

    .information-card {
        padding: 17px;
        border-radius: 14px;
        background: var(--card,#fff);
        border: 1px solid var(--border,#e5eaf1);
    }

    .information-card small {
        display: block;
        margin-bottom: 7px;
        color: var(--text-secondary,#64748b);
        font-size: 11px;
    }

    .information-card strong {
        color: var(--text,#172b4d);
        font-size: 13px;
    }

    .question-panel {
        padding: 25px;
        border-radius: 18px;
        background: var(--card,#fff);
        border: 1px solid var(--border,#e5eaf1);
        box-shadow: 0 5px 18px rgba(15,23,42,.035);
    }

    .question-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 22px;
    }

    .question-header h2 {
        margin: 0 0 6px;
        color: var(--text,#172b4d);
        font-size: 20px;
        font-weight: 800;
    }

    .question-header p {
        margin: 0;
        color: var(--text-secondary,#64748b);
        font-size: 12px;
    }

    .question-counter {
        padding: 8px 12px;
        border-radius: 10px;
        background: #eaf2ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .progress-container {
        margin-bottom: 25px;
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 9px;
        color: var(--text-secondary,#64748b);
        font-size: 11px;
    }

    .progress-track {
        height: 7px;
        overflow: hidden;
        border-radius: 20px;
        background: var(--hover,#e8edf4);
    }

    .progress-fill {
        width: 0;
        height: 100%;
        border-radius: 20px;
        background: linear-gradient(90deg,#2563eb,#38bdf8);
        transition: width .2s ease;
    }

    .question-item {
        padding: 24px 0;
        border-bottom: 1px solid var(--border,#e5eaf1);
    }

    .question-item:last-of-type {
        border-bottom: none;
    }

    .question-title {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 19px;
    }

    .question-number {
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 37px;
        height: 37px;
        border-radius: 11px;
        background: #eaf2ff;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 800;
    }

    .question-title h3 {
        margin: 2px 0 5px;
        color: var(--text,#172b4d);
        font-size: 15px;
        line-height: 1.7;
        font-weight: 750;
    }

    .question-type {
        color: var(--text-secondary,#64748b);
        font-size: 11px;
    }

    .option-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        padding-left: 50px;
    }

    .option-label {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 15px;
        border: 1px solid var(--border,#e5eaf1);
        border-radius: 11px;
        background: var(--card,#fff);
        cursor: pointer;
        transition: .2s;
        color: var(--text,#334155);
        font-size: 13px;
        line-height: 1.6;
    }

    .option-label:hover {
        border-color: #60a5fa;
        background: #f0f6ff;
    }

    .option-label:has(input:checked) {
        border-color: #3b82f6;
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 700;
    }

    .option-label input {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        accent-color: #2563eb;
    }

    .answer-input,
    .answer-textarea {
        display: block;
        width: 100%;
        padding: 14px 16px;
        border: 1px solid var(--border,#dbe3ed);
        border-radius: 11px;
        background: var(--card,#fff);
        color: var(--text,#172b4d);
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .answer-input:focus,
    .answer-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.11);
    }

    .answer-textarea {
        min-height: 125px;
        resize: vertical;
        line-height: 1.8;
    }

    .answer-wrapper {
        padding-left: 50px;
    }

    .question-error {
        padding-left: 50px;
        margin-top: 9px;
        color: #dc2626;
        font-size: 12px;
    }

    .form-error {
        padding: 16px;
        margin-bottom: 20px;
        border-radius: 12px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-size: 13px;
        line-height: 1.8;
    }

    .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 22px;
        margin-top: 15px;
        border-top: 1px solid var(--border,#e5eaf1);
    }

    .form-footer-note {
        max-width: 300px;
        color: var(--text-secondary,#64748b);
        font-size: 11px;
        line-height: 1.7;
    }

    .form-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .form-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 12px 19px;
        border: none;
        border-radius: 10px;
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        transition: .2s;
    }

    .form-button-primary {
        background: #1d4ed8;
        color: #fff;
    }

    .form-button-primary:hover {
        background: #1e40af;
    }

    .form-button-secondary {
        background: var(--hover,#f1f5f9);
        color: var(--text,#334155);
    }

    .form-button-secondary:hover {
        background: var(--border,#dbe3ed);
    }

    .form-notice {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px;
        border-radius: 12px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 12px;
        line-height: 1.7;
    }

    @media(max-width:600px) {
        .form-hero {
            padding: 23px 20px;
        }

        .question-panel {
            padding: 18px;
        }

        .question-header {
            flex-direction: column;
        }

        .question-item {
            padding: 21px 0;
        }

        .option-list,
        .answer-wrapper,
        .question-error {
            padding-left: 0;
        }

        .question-title {
            gap: 10px;
        }

        .form-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .form-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .form-button {
            padding: 12px 10px;
        }
    }
</style>

@php
    $totalQuestions = $survey->questions->count();
@endphp

<div class="form-survey">

    {{-- HERO --}}
    <section class="form-hero">
        <div class="form-hero-content">

            <span class="form-hero-label">
                📋 FORMULIR SURVEI SMAKNIS
            </span>

            <h2>{{ $survey->judul }}</h2>

            <p>
                {{ $survey->deskripsi ?: 'Silakan isi pertanyaan survei berikut dengan jujur dan sesuai pengalaman kamu.' }}
            </p>

        </div>
    </section>

    {{-- INFORMASI SURVEI --}}
    <div class="form-information">

        <div class="information-card">
            <small>Kategori Survei</small>
            <strong>{{ $survey->kategori ?: 'Umum' }}</strong>
        </div>

        <div class="information-card">
            <small>Jumlah Pertanyaan</small>
            <strong>{{ $totalQuestions }} Pertanyaan</strong>
        </div>

        <div class="information-card">
            <small>Status Survei</small>
            <strong style="color:#15803d;">● Aktif</strong>
        </div>

    </div>

    {{-- FORM --}}
    <div class="question-panel">

        <div class="question-header">
            <div>
                <h2>Pertanyaan Survei</h2>
                <p>Berikan jawaban sesuai pengalaman dan pendapat kamu.</p>
            </div>

            <span class="question-counter">
                {{ $totalQuestions }} Pertanyaan
            </span>
        </div>

        {{-- PROGRESS --}}
        <div class="progress-container">
            <div class="progress-info">
                <span>Progres pengisian</span>
                <strong id="progressText">0%</strong>
            </div>

            <div class="progress-track">
                <div class="progress-fill" id="progressFill"></div>
            </div>
        </div>

        {{-- ERROR --}}
        @if($errors->any())
            <div class="form-error">
                <strong>⚠ Periksa kembali jawaban kamu.</strong>

                <ul style="padding-left:20px;margin:8px 0 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-notice">
            <span>ℹ️</span>
            <div>
                Jawablah pertanyaan dengan jujur. Pastikan jawaban sudah benar sebelum dikirim.
                Pertanyaan pilihan wajib dijawab, sedangkan jawaban teks dapat diisi sesuai kebutuhan.
            </div>
        </div>

        <form
            id="surveyForm"
            method="POST"
            action="{{ route('murid.surveys.store', $survey->id) }}"
        >

            @csrf

            @foreach($survey->questions as $question)

                <div class="question-item">

                    <div class="question-title">

                        <span class="question-number">
                            {{ $loop->iteration }}
                        </span>

                        <div>
                            <h3>{{ $question->teks }}</h3>

                            <span class="question-type">
                                @switch($question->type)
                                    @case('pg')
                                        Pilihan Ganda
                                        @break

                                    @case('likert')
                                        Skala Penilaian
                                        @break

                                    @case('yes_no')
                                        Ya / Tidak
                                        @break

                                    @case('short_text')
                                        Jawaban Singkat
                                        @break

                                    @case('essay')
                                        Jawaban Uraian
                                        @break
                                @endswitch
                            </span>
                        </div>

                    </div>

                    {{-- PILIHAN JAWABAN --}}
                    @if(in_array($question->type, ['pg', 'likert', 'yes_no'], true))

                        <div class="option-list">

                            @foreach($question->options as $option)

                                <label class="option-label">

                                    <input
                                        type="radio"
                                        name="answers[{{ $question->id }}]"
                                        value="{{ $option->id }}"
                                        required
                                        {{ old('answers.' . $question->id) == $option->id ? 'checked' : '' }}
                                    >

                                    <span>{{ $option->label }}</span>

                                </label>

                            @endforeach

                        </div>

                    {{-- JAWABAN SINGKAT --}}
                    @elseif($question->type === 'short_text')

                        <div class="answer-wrapper">

                            <input
                                type="text"
                                class="answer-input"
                                name="answers[{{ $question->id }}]"
                                value="{{ old('answers.' . $question->id) }}"
                                maxlength="500"
                                placeholder="Tulis jawaban singkat kamu..."
                            >

                        </div>

                    {{-- JAWABAN ESAI --}}
                    @elseif($question->type === 'essay')

                        <div class="answer-wrapper">

                            <textarea
                                class="answer-textarea"
                                name="answers[{{ $question->id }}]"
                                maxlength="5000"
                                placeholder="Tuliskan pendapat dan jawaban kamu di sini..."
                            >{{ old('answers.' . $question->id) }}</textarea>

                        </div>

                    @endif

                    {{-- ERROR PER PERTANYAAN --}}
                    @error('answers.' . $question->id)
                        <div class="question-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            @endforeach

            {{-- TOMBOL --}}
            <div class="form-footer">

                <div class="form-footer-note">
                    Pastikan semua pilihan jawaban sudah sesuai sebelum menekan tombol kirim.
                </div>

                <div class="form-buttons">

                    <a
                        href="{{ route('murid.surveys.index') }}"
                        class="form-button form-button-secondary"
                    >
                        ← Kembali
                    </a>

                    <button
                        type="submit"
                        class="form-button form-button-primary"
                        id="submitButton"
                    >
                        Kirim Jawaban →
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('surveyForm');
    const progressFill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');
    const submitButton = document.getElementById('submitButton');

    if (!form) return;

    const questions = Array.from(
        form.querySelectorAll('.question-item')
    );

    function updateProgress() {

        let answered = 0;

        questions.forEach(function (question) {

            const radios = question.querySelectorAll('input[type="radio"]');

            const textInput = question.querySelector(
                'input[type="text"], textarea'
            );

            let hasAnswer = false;

            if (radios.length > 0) {
                hasAnswer = Array.from(radios).some(
                    radio => radio.checked
                );
            } else if (textInput) {
                hasAnswer = textInput.value.trim().length > 0;
            }

            if (hasAnswer) {
                answered++;
            }

        });

        const percentage = questions.length > 0
            ? Math.round((answered / questions.length) * 100)
            : 0;

        progressFill.style.width = percentage + '%';
        progressText.textContent = percentage + '%';

    }

    form.addEventListener('change', updateProgress);
    form.addEventListener('input', updateProgress);

    updateProgress();

    form.addEventListener('submit', function (event) {

        const confirmed = confirm(
            'Apakah kamu yakin ingin mengirim jawaban survei ini? Jawaban yang sudah dikirim tidak dapat diubah melalui formulir ini.'
        );

        if (!confirmed) {
            event.preventDefault();
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Mengirim Jawaban...';

    });

});
</script>

@endsection