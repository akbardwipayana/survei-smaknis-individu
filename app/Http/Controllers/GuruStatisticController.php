<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GuruStatisticController extends Controller
{
    public function index()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'guru',
            403,
            'Halaman ini hanya dapat diakses Guru.'
        );

        $today = now()->toDateString();

        // Guru hanya melihat survei kategori Pembelajaran.
        $query = Survey::query()
            ->where('kategori', 'Pembelajaran');

        // Daftar survei dan jumlah responden siswa.
        $surveys = (clone $query)
            ->withCount([
                'responses' => function ($responseQuery) {
                    $responseQuery->whereHas('user', function ($userQuery) {
                        $userQuery->where('role', 'murid');
                    });
                },
            ])
            ->latest()
            ->get();

        // Total survei Pembelajaran.
        $totalSurveys = (clone $query)->count();

        // Survei aktif dan masih dalam periode.
        $activeSurveys = (clone $query)
            ->where('status', 'aktif')
            ->where(function ($q) use ($today) {
                $q->whereNull('tanggal_mulai')
                    ->orWhereDate('tanggal_mulai', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('tanggal_selesai')
                    ->orWhereDate('tanggal_selesai', '>=', $today);
            })
            ->count();

        // Survei nonaktif atau di luar periode.
        $inactiveSurveys = $totalSurveys - $activeSurveys;

        // Total pengisian survei Pembelajaran.
        $totalPengisian = DB::table('responses')
            ->join('surveys', 'responses.survey_id', '=', 'surveys.id')
            ->join('users', 'responses.user_id', '=', 'users.id')
            ->where('surveys.kategori', 'Pembelajaran')
            ->where('users.role', 'murid')
            ->count('responses.id');

        // Total siswa unik yang mengisi survei Pembelajaran.
        $totalResponden = DB::table('responses')
            ->join('surveys', 'responses.survey_id', '=', 'surveys.id')
            ->join('users', 'responses.user_id', '=', 'users.id')
            ->where('surveys.kategori', 'Pembelajaran')
            ->where('users.role', 'murid')
            ->distinct()
            ->count('responses.user_id');

        // Ringkasan survei berdasarkan kategori.
        $kategoriStatistik = (clone $query)
            ->select('kategori')
            ->selectRaw('COUNT(*) as jumlah_survei')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        return view('guru.statistik', compact(
            'surveys',
            'totalSurveys',
            'activeSurveys',
            'inactiveSurveys',
            'totalPengisian',
            'totalResponden',
            'kategoriStatistik'
        ));
    }
}