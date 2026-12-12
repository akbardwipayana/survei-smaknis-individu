<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN AKSES
    |--------------------------------------------------------------------------
    */

    private function periksaAkses()
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'guru'], true),
            403,
            'Kamu tidak memiliki akses.'
        );

        return $user;
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR KATEGORI YANG DIBERIKAN ADMIN KEPADA GURU
    |--------------------------------------------------------------------------
    */


/**
 * Guru hanya memiliki akses ke kategori Pembelajaran.
 */
private function kategoriGuru(): array
{
    return ['Pembelajaran'];
}


    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN AKSES KATEGORI
    |--------------------------------------------------------------------------
    */


/**
 * Pemeriksaan akses kategori survei.
 */
private function periksaKategoriGuru($user, $kategori)
{
    if ($user->role !== 'guru') {
        return;
    }

    abort_unless(
        $kategori === 'Pembelajaran',
        403,
        'Guru hanya memiliki akses untuk melihat dan mengelola hasil survei kategori Pembelajaran.'
    );
}
    /*
    |--------------------------------------------------------------------------
    | MEMBUAT QUERY REKAP DASAR
    |--------------------------------------------------------------------------
    */

    private function queryRekap($user)
    {
        $query = DB::table('responses')
            ->join(
                'users',
                'responses.user_id',
                '=',
                'users.id'
            )
            ->join(
                'surveys',
                'responses.survey_id',
                '=',
                'surveys.id'
            )
            ->where('users.role', 'murid')
            ->whereNull('users.deleted_at')
            ->whereNull('surveys.deleted_at');

        if ($user->role === 'guru') {
            $kategoriDiizinkan = $this->kategoriGuru();

            if (empty($kategoriDiizinkan)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn(
                    'surveys.kategori',
                    $kategoriDiizinkan
                );
            }
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | 1. HASIL SURVEI ADMIN DAN GURU
    |--------------------------------------------------------------------------
    */

    public function show(Survey $survey)
    {
        $user = $this->periksaAkses();

        $this->periksaKategoriGuru(
            $user,
            $survey->kategori
        );

        $responsSiswa = DB::table('responses')
            ->join(
                'users',
                'responses.user_id',
                '=',
                'users.id'
            )
            ->where('responses.survey_id', $survey->id)
            ->where('users.role', 'murid')
            ->whereNull('users.deleted_at')
            ->select('responses.id');

        $totalResponden = DB::table('responses')
            ->join(
                'users',
                'responses.user_id',
                '=',
                'users.id'
            )
            ->where('responses.survey_id', $survey->id)
            ->where('users.role', 'murid')
            ->whereNull('users.deleted_at')
            ->distinct()
            ->count('responses.user_id');

        $totalPertanyaan = DB::table('questions')
            ->where('survey_id', $survey->id)
            ->whereNull('archived_at')
            ->count();

        $totalJawaban = DB::table('answers')
            ->join(
                'questions',
                'answers.question_id',
                '=',
                'questions.id'
            )
            ->whereIn('answers.response_id', $responsSiswa)
            ->where('questions.survey_id', $survey->id)
            ->whereNull('questions.archived_at')
            ->count('answers.id');

        /*
         * Rekap pilihan ganda, Likert, dan ya/tidak.
         */

        $counts = DB::table('questions')
            ->join(
                'answers',
                'questions.id',
                '=',
                'answers.question_id'
            )
            ->leftJoin(
                'options',
                'answers.option_id',
                '=',
                'options.id'
            )
            ->where('questions.survey_id', $survey->id)
            ->whereNull('questions.archived_at')
            ->whereIn(
                'questions.type',
                ['pg', 'likert', 'yes_no']
            )
            ->whereIn('answers.response_id', $responsSiswa)
            ->select(
                'questions.id as question_id',
                'questions.teks as pertanyaan',
                'questions.type as tipe',
                'options.label as pilihan',
                DB::raw('COUNT(answers.id) as jumlah')
            )
            ->groupBy(
                'questions.id',
                'questions.teks',
                'questions.type',
                'options.id',
                'options.label'
            )
            ->get();

        $jumlahPerPertanyaan = $counts
            ->groupBy('question_id')
            ->map(fn ($items) => $items->sum('jumlah'));

        $counts = $counts->map(function ($item) use ($jumlahPerPertanyaan) {
            $total = $jumlahPerPertanyaan[$item->question_id] ?? 0;

            $item->total_jawaban = $total;

            $item->persentase = $total > 0
                ? round(($item->jumlah / $total) * 100, 2)
                : 0;

            return $item;
        });

        /*
         * Rata-rata Likert.
         */

        $avgLikert = DB::table('questions')
            ->join(
                'answers',
                'questions.id',
                '=',
                'answers.question_id'
            )
            ->join(
                'options',
                'answers.option_id',
                '=',
                'options.id'
            )
            ->where('questions.survey_id', $survey->id)
            ->whereNull('questions.archived_at')
            ->where('questions.type', 'likert')
            ->whereIn('answers.response_id', $responsSiswa)
            ->select(
                'questions.id as question_id',
                'questions.teks as pertanyaan',
                DB::raw('AVG(options.nilai) as rata_rata')
            )
            ->groupBy(
                'questions.id',
                'questions.teks'
            )
            ->get();

        /*
         * Jawaban esai dan teks.
         */

        $essays = DB::table('questions')
            ->join(
                'answers',
                'questions.id',
                '=',
                'answers.question_id'
            )
            ->where('questions.survey_id', $survey->id)
            ->whereNull('questions.archived_at')
            ->whereIn(
                'questions.type',
                ['short_text', 'essay', 'teks']
            )
            ->whereIn('answers.response_id', $responsSiswa)
            ->whereNotNull('answers.teks')
            ->where('answers.teks', '<>', '')
            ->select(
                'questions.id as question_id',
                'questions.teks as pertanyaan',
                'questions.type as tipe',
                'answers.teks as jawaban'
            )
            ->orderByDesc('answers.created_at')
            ->limit(100)
            ->get();

        /*
         * Statistik kategori.
         */

        $kategoriQuery = DB::table('surveys')
            ->leftJoin(
                'responses',
                'surveys.id',
                '=',
                'responses.survey_id'
            )
            ->leftJoin('users', function ($join) {
                $join->on(
                    'responses.user_id',
                    '=',
                    'users.id'
                )->where('users.role', 'murid')
                 ->whereNull('users.deleted_at');
            })
            ->whereNull('surveys.deleted_at');

        if ($user->role === 'guru') {
            $kategoriDiizinkan = $this->kategoriGuru();

            if (empty($kategoriDiizinkan)) {
                $kategoriQuery->whereRaw('1 = 0');
            } else {
                $kategoriQuery->whereIn(
                    'surveys.kategori',
                    $kategoriDiizinkan
                );
            }
        }

        $hasilKategori = $kategoriQuery
            ->select(
                'surveys.kategori',
                DB::raw('COUNT(DISTINCT surveys.id) as jumlah_survei'),
                DB::raw('COUNT(DISTINCT responses.id) as jumlah_pengisian'),
                DB::raw('COUNT(DISTINCT users.id) as jumlah_siswa')
            )
            ->groupBy('surveys.kategori')
            ->get();

        return view('results.show', compact(
            'survey',
            'totalResponden',
            'totalJawaban',
            'totalPertanyaan',
            'counts',
            'avgLikert',
            'essays',
            'hasilKategori'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 2. REKAP PENILAIAN SISWA
    |--------------------------------------------------------------------------
    */

    public function rekapSiswa(Request $request)
    {
        $user = $this->periksaAkses();

        $surveyTerpilih = null;

        /*
         * Daftar survei yang boleh ditampilkan.
         */

        $surveysQuery = Survey::query();

        if ($user->role === 'guru') {
            $kategoriDiizinkan = $this->kategoriGuru();

            if (empty($kategoriDiizinkan)) {
                $surveysQuery->whereRaw('1 = 0');
            } else {
                $surveysQuery->whereIn(
                    'kategori',
                    $kategoriDiizinkan
                );
            }
        }

        $surveys = $surveysQuery
            ->orderBy('judul')
            ->get();

        /*
         * Validasi filter survei.
         */

        if ($request->filled('survey_id')) {
            $request->validate([
                'survey_id' => ['required', 'integer', 'min:1'],
            ]);

            $surveyTerpilih = Survey::findOrFail(
                $request->integer('survey_id')
            );

            $this->periksaKategoriGuru(
                $user,
                $surveyTerpilih->kategori
            );
        }

        /*
         * Satu query dasar untuk statistik dan tabel.
         */

        $query = $this->queryRekap($user);

        if ($surveyTerpilih) {
            $query->where(
                'responses.survey_id',
                $surveyTerpilih->id
            );
        }

        /*
         * Statistik.
         */

        $totalResponden = (clone $query)
            ->distinct()
            ->count('responses.user_id');

        $totalPengisian = (clone $query)
            ->count('responses.id');

        $totalSurvei = (clone $query)
            ->distinct()
            ->count('responses.survey_id');

        /*
         * Daftar pengisian siswa.
         */

        $rekap = (clone $query)
            ->select(
                'responses.id',
                'responses.submitted_at',
                'users.nama as nama_siswa',
                'users.nis',
                'users.kelas',
                'surveys.judul as nama_survei',
                'surveys.kategori'
            )
            ->orderByDesc('responses.submitted_at')
            ->orderByDesc('responses.id')
            ->paginate(10)
            ->withQueryString();

        return view('guru.rekap-penilaian.index', compact(
            'rekap',
            'totalResponden',
            'totalPengisian',
            'totalSurvei',
            'surveyTerpilih',
            'surveys'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 3. DETAIL PENILAIAN SISWA
    |--------------------------------------------------------------------------
    */

    public function detailRekapSiswa($response)
    {
        $user = $this->periksaAkses();

        /*
         * Identitas siswa dan survei.
         */

        $data = DB::table('responses')
            ->join(
                'users',
                'responses.user_id',
                '=',
                'users.id'
            )
            ->join(
                'surveys',
                'responses.survey_id',
                '=',
                'surveys.id'
            )
            ->where('responses.id', $response)
            ->where('users.role', 'murid')
            ->whereNull('users.deleted_at')
            ->whereNull('surveys.deleted_at')
            ->select(
                'responses.id',
                'responses.id as response_id',
                'responses.submitted_at',
                'users.nama as nama_siswa',
                'users.nis',
                'users.kelas',
                'surveys.judul as nama_survei',
                'surveys.kategori'
            )
            ->first();

        abort_if(
            ! $data,
            404,
            'Data penilaian tidak ditemukan.'
        );

        $this->periksaKategoriGuru(
            $user,
            $data->kategori
        );

        /*
         * Jawaban hanya diambil dari survei respons tersebut.
         */

        $jawaban = DB::table('answers')
            ->join(
                'questions',
                'answers.question_id',
                '=',
                'questions.id'
            )
            ->leftJoin(
                'options',
                'answers.option_id',
                '=',
                'options.id'
            )
            ->leftJoin(
                'users as penilai',
                'answers.dinilai_oleh',
                '=',
                'penilai.id'
            )
            ->where('answers.response_id', $response)
            ->where('questions.survey_id', function ($query) use ($response) {
                $query->select('survey_id')
                    ->from('responses')
                    ->where('id', $response);
            })
            ->whereNull('questions.archived_at')
            ->select(
                'answers.id as answer_id',
                'questions.teks as pertanyaan',
                'questions.type as tipe',
                'questions.urutan',
                'answers.teks as jawaban_teks',
                'options.label as jawaban_pilihan',
                'answers.nilai_manual',
                'answers.catatan_penilaian',
                'answers.dinilai_pada',
                'penilai.nama as nama_penilai'
            )
            ->orderBy('questions.urutan')
            ->orderBy('answers.id')
            ->get();

        /*
         * Statistik penilaian.
         */

        $jawabanDinilai = $jawaban->whereNotNull('nilai_manual');

        $totalDinilai = $jawabanDinilai->count();

        $totalJawaban = $jawaban->count();

        $rataRataNilai = $totalDinilai > 0
            ? round($jawabanDinilai->avg('nilai_manual'), 2)
            : null;

        return view('guru.rekap-penilaian.detail', compact(
            'data',
            'jawaban',
            'totalDinilai',
            'totalJawaban',
            'rataRataNilai'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | 4. SIMPAN PENILAIAN MANUAL
    |--------------------------------------------------------------------------
    */

    public function simpanNilai(
        Request $request,
        $response,
        $answer
    ) {
        $user = $this->periksaAkses();

        $validated = $request->validate([
            'nilai_manual' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'catatan_penilaian' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'nilai_manual.required' => 'Nilai wajib diisi.',
            'nilai_manual.numeric' => 'Nilai harus berupa angka.',
            'nilai_manual.min' => 'Nilai minimal adalah 0.',
            'nilai_manual.max' => 'Nilai maksimal adalah 100.',
        ]);

        /*
         * Pastikan respons milik siswa dan surveinya tersedia.
         */

        $data = DB::table('responses')
            ->join(
                'users',
                'responses.user_id',
                '=',
                'users.id'
            )
            ->join(
                'surveys',
                'responses.survey_id',
                '=',
                'surveys.id'
            )
            ->where('responses.id', $response)
            ->where('users.role', 'murid')
            ->whereNull('users.deleted_at')
            ->whereNull('surveys.deleted_at')
            ->select(
                'surveys.id as survey_id',
                'surveys.kategori'
            )
            ->first();

        abort_if(
            ! $data,
            404,
            'Data respons tidak ditemukan.'
        );

        $this->periksaKategoriGuru(
            $user,
            $data->kategori
        );

        /*
         * Pastikan jawaban benar-benar milik respons
         * dan pertanyaannya berasal dari survei yang sama.
         */

        $jawaban = DB::table('answers')
            ->join(
                'questions',
                'answers.question_id',
                '=',
                'questions.id'
            )
            ->where('answers.id', $answer)
            ->where('answers.response_id', $response)
            ->where('questions.survey_id', $data->survey_id)
            ->whereNull('questions.archived_at')
            ->select('answers.id')
            ->first();

        abort_if(
            ! $jawaban,
            404,
            'Jawaban siswa tidak ditemukan.'
        );

        /*
         * Simpan atau perbarui nilai.
         */

        DB::table('answers')
            ->where('id', $answer)
            ->update([
                'nilai_manual' => $validated['nilai_manual'],
                'catatan_penilaian' => $validated['catatan_penilaian'] ?? null,
                'dinilai_oleh' => $user->id,
                'dinilai_pada' => now(),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route(
                $user->role . '.rekap-penilaian.detail',
                ['response' => $response]
            )
            ->with(
                'success',
                'Penilaian berhasil disimpan.'
            );
    }
}