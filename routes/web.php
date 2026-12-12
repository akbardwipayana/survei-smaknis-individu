<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\MuridSurveyController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\GuruProfileController;
use App\Http\Controllers\GuruProfileSettingController;
use App\Http\Controllers\SaranMasukanController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\KelasJurusanController;
use App\Http\Controllers\MuridProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Admin\ViolationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PasswordRecoveryController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE DAN AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }

    return view('landing');
});

Route::view('/bantuan', 'bantuan')->name('bantuan');

Route::get('/saran-sarana', [SaranMasukanController::class, 'create'])
    ->name('saran-sarana.create');

Route::post('/saran-sarana', [SaranMasukanController::class, 'store'])
    ->name('saran-sarana.store');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// PEMULIHAN PASSWORD

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordRecoveryController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordRecoveryController::class, 'store'])
        ->name('password.email');
});


Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');


/*
|--------------------------------------------------------------------------
| REDIRECT DASHBOARD BERDASARKAN ROLE
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    if ($role === 'admin') {
        return redirect('/admin');
    }

    if ($role === 'guru') {
        return redirect('/guru');
    }

    return redirect('/murid');
})->middleware('auth');


/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin', function () {

    $today = now()->toDateString();

    $totalSiswa = \App\Models\User::where('role', 'murid')->count();
    $totalGuru = \App\Models\User::where('role', 'guru')->count();

    $totalSurveys = \App\Models\Survey::count();

    $activeSurveys = \App\Models\Survey::where('status', 'aktif')
        ->where(function ($query) use ($today) {
            $query->whereNull('tanggal_selesai')
                ->orWhereDate('tanggal_selesai', '>=', $today);
        })
        ->count();

    $inactiveSurveys = \App\Models\Survey::where('status', 'nonaktif')->count();

    $finishedSurveys = \App\Models\Survey::where('status', 'selesai')
        ->orWhere(function ($query) use ($today) {
            $query->where('status', 'aktif')
                ->whereNotNull('tanggal_selesai')
                ->whereDate('tanggal_selesai', '<', $today);
        })
        ->count();

    $siswaMengisi = \App\Models\User::where('role', 'murid')
        ->whereHas('responses')
        ->count();

    $siswaBelumMengisi = max(0, $totalSiswa - $siswaMengisi);

    $persentasePartisipasi = $totalSiswa > 0
        ? round(($siswaMengisi / $totalSiswa) * 100, 1)
        : 0;

    $totalPengisian = \App\Models\Response::whereHas('user', function ($query) {
        $query->where('role', 'murid');
    })->count();

    $totalResponden = \App\Models\Response::whereHas('user', function ($query) {
        $query->where('role', 'murid');
    })->distinct()->count('user_id');

    // STATISTIK SARAN DAN SARANA
    $totalMasukan = \App\Models\SaranMasukan::count();

    $masukanBelumDibaca = \App\Models\SaranMasukan::where(
        'status',
        'belum_dibaca'
    )->count();

    $monitoringSurvei = \App\Models\Survey::query()
        ->select('id', 'judul', 'kategori', 'status', 'tanggal_mulai', 'tanggal_selesai')
        ->selectSub(function ($query) {
            $query->from('responses')
                ->join('users', 'responses.user_id', '=', 'users.id')
                ->whereColumn('responses.survey_id', 'surveys.id')
                ->where('users.role', 'murid')
                ->selectRaw('COUNT(DISTINCT responses.user_id)');
        }, 'jumlah_pengisi')
        ->orderByDesc('id')
        ->get();

    $questions = DB::table('questions')
        ->join('surveys', 'questions.survey_id', '=', 'surveys.id')
        ->select(
            'questions.id',
            'questions.teks',
            'questions.type',
            'questions.urutan',
            'surveys.judul as judul_survei'
        )
        ->orderBy('surveys.id')
        ->orderBy('questions.urutan')
        ->get();

    $grafikPertanyaan = [];

    foreach ($questions as $question) {

        $baseQuery = DB::table('answers')
            ->join('responses', 'answers.response_id', '=', 'responses.id')
            ->join('users', 'responses.user_id', '=', 'users.id')
            ->where('answers.question_id', $question->id)
            ->where('users.role', 'murid');

        $totalJawaban = (clone $baseQuery)->count('answers.id');

        $pilihan = [];
        $jawabanTeks = [];

        if (in_array($question->type, ['pg', 'likert', 'yes_no'])) {

            $pilihan = (clone $baseQuery)
                ->join('options', 'answers.option_id', '=', 'options.id')
                ->select(
                    'options.label',
                    'options.nilai',
                    DB::raw('COUNT(answers.id) as jumlah')
                )
                ->groupBy('options.id', 'options.label', 'options.nilai')
                ->orderBy('options.nilai')
                ->get()
                ->map(function ($item) use ($totalJawaban) {
                    return [
                        'label' => $item->label ?? 'Pilihan tidak tersedia',
                        'nilai' => $item->nilai,
                        'jumlah' => (int) $item->jumlah,
                        'persentase' => $totalJawaban > 0
                            ? round(($item->jumlah / $totalJawaban) * 100, 1)
                            : 0,
                    ];
                })
                ->values()
                ->all();

        } else {

            $jawabanTeks = (clone $baseQuery)
                ->whereNotNull('answers.teks')
                ->where('answers.teks', '!=', '')
                ->orderByDesc('responses.submitted_at')
                ->limit(100)
                ->pluck('answers.teks')
                ->values()
                ->all();
        }

        $grafikPertanyaan[] = [
            'id' => $question->id,
            'pertanyaan' => $question->teks,
            'jenis' => $question->type,
            'survei' => $question->judul_survei,
            'total' => $totalJawaban,
            'pilihan' => $pilihan,
            'jawaban_teks' => $jawabanTeks,
        ];
    }

    return view('admin', compact(
        'totalSiswa',
        'totalGuru',
        'totalSurveys',
        'activeSurveys',
        'inactiveSurveys',
        'finishedSurveys',
        'totalResponden',
        'totalPengisian',
        'siswaMengisi',
        'siswaBelumMengisi',
        'persentasePartisipasi',
        'monitoringSurvei',
        'grafikPertanyaan',
        'totalMasukan',
        'masukanBelumDibaca'
    ));

})->middleware(['auth', 'role:admin']);


/*
|--------------------------------------------------------------------------
| STATISTIK ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/statistik', function () {

    $jawabanPilihan = DB::table('surveys')
        ->join('questions', 'surveys.id', '=', 'questions.survey_id')
        ->join('answers', 'questions.id', '=', 'answers.question_id')
        ->join('responses', 'answers.response_id', '=', 'responses.id')
        ->join('users', 'responses.user_id', '=', 'users.id')
        ->join('options', 'answers.option_id', '=', 'options.id')
        ->where('users.role', 'murid')
        ->whereIn('questions.type', ['pg', 'likert', 'yes_no'])
        ->select(
            'surveys.judul as nama_survei',
            'questions.id as question_id',
            'questions.teks as pertanyaan',
            'options.label as pilihan',
            DB::raw('COUNT(answers.id) as jumlah')
        )
        ->groupBy(
            'surveys.judul',
            'questions.id',
            'questions.teks',
            'options.id',
            'options.label'
        )
        ->orderBy('surveys.judul')
        ->orderBy('questions.id')
        ->get();

    $totalPerPertanyaan = $jawabanPilihan
        ->groupBy('question_id')
        ->map(fn ($items) => $items->sum('jumlah'));

    $persentaseJawaban = $jawabanPilihan->map(function ($item) use ($totalPerPertanyaan) {
        $total = $totalPerPertanyaan[$item->question_id] ?? 0;

        $item->persentase = $total > 0
            ? round(($item->jumlah / $total) * 100, 2)
            : 0;

        return $item;
    });

    $grafikBatang = DB::table('surveys')
        ->leftJoin('responses', 'surveys.id', '=', 'responses.survey_id')
        ->leftJoin('users', function ($join) {
            $join->on('responses.user_id', '=', 'users.id')
                ->where('users.role', '=', 'murid');
        })
        ->select(
            'surveys.id',
            'surveys.judul as label',
            DB::raw('COUNT(DISTINCT users.id) as jumlah')
        )
        ->groupBy('surveys.id', 'surveys.judul')
        ->orderBy('surveys.id')
        ->get()
        ->values();

    $grafikLingkaran = DB::table('surveys')
        ->leftJoin('responses', 'surveys.id', '=', 'responses.survey_id')
        ->leftJoin('users', function ($join) {
            $join->on('responses.user_id', '=', 'users.id')
                ->where('users.role', '=', 'murid');
        })
        ->select(
            'surveys.id',
            'surveys.judul',
            DB::raw('COUNT(DISTINCT users.id) as jumlah')
        )
        ->groupBy('surveys.id', 'surveys.judul')
        ->orderBy('surveys.id')
        ->get();

    $nilaiRataRata = DB::table('surveys')
        ->join('questions', 'surveys.id', '=', 'questions.survey_id')
        ->join('answers', 'questions.id', '=', 'answers.question_id')
        ->join('responses', 'answers.response_id', '=', 'responses.id')
        ->join('users', 'responses.user_id', '=', 'users.id')
        ->join('options', 'answers.option_id', '=', 'options.id')
        ->where('users.role', 'murid')
        ->where('questions.type', 'likert')
        ->whereNotNull('options.nilai')
        ->select(
            'surveys.judul as nama_survei',
            'questions.teks as pertanyaan',
            DB::raw('ROUND(AVG(options.nilai), 2) as rata_rata')
        )
        ->groupBy('surveys.judul', 'questions.id', 'questions.teks')
        ->orderBy('surveys.judul')
        ->orderBy('questions.id')
        ->get();

    return view('admin.statistik', compact(
        'grafikBatang',
        'grafikLingkaran',
        'persentaseJawaban',
        'nilaiRataRata'
    ));

})->middleware(['auth', 'role:admin'])->name('admin.statistik');


/*
|--------------------------------------------------------------------------
| DASHBOARD GURU
|--------------------------------------------------------------------------
*/

