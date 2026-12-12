<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query()->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('user_role', $request->role);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        $logs = $query->paginate(15)->withQueryString();

        $totalAktivitas = ActivityLog::count();

        $aktivitasHariIni = ActivityLog::whereDate(
            'created_at',
            today()
        )->count();

        $totalLoginHariIni = ActivityLog::where('action', 'login')
            ->whereDate('created_at', today())
            ->count();

        $totalPerubahan = ActivityLog::whereIn('action', [
            'create',
            'update',
            'delete',
        ])->count();

        $aktivitasTerbaru = ActivityLog::latest()
            ->take(5)
            ->get();

        return view('admin.activity-logs.index', compact(
            'logs',
            'totalAktivitas',
            'aktivitasHariIni',
            'totalLoginHariIni',
            'totalPerubahan',
            'aktivitasTerbaru'
        ));
    }

    public function show(ActivityLog $activityLog)
    {
        return view('admin.activity-logs.show', compact('activityLog'));
    }

    public function clearOld()
    {
        $batasWaktu = now()->subDays(5);

        $jumlahDihapus = ActivityLog::where(
            'created_at',
            '<',
            $batasWaktu
        )->count();

        ActivityLog::where(
            'created_at',
            '<',
            $batasWaktu
        )->delete();

        return redirect()
            ->route('admin.activity-logs.index')
            ->with(
                'success',
                $jumlahDihapus > 0
                    ? "{$jumlahDihapus} log aktivitas yang lebih dari 5 hari berhasil dibersihkan."
                    : 'Tidak ada log aktivitas yang lebih dari 5 hari.'
            );
    }
}