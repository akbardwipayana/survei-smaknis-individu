<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class GuruProfileSettingController extends Controller
{
    public function index()
    {
        $guru = Auth::user();

        abort_unless($guru && $guru->role === 'guru', 403);

        return view('guru.profile-setting', compact('guru'));
    }

    public function update(Request $request)
    {
        $guru = Auth::user();

        abort_unless($guru && $guru->role === 'guru', 403);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($guru->id),
            ],

            'bio' => ['nullable', 'string', 'max:500'],

            'alamat_kampung' => ['nullable', 'string', 'max:255'],
            'alamat_rt' => ['nullable', 'string', 'max:10'],
            'alamat_rw' => ['nullable', 'string', 'max:10'],
            'alamat_desa' => ['nullable', 'string', 'max:255'],
            'alamat_kecamatan' => ['nullable', 'string', 'max:255'],
            'alamat_kabupaten' => ['nullable', 'string', 'max:255'],
            'alamat_provinsi' => ['nullable', 'string', 'max:255'],
            'alamat_kode_pos' => ['nullable', 'string', 'max:10'],

            'foto_profil' => [
                'nullable',
                File::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max(2048),
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        $fotoLama = $guru->foto_profil;

        if ($request->hasFile('foto_profil')) {
            $fotoBaru = $request->file('foto_profil')
                ->store('foto-profil/guru', 'public');

            if (!$fotoBaru) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'foto_profil' => 'Foto gagal disimpan. Silakan coba lagi.',
                    ]);
            }

            $guru->foto_profil = $fotoBaru;
        }

        $guru->nama = $data['nama'];
        $guru->email = $data['email'] ?? null;
        $guru->bio = $data['bio'] ?? null;

        $guru->alamat_kampung = $data['alamat_kampung'] ?? null;
        $guru->alamat_rt = $data['alamat_rt'] ?? null;
        $guru->alamat_rw = $data['alamat_rw'] ?? null;
        $guru->alamat_desa = $data['alamat_desa'] ?? null;
        $guru->alamat_kecamatan = $data['alamat_kecamatan'] ?? null;
        $guru->alamat_kabupaten = $data['alamat_kabupaten'] ?? null;
        $guru->alamat_provinsi = $data['alamat_provinsi'] ?? null;
        $guru->alamat_kode_pos = $data['alamat_kode_pos'] ?? null;

        $guru->save();

        if ($request->hasFile('foto_profil') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('guru.profile.setting')
            ->with('success', 'Pengaturan profil berhasil disimpan.');
    }
}