Route::get('/guru', function () {

    $today = now()->toDateString();

    $query = \App\Models\Survey::where('kategori', 'Pembelajaran');

    $totalSurveys = (clone $query)->count();

    $activeSurveys = (clone $query)
        ->where('status', 'aktif')
        ->where(function ($q) use ($today) {
            $q->whereNull('tanggal_mulai')
                ->orWhereDate('tanggal_mulai', '<=', $today);
        })
        ->where(function ($q) use ($today) {
            $q->whereNull('tanggal_selesai')
                ->orWhereDate('tanggal_selesai', '>=', $today);
        })
        ->count();

    $inactiveSurveys = max(0, $totalSurveys - $activeSurveys);

    $totalPengisian = DB::table('responses')
        ->join('surveys', 'responses.survey_id', '=', 'surveys.id')
        ->join('users', 'responses.user_id', '=', 'users.id')
        ->where('surveys.kategori', 'Pembelajaran')
        ->where('users.role', 'murid')
        ->count('responses.id');

    $totalResponden = DB::table('responses')
        ->join('surveys', 'responses.survey_id', '=', 'surveys.id')
        ->join('users', 'responses.user_id', '=', 'users.id')
        ->where('surveys.kategori', 'Pembelajaran')
        ->where('users.role', 'murid')
        ->distinct()
        ->count('responses.user_id');

    return view('guru', compact(
        'totalSurveys',
        'activeSurveys',
        'inactiveSurveys',
        'totalPengisian',
        'totalResponden'
    ));

})->middleware(['auth', 'role:guru']);



