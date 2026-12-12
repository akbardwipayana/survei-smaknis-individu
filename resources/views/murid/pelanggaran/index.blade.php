@extends('layouts.murid')

@section('title', 'Pelanggaran Saya')
@section('page-title', 'Pelanggaran Saya')
@section('page-description', 'Informasi pemeriksaan dan tindak lanjut pelanggaran survei')

@section('content')

<style>
    .violation-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .violation-stat {
        background: white;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 4px 15px #0f172a08;
    }

    .violation-stat span {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .violation-stat strong {
        display: block;
        color: #102b50;
        font-size: 27px;
    }

    .violation-card {
        background: white;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 16px;
        box-shadow: 0 4px 15px #0f172a08;
    }

    .violation-card h3 {
        color: #102b50;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .violation-meta {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 16px;
    }

    .violation-info {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        margin-top: 12px;
    }

    .violation-info small {
        display: block;
        color: #64748b;
        margin-bottom: 6px;
    }

    .violation-info p {
        color: #334155;
        font-size: 13px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-menunggu {
        background: #fef3c7;
        color: #92400e;
    }

    .status-ditangani {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-selesai {
        background: #dcfce7;
        color: #166534;
    }

    .empty-state {
        background: white;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 45px 20px;
        text-align: center;
        color: #64748b;
    }

    .empty-state h3 {
        color: #102b50;
        margin-bottom: 8px;
    }

    @media(max-width: 700px) {
        .violation-summary {
            grid-template-columns: 1fr;
        }

        .violation-card {
            padding: 17px;
        }
    }
</style>

<div class="violation-summary">
    <div class="violation-stat">
        <span>Total Catatan</span>
        <strong>{{ $totalPelanggaran }}</strong>
    </div>

    <div class="violation-stat">
        <span>Menunggu Pemeriksaan</span>
        <strong>{{ $menunggu }}</strong>
    </div>

    <div class="violation-stat">
        <span>Sudah Ditindaklanjuti</span>
        <strong>{{ $ditangani }}</strong>
    </div>
</div>

<div class="panel">
    <div class="section-heading">
        <h2>Riwayat Pelanggaran Survei</h2>
        <p>
            Catatan ini muncul apabila kamu belum mengisi survei wajib
            sampai melewati batas waktu.
        </p>
    </div>

    @forelse($violations as $violation)

        @php
            $status = $violation->status_penanganan;

            $statusLabel = match ($status) {
                'menunggu' => 'Menunggu Pemeriksaan',
                'ditangani' => 'Sedang Ditindaklanjuti',
                'selesai' => 'Selesai',
                default => 'Menunggu Verifikasi',
            };

            $statusClass = match ($status) {
                'ditangani' => 'status-ditangani',
                'selesai' => 'status-selesai',
                default => 'status-menunggu',
            };
        @endphp

        <div class="violation-card">

            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;">

                <div>
                    <h3>
                        {{ $violation->survey->judul ?? 'Survei tidak tersedia' }}
                    </h3>

                    <div class="violation-meta">
                        Terdeteksi:
                        {{ $violation->terdeteksi_pada?->format('d M Y, H:i') ?? '-' }}
                    </div>
                </div>

                <span class="status {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>

            </div>

            <div class="violation-info">
                <small>Konsekuensi dari Admin</small>

                <p>
                    {{ $violation->jenis_sanksi ?: 'Belum ditentukan oleh Admin.' }}
                </p>
            </div>

            <div class="violation-info">
                <small>Catatan Admin</small>

                <p>
                    {{ $violation->catatan ?: 'Belum ada catatan pemeriksaan.' }}
                </p>
            </div>

        </div>

    @empty

        <div class="empty-state">
            <h3>Tidak Ada Catatan Pelanggaran</h3>
            <p>
                Saat ini belum ada catatan pelanggaran survei
                yang tercatat untuk akun kamu.
            </p>
        </div>

    @endforelse

    <div style="margin-top:18px;">
        {{ $violations->links() }}
    </div>
</div>

@endsection