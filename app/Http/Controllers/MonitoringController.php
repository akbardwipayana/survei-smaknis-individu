<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class MonitoringController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    private function getMonitoringData(Request $request)
    {
        $today = now()->toDateString();

        $totalSiswa = User::where('role', 'murid')->count();

        $query = Survey::query()
            ->where('status', 'aktif')
            ->where(function ($q) use ($today) {
                $q->whereNull('tanggal_mulai')
                    ->orWhereDate('tanggal_mulai', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('tanggal_selesai')
                    ->orWhereDate('tanggal_selesai', '>=', $today);
            })
            ->withCount([
                'responses as jumlah_pengisi' => function ($q) {
                    $q->whereHas('user', function ($userQuery) {
                        $userQuery->where('role', 'murid');
                    });
                }
            ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where('judul', 'like', "%{$cari}%");
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $monitoringSurvei = $query
            ->orderBy('judul')
            ->get();

        foreach ($monitoringSurvei as $survei) {
            $survei->belum_mengisi = max(
                0,
                $totalSiswa - $survei->jumlah_pengisi
            );

            $survei->persentase = $totalSiswa > 0
                ? round(
                    ($survei->jumlah_pengisi / $totalSiswa) * 100,
                    1
                )
                : 0;
        }

        return compact('totalSiswa', 'monitoringSurvei');
    }

    private function validateFilters(Request $request): void
    {
        $request->validate([
            'cari' => ['nullable', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:100'],
        ]);
    }

    private function safeCsvText($value): string
    {
        $value = (string) ($value ?? '');

        if (preg_match('/^[\s]*[=+\-@]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();
        $this->validateFilters($request);

        $data = $this->getMonitoringData($request);

        $kategoriList = Survey::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('monitoring.index', array_merge(
            $data,
            compact('kategoriList')
        ));
    }

    public function export(Request $request)
    {
        $this->authorizeAdmin();
        $this->validateFilters($request);

        $data = $this->getMonitoringData($request);

        $filename = 'monitoring-survei-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $output = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'Nama Survei',
                'Kategori',
                'Sudah Mengisi',
                'Belum Mengisi',
                'Persentase Partisipasi',
            ], ';');

            foreach ($data['monitoringSurvei'] as $survei) {
                fputcsv($output, [
                    $this->safeCsvText($survei->judul),
                    $this->safeCsvText($survei->kategori),
                    $survei->jumlah_pengisi,
                    $survei->belum_mengisi,
                    $survei->persentase . '%',
                ], ';');
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $this->authorizeAdmin();
        $this->validateFilters($request);

        $data = $this->getMonitoringData($request);

        $pdf = Pdf::loadView('monitoring.pdf', array_merge(
            $data,
            [
                'tanggalCetak' => now()->translatedFormat('d F Y H:i'),
                'filterCari' => $request->cari,
                'filterKategori' => $request->kategori,
            ]
        ))->setPaper('a4', 'landscape');

        return $pdf->download(
            'monitoring-survei-' . now()->format('Y-m-d-His') . '.pdf'
        );
    }
}