/*
|--------------------------------------------------------------------------
| DASHBOARD MURID
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:murid'])->group(function () {

    Route::get('/murid', function () {

        $userId = Auth::id();
        $today = now()->toDateString();

        // SURVEI TERSEDIA
        $surveiTersedia = \App\Models\Survey::query()
            ->where('status', 'aktif')
            ->where(function ($query) use ($today) {
                $query->whereNull('tanggal_mulai')
                    ->orWhereDate('tanggal_mulai', '<=', $today);
            })
            ->where(function ($query) use ($today) {
                $query->whereNull('tanggal_selesai')
                    ->orWhereDate('tanggal_selesai', '>=', $today);
            })
            ->whereHas('questions', function ($query) {
                $query->whereNull('archived_at');
            })
            ->whereDoesntHave('responses', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->count();

        // SURVEI YANG SUDAH DISELESAIKAN
        $surveiSelesai = \App\Models\Response::query()
            ->where('user_id', $userId)
            ->distinct('survey_id')
            ->count('survey_id');

        // TOTAL RIWAYAT PENGISIAN
        $totalRiwayat = \App\Models\Response::query()
            ->where('user_id', $userId)
            ->count();

        return view('murid', compact(
            'surveiTersedia',
            'surveiSelesai',
            'totalRiwayat'
        ));

    })->name('murid.dashboard');

    // PELANGGARAN SISWA
    Route::get('/murid/pelanggaran', [
        \App\Http\Controllers\MuridViolationController::class,
        'index'
    ])->name('murid.pelanggaran.index');


    // NOTIFIKASI SISWA

    // Tandai satu notifikasi sebagai sudah dibaca
    Route::get('/murid/notifikasi/{notification}', function ($notification) {

        $item = Auth::user()
            ->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $item->markAsRead();

        $data = $item->data;

        // Arahkan ke survei jika ID survei tersedia
        if (!empty($data['survey_id'])) {
            return redirect()->route('murid.surveys.show', [
                'survey' => $data['survey_id']
            ]);
        }

        return redirect()->route('murid.dashboard');

    })->name('murid.notifikasi.read');

    // Tandai semua notifikasi sebagai sudah dibaca
    Route::post('/murid/notifikasi/baca-semua', function () {

        Auth::user()
            ->unreadNotifications()
            ->update(['read_at' => now('Asia/Jakarta')]);

        return back()->with('success', 'Semua notifikasi berhasil dibaca.');

    })->name('murid.notifikasi.read-all');


});



/*
|--------------------------------------------------------------------------
| PENGELOLAAN SURVEI ADMIN DAN GURU
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,guru'])->group(function () {

    // DAFTAR SURVEI
    Route::get('/surveys', [SurveyController::class, 'index'])
        ->name('surveys.index');

    // TAMBAH, EDIT, SIMPAN, DAN HAPUS SURVEI
    Route::resource('surveys', SurveyController::class)
        ->except(['show', 'index']);

    // AKTIFKAN DAN NONAKTIFKAN SURVEI
    Route::patch('surveys/{survey}/publish', [
        SurveyController::class,
        'publish'
    ])->name('surveys.publish');

    // ARSIP PERTANYAAN
    Route::patch(
        'surveys/{survey}/questions/{question}/archive',
        [QuestionController::class, 'archive']
    )->name('surveys.questions.archive');

    // PULIHKAN PERTANYAAN
    Route::patch(
        'surveys/{survey}/questions/{question}/restore',
        [QuestionController::class, 'restore']
    )->name('surveys.questions.restore');

    // KELOLA PERTANYAAN
    Route::resource('surveys.questions', QuestionController::class)
        ->except(['show']);

    // KELOLA PILIHAN JAWABAN
    Route::resource('questions.options', OptionController::class)
        ->except(['show']);
});


/*
|--------------------------------------------------------------------------
| FITUR KHUSUS ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    // PEMULIHAN DATA SURVEI
    Route::get('/surveys/trash', [SurveyController::class, 'trash'])
        ->name('surveys.trash');

    // PULIHKAN SURVEI
    Route::patch('/surveys/{id}/restore', [
        SurveyController::class,
        'restore'
    ])->whereNumber('id')
      ->name('surveys.restore');

    // HAPUS PERMANEN SURVEI
    Route::delete('/surveys/{id}/force-delete', [
        SurveyController::class,
        'forceDelete'
    ])->whereNumber('id')
      ->name('surveys.force-delete');

    // PERMINTAAN PEMULIHAN KATA SANDI
    Route::get('/admin/password-recovery', [
        PasswordRecoveryController::class,
        'index'
    ])->name('admin.password-recovery.index');

    Route::patch('/admin/password-recovery/{passwordRecoveryRequest}/approve', [
        PasswordRecoveryController::class,
        'approve'
    ])->name('admin.password-recovery.approve');

    Route::patch('/admin/password-recovery/{passwordRecoveryRequest}/reject', [
        PasswordRecoveryController::class,
        'reject'
    ])->name('admin.password-recovery.reject');
});


/*
|--------------------------------------------------------------------------
| MANAJEMEN ADMIN
|--------------------------------------------------------------------------
| Semua route di bagian ini menggunakan awalan URL /admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        // MANAJEMEN PENGGUNA
        Route::get('/users', [UserController::class, 'index'])
            ->name('admin.users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('admin.users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('admin.users.store');

        Route::patch('/users/{id}/restore', [UserController::class, 'restore'])
            ->whereNumber('id')
            ->name('admin.users.restore');

        Route::delete('/users/{id}/force-delete', [UserController::class, 'forceDelete'])
            ->whereNumber('id')
            ->name('admin.users.force-delete');

        // HAPUS MASSAL GURU DAN MURID
        Route::delete('/users/bulk-delete', [UserController::class, 'bulkDestroy'])
            ->name('admin.users.bulk-destroy');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->whereNumber('user')
            ->name('admin.users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->whereNumber('user')
            ->name('admin.users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->whereNumber('user')
            ->name('admin.users.destroy');

        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
            ->whereNumber('user')
            ->name('admin.users.reset-password');


        // SARAN DAN SARANA
        Route::get('/saran-sarana', [SaranMasukanController::class, 'index'])
            ->name('admin.saran-sarana.index');

        Route::get('/saran-sarana/{saranMasukan}', [SaranMasukanController::class, 'show'])
            ->name('admin.saran-sarana.show');

        Route::patch('/saran-sarana/{saranMasukan}/status', [SaranMasukanController::class, 'updateStatus'])
            ->name('admin.saran-sarana.status');

        Route::delete('/saran-sarana/{saranMasukan}', [SaranMasukanController::class, 'destroy'])
            ->name('admin.saran-sarana.destroy');


        // ACTIVITY LOG
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('admin.activity-logs.index');

        Route::delete('/activity-logs/clear-old', [ActivityLogController::class, 'clearOld'])
            ->name('admin.activity-logs.clear-old');

        Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])
            ->name('admin.activity-logs.show');


       // MONITORING - TERINTEGRASI DENGAN HALAMAN LAPORAN
Route::get('/monitoring', function () {
    return redirect()->route('admin.reports.index', [
        'tab' => 'monitoring'
    ]);
})->name('admin.monitoring.index');

Route::get('/monitoring/export', function (\Illuminate\Http\Request $request) {
    return redirect()->route('admin.reports.export', array_merge(
        $request->query(),
        ['tab' => 'monitoring']
    ));
})->name('admin.monitoring.export');

Route::get('/monitoring/pdf', function (\Illuminate\Http\Request $request) {
    return redirect()->route('admin.reports.pdf', array_merge(
        $request->query(),
        ['tab' => 'monitoring']
    ));
})->name('admin.monitoring.pdf');

        // PELANGGARAN SISWA
Route::get('/pelanggaran', [ViolationController::class, 'index'])
    ->name('admin.pelanggaran.index');

Route::patch('/pelanggaran/{violation}', [ViolationController::class, 'update'])
    ->name('admin.pelanggaran.update');


        // PROFIL ADMIN
        Route::get('/profile', function () {
            return view('admin.profile');
        })->name('admin.profile');

        Route::get('/profile/pengaturan', [
            \App\Http\Controllers\AdminProfileSettingController::class,
            'index'
        ])->name('admin.profile.setting');

        Route::put('/profile/pengaturan', [
            \App\Http\Controllers\AdminProfileSettingController::class,
            'update'
        ])->name('admin.profile.setting.update');


        // MANAJEMEN KATEGORI SURVEI
        Route::get('/kategori-survei', [CategoryController::class, 'index'])
            ->name('admin.kategori-survei');

        Route::post('/kategori-survei', [CategoryController::class, 'store'])
            ->name('admin.kategori-survei.store');

        // PENGATURAN KATEGORI GURU
Route::post('/kategori-survei/{category}/guru', [CategoryController::class, 'addToGuru'])
    ->name('admin.kategori-survei.add-guru');

Route::delete('/kategori-survei/{category}/guru', [CategoryController::class, 'removeFromGuru'])
    ->name('admin.kategori-survei.remove-guru');

        Route::delete('/kategori-survei/{category}', [CategoryController::class, 'destroy'])
            ->name('admin.kategori-survei.destroy');

        Route::patch('/kategori-survei/{category}/toggle', [CategoryController::class, 'toggleStatus'])
            ->name('admin.kategori-survei.toggle');

        // PEMULIHAN KATEGORI MELALUI HALAMAN PEMULIHAN DATA
        Route::patch('/kategori-survei/{id}/restore', [CategoryController::class, 'restore'])
            ->whereNumber('id')
            ->name('admin.kategori-survei.restore');

        Route::delete('/kategori-survei/{id}/force-delete', [CategoryController::class, 'forceDelete'])
            ->whereNumber('id')
            ->name('admin.kategori-survei.force-delete');


        // MANAJEMEN KELAS DAN JURUSAN
        Route::get('/kelas-jurusan', [KelasJurusanController::class, 'index'])
            ->name('admin.kelas-jurusan');

        Route::post('/kelas-jurusan/jurusan', [KelasJurusanController::class, 'storeJurusan'])
            ->name('admin.kelas-jurusan.store-jurusan');

        Route::put('/kelas-jurusan/jurusan/{jurusan}', [KelasJurusanController::class, 'updateJurusan'])
            ->name('admin.kelas-jurusan.update-jurusan');

        Route::delete('/kelas-jurusan/jurusan/{jurusan}', [KelasJurusanController::class, 'destroyJurusan'])
            ->name('admin.kelas-jurusan.destroy-jurusan');

        Route::post('/kelas-jurusan/kelas', [KelasJurusanController::class, 'storeKelas'])
            ->name('admin.kelas-jurusan.store-kelas');

        Route::put('/kelas-jurusan/kelas/{kelas}', [KelasJurusanController::class, 'updateKelas'])
            ->name('admin.kelas-jurusan.update-kelas');

        Route::delete('/kelas-jurusan/kelas/{kelas}', [KelasJurusanController::class, 'destroyKelas'])
            ->name('admin.kelas-jurusan.destroy-kelas');
    });



/*
|--------------------------------------------------------------------------
| SURVEI MURID
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:murid'])
    ->prefix('murid/surveys')
    ->name('murid.surveys.')
    ->group(function () {

        // SURVEI TERSEDIA
        Route::get('/', [MuridSurveyController::class, 'index'])
            ->name('index');

        // SURVEI SELESAI
        Route::get('/completed', [MuridSurveyController::class, 'completed'])
            ->name('completed');

        // RIWAYAT SURVEI
        Route::get('/history', [MuridSurveyController::class, 'history'])
            ->name('history');
        
        // DETAIL RIWAYAT SURVEI
Route::get('/history/{response}', [MuridSurveyController::class, 'historyDetail'])
    ->whereNumber('response')
    ->name('history.show');

        // DETAIL / FORM PENGISIAN SURVEI
        Route::get('/{survey}', [MuridSurveyController::class, 'show'])
            ->whereNumber('survey')
            ->name('show');

        // SIMPAN JAWABAN SURVEI
        Route::post('/{survey}', [MuridSurveyController::class, 'store'])
            ->whereNumber('survey')
            ->name('store');

    });


/*
|--------------------------------------------------------------------------
| PROFIL SISWA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:murid'])->group(function () {

    Route::get('/murid/profil', [MuridProfileController::class, 'edit'])
        ->name('murid.profile.edit');

    Route::put('/murid/profil', [MuridProfileController::class, 'update'])
        ->name('murid.profile.update');
});


/*
|--------------------------------------------------------------------------
| HASIL SURVEI ADMIN DAN GURU
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,guru'])->group(function () {

    Route::get('/surveys/{survey}/results', [ResultController::class, 'show'])
        ->name('surveys.results');
});


/*
|--------------------------------------------------------------------------
| LAPORAN DAN RESPONDEN ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])
            ->name('admin.reports.pdf');

        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('admin.reports.export');

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('admin.reports.index');

        Route::get('/respondents', function () {
    return redirect()->route('admin.reports.index', [
        'tab' => 'responden'
    ]);
})->name('admin.respondents.index');

        Route::get('/respondents/{response}', [ResponseController::class, 'show'])
            ->name('admin.respondents.show');
    });


/*
|--------------------------------------------------------------------------
| STATISTIK GURU
|--------------------------------------------------------------------------
*/

