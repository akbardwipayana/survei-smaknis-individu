<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ViolationController extends Controller
{
    /**
     * Pastikan hanya Admin yang dapat mengakses data pelanggaran.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Hanya Admin yang boleh mengakses data pelanggaran.'
        );
    }

    /**
     * Menampilkan daftar pelanggaran siswa.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $baseQuery = DB::table('violations')
            ->join('users', 'violations.user_id', '=', 'users.id')
            ->join('surveys', 'violations.survey_id', '=', 'surveys.id');

        $totalPelanggaran = (clone $baseQuery)->count();

        $menunggu = (clone $baseQuery)
    ->whereIn('violations.status_penanganan', [
        'menunggu',
        'perlu_verifikasi',
    ])
    ->count();

        $ditangani = (clone $baseQuery)
            ->whereIn('violations.status_penanganan', ['ditangani', 'selesai'])
            ->count();

        $query = (clone $baseQuery)->select(
            'violations.*',
            'users.nama as nama_siswa',
            'users.nis',
            'users.kelas',
            'surveys.judul as judul_survei'
        );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('users.nama', 'like', "%{$cari}%")
                    ->orWhere('users.nis', 'like', "%{$cari}%")
                    ->orWhere('surveys.judul', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'violations.status_penanganan',
                $request->status
            );
        }

        $violations = $query
            ->orderByRaw("
    CASE
        WHEN violations.status_penanganan IN ('menunggu', 'perlu_verifikasi') THEN 0
        WHEN violations.status_penanganan = 'ditangani' THEN 1
        ELSE 2
    END
")
            ->orderByDesc('violations.terdeteksi_pada')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pelanggaran.index', compact(
            'violations',
            'totalPelanggaran',
            'menunggu',
            'ditangani'
        ));
    }

    /**
     * Menyimpan hasil pemeriksaan dan keputusan tindak lanjut Admin.
     */
    public function update(Request $request, int $violation)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'status_penanganan' => [
                'required',
                Rule::in(['menunggu', 'ditangani', 'selesai']),
            ],
            'jenis_sanksi' => ['nullable', 'string', 'max:150'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['updated_at'] = now();

        $affected = DB::table('violations')
            ->where('id', $violation)
            ->update($data);

        if ($affected === 0) {
            $exists = DB::table('violations')
                ->where('id', $violation)
                ->exists();

            if (! $exists) {
                abort(404, 'Catatan pelanggaran tidak ditemukan.');
            }
        }

        return redirect()
            ->route('admin.pelanggaran.index')
            ->with('ok', 'Hasil pemeriksaan pelanggaran berhasil disimpan.');
    }
}