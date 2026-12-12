<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasJurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::with('kelas')
            ->orderBy('nama_jurusan')
            ->get();

        $kelas = Kelas::with('jurusan')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.kelas-jurusan', compact(
            'jurusans',
            'kelas'
        ));
    }

    public function storeJurusan(Request $request)
    {
        $request->validate([
            'nama_jurusan' => [
                'required',
                'string',
                'max:100',
                'unique:jurusans,nama_jurusan',
            ],
        ], [
            'nama_jurusan.required' => 'Nama jurusan wajib diisi.',
            'nama_jurusan.unique' => 'Jurusan tersebut sudah terdaftar.',
        ]);

        Jurusan::create([
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return back()->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function updateJurusan(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jurusans', 'nama_jurusan')->ignore($jurusan->id),
            ],
        ]);

        $jurusan->update([
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return back()->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroyJurusan(Jurusan $jurusan)
    {
        if ($jurusan->kelas()->exists()) {
            return back()->with(
                'error',
                'Jurusan tidak bisa dihapus karena masih digunakan oleh data kelas.'
            );
        }

        $jurusan->delete();

        return back()->with('success', 'Jurusan berhasil dihapus.');
    }

    public function storeKelas(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'jurusan_id' => 'required|exists:jurusans,id',
            'nama_kelas' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')
                    ->where('jurusan_id', $request->jurusan_id),
            ],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas tersebut sudah terdaftar pada jurusan ini.',
            'jurusan_id.required' => 'Silakan pilih jurusan.',
            'jurusan_id.exists' => 'Jurusan yang dipilih tidak ditemukan.',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'jurusan_id' => $request->jurusan_id,
        ]);

        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function updateKelas(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')
                    ->where('jurusan_id', $request->jurusan_id)
                    ->ignore($kelas->id),
            ],
            'jurusan_id' => 'required|exists:jurusans,id',
        ]);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'jurusan_id' => $request->jurusan_id,
        ]);

        return back()->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroyKelas(Kelas $kelas)
    {
        $kelas->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}