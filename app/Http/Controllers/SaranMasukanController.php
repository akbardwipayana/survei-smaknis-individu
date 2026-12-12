<?php

namespace App\Http\Controllers;

use App\Models\SaranMasukan;
use App\Models\Kelas;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SaranMasukanController extends Controller
{
    /**
     * Pastikan hanya Admin yang dapat mengelola masukan.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Hanya Admin yang boleh mengelola saran dan masukan.'
        );
    }

    /**
     * Form Saran & Sarana.
     */
    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();

        $kategoriSurvei = Category::where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view('saran-sarana.create', compact(
            'kelas',
            'kategoriSurvei'
        ));
    }

    /**
     * Simpan masukan umum atau permintaan survei dari Guru.
     */
    public function store(Request $request)
    {
        $jenisPengajuan = $request->input('jenis_pengajuan', 'masukan');

        abort_if(
            !in_array($jenisPengajuan, ['masukan', 'permintaan_survei'], true),
            422,
            'Jenis pengajuan tidak valid.'
        );

        // Permintaan survei hanya boleh dikirim oleh Guru.
        if ($jenisPengajuan === 'permintaan_survei') {
            abort_unless(
                Auth::check() && Auth::user()->role === 'guru',
                403,
                'Hanya Guru yang dapat mengajukan permintaan survei.'
            );
        }

        $rules = [
            'nama' => 'required|string|max:100',
            'kelas' => 'nullable|string|max:50',
            'judul' => 'required|string|max:150',
            'pesan' => 'required|string|max:3000',
        ];

        if ($jenisPengajuan === 'permintaan_survei') {
            $rules['kategori_survei'] = [
                'required',
                'string',
                'max:100',
                Rule::exists('categories', 'nama')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ];
        } else {
            $rules['kategori'] = 'required|in:saran,kritik,sarana';
        }

        $validated = $request->validate($rules);

        SaranMasukan::create([
            'user_id' => Auth::id(),
            'nama' => $validated['nama'],
            'kelas' => $validated['kelas'] ?? null,

            // Permintaan survei tetap menggunakan kategori saran
            // untuk menjaga kompatibilitas data lama.
            'kategori' => $jenisPengajuan === 'permintaan_survei'
                ? 'saran'
                : $validated['kategori'],

            'jenis_pengajuan' => $jenisPengajuan,

            'kategori_survei' => $jenisPengajuan === 'permintaan_survei'
                ? $validated['kategori_survei']
                : null,

            'judul' => $validated['judul'],
            'pesan' => $validated['pesan'],

            'status' => 'belum_dibaca',
        ]);

        $pesanSukses = $jenisPengajuan === 'permintaan_survei'
            ? 'Permintaan survei berhasil dikirim kepada Admin SMAKNIS.'
            : 'Terima kasih! Masukan kamu berhasil dikirim kepada Admin SMAKNIS.';

        return back()->with('success', $pesanSukses);
    }

    /**
     * Daftar masukan dan permintaan survei khusus Admin.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = SaranMasukan::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('jenis_pengajuan')) {
            $query->where('jenis_pengajuan', $request->jenis_pengajuan);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('judul', 'like', "%{$keyword}%")
                    ->orWhere('pesan', 'like', "%{$keyword}%")
                    ->orWhere('kategori_survei', 'like', "%{$keyword}%");
            });
        }

        // Nama variabel disamakan dengan Blade: $masukans.
        $masukans = $query->paginate(10)->withQueryString();

        $totalMasukan = SaranMasukan::count();

        $belumDibaca = SaranMasukan::where(
            'status',
            'belum_dibaca'
        )->count();

        $diproses = SaranMasukan::where(
            'status',
            'diproses'
        )->count();

        $selesai = SaranMasukan::where(
            'status',
            'selesai'
        )->count();

        $totalPermintaanSurvei = SaranMasukan::where(
            'jenis_pengajuan',
            'permintaan_survei'
        )->count();

        return view('admin.saran-sarana.index', compact(
            'masukans',
            'totalMasukan',
            'belumDibaca',
            'diproses',
            'selesai',
            'totalPermintaanSurvei'
        ));
    }

    /**
     * Detail masukan atau permintaan survei.
     */
    public function show(SaranMasukan $saranMasukan)
    {
        $this->authorizeAdmin();

        return view('admin.saran-sarana.show', compact(
            'saranMasukan'
        ));
    }

    /**
     * Ubah status masukan atau permintaan survei.
     */
    public function updateStatus(
        Request $request,
        SaranMasukan $saranMasukan
    ) {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'belum_dibaca',
                    'diproses',
                    'disetujui',
                    'ditolak',
                    'selesai',
                ]),
            ],
        ]);

        $saranMasukan->update($validated);

        return back()->with(
            'success',
            'Status pengajuan berhasil diperbarui.'
        );
    }

    /**
     * Hapus masukan.
     */
    public function destroy(SaranMasukan $saranMasukan)
    {
        $this->authorizeAdmin();

        $saranMasukan->delete();

        return redirect()
            ->route('admin.saran-sarana.index')
            ->with('success', 'Masukan berhasil dihapus.');
    }
}