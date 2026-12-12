<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminProfileSettingController extends Controller
{
    public function index()
    {
        $admin = Auth::user();

        abort_unless($admin && $admin->role === 'admin', 403);

        return view('admin.profile-setting', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::user();

        abort_unless($admin && $admin->role === 'admin', 403);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'no_hp' => ['nullable', 'string', 'max:20'],

            'alamat_kampung' => ['nullable', 'string', 'max:255'],
            'alamat_rt' => ['nullable', 'string', 'max:10'],
            'alamat_rw' => ['nullable', 'string', 'max:10'],
            'alamat_desa' => ['nullable', 'string', 'max:255'],
            'alamat_kecamatan' => ['nullable', 'string', 'max:255'],
            'alamat_kabupaten' => ['nullable', 'string', 'max:255'],
            'alamat_provinsi' => ['nullable', 'string', 'max:255'],
            'alamat_kode_pos' => ['nullable', 'string', 'max:10'],

            'bio' => ['nullable', 'string', 'max:500'],
            'foto_profil' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'hapus_foto' => ['nullable', 'boolean'],

            'notif_keamanan' => ['nullable', 'boolean'],
            'notif_aktivitas' => ['nullable', 'boolean'],
            'notif_survei' => ['nullable', 'boolean'],

            'password_lama' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['nullable', 'string'],
        ]);

        $adaInputPassword =
            $request->filled('password_lama') ||
            $request->filled('password') ||
            $request->filled('password_confirmation');

        if ($adaInputPassword) {
            if (
                !$request->filled('password_lama') ||
                !$request->filled('password') ||
                !$request->filled('password_confirmation')
            ) {
                throw ValidationException::withMessages([
                    'password' => 'Isi password lama, password baru, dan konfirmasi password.',
                ]);
            }

            if (!Hash::check($data['password_lama'], $admin->password)) {
                throw ValidationException::withMessages([
                    'password_lama' => 'Password saat ini tidak sesuai.',
                ]);
            }
        }

        $fotoLama = $admin->foto_profil;
        $fotoBaru = null;

        if ($request->hasFile('foto_profil')) {
            $fotoBaru = $request->file('foto_profil')
                ->store('foto-profil/admin', 'public');
        }

        $admin->nama = $data['nama'];
        $admin->email = $data['email'] ?? null;
        $admin->no_hp = $data['no_hp'] ?? null;
        $admin->bio = $data['bio'] ?? null;

        // Simpan alamat ke kolom masing-masing.
        $admin->alamat_kampung = $data['alamat_kampung'] ?? null;
        $admin->alamat_rt = $data['alamat_rt'] ?? null;
        $admin->alamat_rw = $data['alamat_rw'] ?? null;
        $admin->alamat_desa = $data['alamat_desa'] ?? null;
        $admin->alamat_kecamatan = $data['alamat_kecamatan'] ?? null;
        $admin->alamat_kabupaten = $data['alamat_kabupaten'] ?? null;
        $admin->alamat_provinsi = $data['alamat_provinsi'] ?? null;
        $admin->alamat_kode_pos = $data['alamat_kode_pos'] ?? null;

        $admin->notif_keamanan = $request->boolean('notif_keamanan');
        $admin->notif_aktivitas = $request->boolean('notif_aktivitas');
        $admin->notif_survei = $request->boolean('notif_survei');

        if ($fotoBaru) {
            $admin->foto_profil = $fotoBaru;
        } elseif ($request->boolean('hapus_foto')) {
            $admin->foto_profil = null;
        }

        if ($adaInputPassword) {
            $admin->password = Hash::make($data['password']);
        }

        $admin->save();

        if (($fotoBaru || $request->boolean('hapus_foto')) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.profile.setting')
            ->with('success', 'Pengaturan profil berhasil diperbarui.');
    }
}