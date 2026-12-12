<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nis', 'like', "%{$cari}%");
            });
        }

        if (
            $request->filled('role') &&
            in_array($request->role, ['admin', 'guru', 'murid'])
        ) {
            $query->where('role', $request->role);
        }

        $totalAdmin = User::where('role', 'admin')->count();
        $totalGuru = User::where('role', 'guru')->count();
        $totalMurid = User::where('role', 'murid')->count();

        $users = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact(
            'users',
            'totalAdmin',
            'totalGuru',
            'totalMurid'
        ));
    }

    public function create()
    {
        $kelas = Kelas::with('jurusan')
            ->orderBy('nama_kelas')
            ->get();

        return view('users.create', [
            'kelas' => $kelas,
        ]);
    }

    public function store(Request $request)
    {
        $daftarKelas = Kelas::pluck('nama_kelas')
            ->unique()
            ->values()
            ->all();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nis' => [
                'required',
                'string',
                'max:30',
                'unique:users,nis',
            ],
            'role' => [
                'required',
                Rule::in(['admin', 'guru', 'murid']),
            ],
            'kelas' => [
                'nullable',
                'required_if:role,murid',
                'string',
                'max:30',
                Rule::in($daftarKelas),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ], [
            'kelas.required_if' => 'Silakan pilih kelas untuk akun siswa.',
            'kelas.in' => 'Kelas yang dipilih tidak tersedia. Silakan pilih dari daftar.',
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $kelas = Kelas::with('jurusan')
            ->orderBy('nama_kelas')
            ->get();

        return view('users.edit', [
            'user' => $user,
            'kelas' => $kelas,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $daftarKelas = Kelas::pluck('nama_kelas')
            ->unique()
            ->values()
            ->all();

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'nis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'nis')->ignore($user->id),
            ],
            'role' => [
                'required',
                Rule::in(['admin', 'guru', 'murid']),
            ],
            'kelas' => [
                'nullable',
                'required_if:role,murid',
                'string',
                'max:30',
                Rule::in($daftarKelas),
            ],
        ], [
            'kelas.required_if' => 'Silakan pilih kelas untuk akun siswa.',
            'kelas.in' => 'Kelas yang dipilih tidak tersedia. Silakan pilih dari daftar.',
        ]);

        if (
            (int) $user->id === (int) auth()->id() &&
            $validated['role'] !== $user->role
        ) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        if (
            $user->role === 'admin' &&
            $validated['role'] !== 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()
                ->withInput()
                ->with('error', 'Admin terakhir tidak dapat diubah rolenya.');
        }

        if ($validated['role'] !== 'murid') {
            $validated['kelas'] = null;
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if (
            $user->role === 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()
                ->with('error', 'Admin terakhir tidak dapat dihapus.');
        }

        if ($user->responses()->exists()) {
            return back()->with(
                'error',
                'Pengguna tidak dapat dihapus karena memiliki riwayat pengisian survei.'
            );
        }

        if ($user->surveys()->exists()) {
            return back()->with(
                'error',
                'Pengguna tidak dapat dihapus karena masih memiliki survei.'
            );
        }

        // Soft delete: data masuk ke Pemulihan Data.
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus dan dapat dipulihkan.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'selected_users' => [
                'required',
                'array',
                'min:1',
            ],
            'selected_users.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],
        ], [
            'selected_users.required' => 'Pilih minimal satu pengguna terlebih dahulu.',
            'selected_users.min' => 'Pilih minimal satu pengguna terlebih dahulu.',
        ]);

        $selectedIds = $validated['selected_users'];

        // Hanya Guru dan Murid yang boleh diproses.
        $selectedUsers = User::whereIn('id', $selectedIds)
            ->whereIn('role', ['guru', 'murid'])
            ->get();

        $totalDipilih = count($selectedIds);
        $totalDihapus = 0;

        DB::transaction(function () use (
            $selectedUsers,
            &$totalDihapus
        ) {
            foreach ($selectedUsers as $user) {
                if ((int) $user->id === (int) auth()->id()) {
                    continue;
                }

                if ($user->responses()->exists()) {
                    continue;
                }

                if ($user->surveys()->exists()) {
                    continue;
                }

                // Soft delete.
                $user->delete();
                $totalDihapus++;
            }
        });

        $totalDilewati = $totalDipilih - $totalDihapus;

        if ($totalDihapus === 0) {
            return redirect()
                ->route('admin.users.index')
                ->with(
                    'error',
                    'Tidak ada akun yang dapat dihapus. Akun mungkin Admin atau masih memiliki data survei.'
                );
        }

        $pesan = "{$totalDihapus} akun berhasil dihapus.";

        if ($totalDilewati > 0) {
            $pesan .= " {$totalDilewati} akun dilewati karena merupakan Admin atau masih memiliki data survei.";
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', $pesan);
    }

    /**
     * Memulihkan pengguna yang sudah dihapus.
     */
    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $user->restore();

        return redirect()
            ->route('surveys.trash', ['tab' => 'users'])
            ->with('ok', 'Pengguna berhasil dipulihkan.');
    }

    /**
     * Menghapus pengguna secara permanen.
     */
    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        // Perlindungan agar data yang masih berhubungan tidak terhapus.
        if ($user->responses()->exists()) {
            return redirect()
                ->route('surveys.trash', ['tab' => 'users'])
                ->with('error', 'Pengguna tidak dapat dihapus permanen karena masih memiliki riwayat survei.');
        }

        if ($user->surveys()->exists()) {
            return redirect()
                ->route('surveys.trash', ['tab' => 'users'])
                ->with('error', 'Pengguna tidak dapat dihapus permanen karena masih memiliki survei.');
        }

        $user->forceDelete();

        return redirect()
            ->route('surveys.trash', ['tab' => 'users'])
            ->with('ok', 'Pengguna berhasil dihapus secara permanen.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Password pengguna berhasil diubah.');
    }
}