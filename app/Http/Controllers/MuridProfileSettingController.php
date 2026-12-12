<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\File;

class MuridProfileSettingController extends Controller
{
    public function index()
    {
        $murid = Auth::user();

        abort_unless($murid && $murid->role === 'murid', 403);

        return view('murid.profile-setting', compact('murid'));
    }

    public function update(Request $request)
    {
        $murid = Auth::user();

        abort_unless($murid && $murid->role === 'murid', 403);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($murid->id),
            ],

            'no_hp' => ['nullable', 'string', 'max:20'],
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

            'hapus_foto' => ['nullable', 'boolean'],

            'notif_keamanan' => ['nullable', 'boolean'],
            'notif_aktivitas' => ['nullable', 'boolean'],
            'notif_survei' => ['nullable', 'boolean'],

            'password_lama' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Pemeriksaan perubahan password.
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

            if (!Hash::check($data['password_lama'], $murid->password)) {
                throw ValidationException::withMessages([
                    'password_lama' => 'Password saat ini tidak sesuai.',
                ]);
            }
        }

        $fotoLama = $murid->foto_profil;
        $fotoBaru = null;

        // Upload foto profil.
        if ($request->hasFile('foto_profil')) {
            $fotoBaru = $request->file('foto_profil')
                ->store('foto-profil/murid', 'public');

            if (!$fotoBaru) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'foto_profil' => 'Foto gagal disimpan. Silakan coba lagi.',
                    ]);
            }
        }

        $murid->nama = $data['nama'];
        $murid->email = $data['email'] ?? null;
        $murid->no_hp = $data['no_hp'] ?? null;
        $murid->bio = $data['bio'] ?? null;

        $murid->alamat_kampung = $data['alamat_kampung'] ?? null;
        $murid->alamat_rt = $data['alamat_rt'] ?? null;
        $murid->alamat_rw = $data['alamat_rw'] ?? null;
        $murid->alamat_desa = $data['alamat_desa'] ?? null;
        $murid->alamat_kecamatan = $data['alamat_kecamatan'] ?? null;
        $murid->alamat_kabupaten = $data['alamat_kabupaten'] ?? null;
        $murid->alamat_provinsi = $data['alamat_provinsi'] ?? null;
        $murid->alamat_kode_pos = $data['alamat_kode_pos'] ?? null;

        $murid->notif_keamanan = $request->boolean('notif_keamanan');
        $murid->notif_aktivitas = $request->boolean('notif_aktivitas');
        $murid->notif_survei = $request->boolean('notif_survei');

        if ($fotoBaru) {
            $murid->foto_profil = $fotoBaru;
        } elseif ($request->boolean('hapus_foto')) {
            $murid->foto_profil = null;
        }

        if ($adaInputPassword) {
            $murid->password = Hash::make($data['password']);
        }

        $murid->save();

        // Hapus foto lama setelah data berhasil disimpan.
        if (
            ($fotoBaru || $request->boolean('hapus_foto')) &&
            $fotoLama
        ) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('murid.profile.setting')
            ->with('success', 'Pengaturan akun berhasil diperbarui.');
    }
}