Route::get('/guru/statistik', [
    \App\Http\Controllers\GuruStatisticController::class,
    'index'
])->middleware(['auth', 'role:guru'])->name('guru.statistik');


/*
|--------------------------------------------------------------------------
| REKAP PENILAIAN SISWA ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/rekap-penilaian', [ResultController::class, 'rekapSiswa'])
            ->name('rekap-penilaian.index');

        Route::get('/rekap-penilaian/{response}', [ResultController::class, 'detailRekapSiswa'])
            ->whereNumber('response')
            ->name('rekap-penilaian.detail');

                Route::post('/rekap-penilaian/{response}/jawaban/{answer}', [
            ResultController::class,
            'simpanNilai'
        ])->whereNumber('response')
          ->whereNumber('answer')
          ->name('rekap-penilaian.nilai');
    });

/*
|--------------------------------------------------------------------------
| REKAP PENILAIAN SISWA KHUSUS GURU
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/rekap-penilaian', [ResultController::class, 'rekapSiswa'])
            ->name('rekap-penilaian.index');

        Route::get('/rekap-penilaian/{response}', [ResultController::class, 'detailRekapSiswa'])
            ->whereNumber('response')
            ->name('rekap-penilaian.detail');

                Route::post('/rekap-penilaian/{response}/jawaban/{answer}', [
            ResultController::class,
            'simpanNilai'
        ])->whereNumber('response')
          ->whereNumber('answer')
          ->name('rekap-penilaian.nilai');
    });


/*
|--------------------------------------------------------------------------
| PROFIL DAN PENGATURAN PROFIL GURU
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/profile', [GuruProfileController::class, 'index'])
            ->name('profile');

        Route::get('/profile/pengaturan', [GuruProfileSettingController::class, 'index'])
            ->name('profile.setting');

        Route::put('/profile/pengaturan', [GuruProfileSettingController::class, 'update'])
            ->name('profile.setting.update');
    });


/*
|--------------------------------------------------------------------------
| PENGATURAN PROFIL MURID
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:murid'])
    ->prefix('murid')
    ->name('murid.')
    ->group(function () {

        Route::get('/profile/pengaturan', [
            \App\Http\Controllers\MuridProfileSettingController::class,
            'index'
        ])->name('profile.setting');

        Route::put('/profile/pengaturan', [
            \App\Http\Controllers\MuridProfileSettingController::class,
            'update'
        ])->name('profile.setting.update');

    });
