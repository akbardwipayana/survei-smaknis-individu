<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jurusan;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        $jurusans = Jurusan::with('kelas')->orderBy('nama_jurusan')->get();

        return view('auth.register', compact('jurusans'));
    }

  
public function register(Request $request)
{
    $data = $request->validate([
        'nama' => 'required|string|max:100',
        'nis' => 'required|string|max:30|unique:users,nis',
        'email' => 'required|email|max:255|unique:users,email',
        'no_hp' => [
            'required',
            'string',
            'min:8',
            'max:25',
            'regex:/^[0-9+\-\s()]+$/',
        ],
        'jurusan_id' => 'required|exists:jurusans,id',
        'kelas_id' => [
            'required',
            Rule::exists('kelas', 'id')->where(
                fn ($query) => $query->where('jurusan_id', $request->jurusan_id)
            ),
        ],
        'password' => 'required|string|min:8|confirmed',
    ], [
        'nama.required' => 'Nama lengkap wajib diisi.',
        'nis.required' => 'NIS wajib diisi.',
        'nis.unique' => 'NIS sudah terdaftar.',
        'no_hp.required' => 'Nomor HP wajib diisi.',
        'no_hp.min' => 'Nomor HP minimal 8 karakter.',
        'no_hp.max' => 'Nomor HP maksimal 25 karakter.',
        'no_hp.regex' => 'Format nomor HP tidak valid.',
        'jurusan_id.required' => 'Silakan pilih jurusan.',
        'jurusan_id.exists' => 'Jurusan tidak ditemukan.',
        'kelas_id.required' => 'Silakan pilih kelas.',
        'kelas_id.exists' => 'Kelas tidak sesuai dengan jurusan.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    $kelas = Kelas::findOrFail($data['kelas_id']);

    User::create([
        'nama' => $data['nama'],
        'nis' => $data['nis'],
        'email' => strtolower(trim($data['email'])),
        'no_hp' => trim($data['no_hp']),
        'kelas' => $kelas->nama_kelas,
        'jurusan_id' => $data['jurusan_id'],
        'password' => $data['password'],
        'role' => 'murid',
    ]);

    return redirect()
        ->route('login')
        ->with('success', 'Registrasi berhasil! Silakan login menggunakan akun kamu.');
}

    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => 'required|string|max:100',
            'password' => 'required|string',
        ], [
            'identifier.required' => 'Nama lengkap atau NIS wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim($data['identifier']);
        $key = strtolower($identifier) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'identifier' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ])->onlyInput('identifier');
        }

        $users = User::where('nis', $identifier)
            ->orWhereRaw('LOWER(nama) = ?', [mb_strtolower($identifier)])
            ->limit(2)
            ->get();

        if ($users->count() !== 1) {
            RateLimiter::hit($key, 60);

            $message = $users->count() > 1
                ? 'Nama tersebut digunakan beberapa akun. Silakan login menggunakan NIS.'
                : 'Nama/NIS atau password salah.';

            return back()->withErrors([
                'identifier' => $message,
            ])->onlyInput('identifier');
        }

        $user = $users->first();

        if (! Auth::attempt([
            'nis' => $user->nis,
            'password' => $data['password'],
        ])) {
            RateLimiter::hit($key, 60);

            return back()->withErrors([
                'identifier' => 'Nama/NIS atau password salah.',
            ])->onlyInput('identifier');
        }

        $user = Auth::user();

        if (! in_array($user->role, ['admin', 'guru', 'murid'], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->withErrors([
                'identifier' => 'Akun tidak memiliki role yang valid. Hubungi administrator.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended('/admin');
        }

        if ($user->role === 'guru') {
            return redirect()->intended('/guru');
        }

        return redirect()->intended('/murid');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}