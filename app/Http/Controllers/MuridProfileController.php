<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MuridProfileController extends Controller
{
    /**
     * Menampilkan halaman profil siswa.
     */
  public function edit()
{
    return view('murid.profile', [
        'user' => auth()->user(),
    ]);
}
    /**
     * Memperbarui informasi profil siswa.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'password_confirmation' => [
                'required_with:password',
            ],

            'alamat_kampung' => [
                'nullable',
                'string',
                'max:255',
            ],

            'alamat_rt' => [
                'nullable',
                'string',
                'max:10',
            ],

            'alamat_rw' => [
                'nullable',
                'string',
                'max:10',
            ],

            'alamat_desa' => [
                'nullable',
                'string',
                'max:255',
            ],

            'alamat_kecamatan' => [
                'nullable',
                'string',
                'max:255',
            ],

            'alamat_kabupaten' => [
                'nullable',
                'string',
                'max:255',
            ],

            'alamat_provinsi' => [
                'nullable',
                'string',
                'max:255',
            ],

            'alamat_kode_pos' => [
                'nullable',
                'string',
                'max:10',
            ],

        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',

            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',

            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password_confirmation.required_with' => 'Konfirmasi password wajib diisi.',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Memperbarui Informasi Dasar
        |--------------------------------------------------------------------------
        */

        $user->nama = $data['nama'];
        $user->email = $data['email'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Memperbarui Password Jika Diisi
        |--------------------------------------------------------------------------
        */

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        /*
        |--------------------------------------------------------------------------
        | Memperbarui Alamat
        |--------------------------------------------------------------------------
        */

        $user->alamat_kampung = $data['alamat_kampung'] ?? null;
        $user->alamat_rt = $data['alamat_rt'] ?? null;
        $user->alamat_rw = $data['alamat_rw'] ?? null;
        $user->alamat_desa = $data['alamat_desa'] ?? null;
        $user->alamat_kecamatan = $data['alamat_kecamatan'] ?? null;
        $user->alamat_kabupaten = $data['alamat_kabupaten'] ?? null;
        $user->alamat_provinsi = $data['alamat_provinsi'] ?? null;
        $user->alamat_kode_pos = $data['alamat_kode_pos'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Simpan Perubahan
        |--------------------------------------------------------------------------
        */

        $user->save();

        return redirect()
            ->route('murid.profile.edit')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}