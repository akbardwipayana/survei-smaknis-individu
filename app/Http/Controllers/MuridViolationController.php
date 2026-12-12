<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MuridViolationController extends Controller
{
    public function index()
    {
        $violations = Violation::with('survey')
            ->where('user_id', Auth::id())
            ->orderByDesc('terdeteksi_pada')
            ->paginate(10);

        $totalPelanggaran = Violation::where('user_id', Auth::id())
            ->count();

        $menunggu = Violation::where('user_id', Auth::id())
            ->where('status_penanganan', 'menunggu')
            ->count();

        $ditangani = Violation::where('user_id', Auth::id())
            ->whereIn('status_penanganan', ['ditangani', 'selesai'])
            ->count();

        return view('murid.pelanggaran.index', compact(
            'violations',
            'totalPelanggaran',
            'menunggu',
            'ditangani'
        ));
    }
}