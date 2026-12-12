<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PasswordRecoveryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PasswordRecoveryController extends Controller
{
    /**
     * Menampilkan formulir permintaan pemulihan.
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Menyimpan permintaan pemulihan dari pengguna.
     */
    
public function store(Request $request)
{
    $validated = $request->validate([
        'email' => ['required', 'email', 'max:255'],
        'no_hp' => ['required', 'string', 'min:8', 'max:25'],
        'alasan' => ['required', 'string', 'min:5', 'max:1000'],
    ], [
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'no_hp.required' => 'Nomor HP wajib diisi.',
        'no_hp.min' => 'Nomor HP minimal 8 karakter.',
        'no_hp.max' => 'Nomor HP maksimal 25 karakter.',
        'alasan.required' => 'Alasan permintaan wajib diisi.',
        'alasan.min' => 'Alasan minimal 5 karakter.',
        'alasan.max' => 'Alasan maksimal 1000 karakter.',
    ]);

    $user = User::where('email', $validated['email'])->first();

    if (!$user) {
        throw ValidationException::withMessages([
            'email' => 'Email atau nomor HP tidak cocok dengan data akun SMAKNIS.',
        ]);
    }

    // Samakan format nomor agar 08xxx dan +628xxx bisa dibandingkan.
    $normalizePhone = function ($phone) {
        $phone = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        return $phone;
    };

    $nomorAkun = $normalizePhone($user->no_hp);
    $nomorInput = $normalizePhone($validated['no_hp']);

    if (!$nomorAkun || $nomorAkun !== $nomorInput) {
        throw ValidationException::withMessages([
            'no_hp' => 'Nomor HP tidak cocok dengan nomor yang terdaftar pada akun.',
        ]);
    }

    $pendingRequest = PasswordRecoveryRequest::where('user_id', $user->id)
        ->where('status', 'menunggu')
        ->exists();

    if ($pendingRequest) {
        return back()
            ->withInput()
            ->withErrors([
                'email' => 'Permintaan pemulihan akun ini masih menunggu pemeriksaan Admin.',
            ]);
    }

    PasswordRecoveryRequest::create([
        'user_id' => $user->id,
        'nama' => $user->nama,
        'nis' => $user->nis,
        'email' => $user->email,
        'no_hp' => $user->no_hp,
        'role' => $user->role,
        'alasan' => $validated['alasan'],
        'status' => 'menunggu',
    ]);

    return redirect()
        ->route('password.request')
        ->with('success', 'Permintaan berhasil dikirim. Silakan menunggu pemeriksaan Admin SMAKNIS.');
}


    /**
     * Menampilkan seluruh permintaan kepada Admin.
     */
    public function index()
{
    $requests = PasswordRecoveryRequest::with(['user', 'admin'])
        ->latest()
        ->paginate(10);

    $totalPermintaan = PasswordRecoveryRequest::count();
    $menunggu = PasswordRecoveryRequest::where('status', 'menunggu')->count();
    $disetujui = PasswordRecoveryRequest::where('status', 'disetujui')->count();
    $ditolak = PasswordRecoveryRequest::where('status', 'ditolak')->count();

    return view('admin.password-recovery.index', compact(
        'requests',
        'totalPermintaan',
        'menunggu',
        'disetujui',
        'ditolak'
    ));
}

    /**
     * Admin menyetujui permintaan dan menetapkan password baru.
     */
    public function approve(Request $request, PasswordRecoveryRequest $passwordRecoveryRequest)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        DB::transaction(function () use ($passwordRecoveryRequest, $validated, $request) {
            $recovery = PasswordRecoveryRequest::whereKey($passwordRecoveryRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($recovery->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'password' => 'Permintaan ini sudah pernah diproses.',
                ]);
            }

            $user = User::find($recovery->user_id);

            if (!$user) {
                throw ValidationException::withMessages([
                    'password' => 'Akun pengguna tidak ditemukan. Permintaan tidak dapat diproses.',
                ]);
            }

            // Password akan di-hash oleh casts pada model User.
            $user->password = $validated['password'];
            $user->save();

            $recovery->update([
                'status' => 'disetujui',
                'processed_by' => $request->user()->id,
                'processed_at' => now(),
                'catatan_admin' => 'Kata sandi baru telah ditetapkan oleh Admin.',
            ]);
        });

        return back()->with('success', 'Permintaan disetujui dan kata sandi pengguna berhasil diubah.');
    }

    /**
     * Admin menolak permintaan.
     */
    public function reject(Request $request, PasswordRecoveryRequest $passwordRecoveryRequest)
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
            'catatan_admin.min' => 'Alasan penolakan minimal 3 karakter.',
        ]);

        if ($passwordRecoveryRequest->status !== 'menunggu') {
            return back()->with('error', 'Permintaan ini sudah pernah diproses.');
        }

        $passwordRecoveryRequest->update([
            'status' => 'ditolak',
            'processed_by' => $request->user()->id,
            'processed_at' => now(),
            'catatan_admin' => $validated['catatan_admin'],
        ]);

        return back()->with('success', 'Permintaan pemulihan berhasil ditolak.');
    }
}