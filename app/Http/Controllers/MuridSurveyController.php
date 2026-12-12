<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Response;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Carbon\Carbon;

class MuridSurveyController extends Controller
{
    /**
     * Memeriksa apakah survei sedang bisa diisi.
     */
    private function surveyCanBeFilled(Survey $survey): bool
    {
        if ($survey->status !== 'aktif') {
            return false;
        }

        $today = Carbon::today();

        if (
            $survey->tanggal_mulai &&
            $today->lt(Carbon::parse($survey->tanggal_mulai)->startOfDay())
        ) {
            return false;
        }

        if (
            $survey->tanggal_selesai &&
            $today->gt(Carbon::parse($survey->tanggal_selesai)->startOfDay())
        ) {
            return false;
        }

        return true;
    }

    /**
     * Memeriksa jenis pertanyaan pilihan.
     */
    private function isOptionQuestion(string $type): bool
    {
        return in_array($type, [
            'pg',
            'likert',
            'yes_no',
        ], true);
    }

    /**
     * Mengambil pertanyaan dan pilihan jawaban survei.
     */
    private function getSurveyWithQuestions(Survey $survey): Survey
    {
        return $survey->load([
            'questions' => function ($query) {
                $query->whereNull('archived_at')
                    ->orderBy('urutan')
                    ->with('options');
            }
        ]);
    }

    /**
     * Memastikan survei memiliki pertanyaan yang valid.
     */
    private function validateSurveyQuestions(Survey $survey): void
    {
        if ($survey->questions->isEmpty()) {
            abort(403, 'Survei belum memiliki pertanyaan aktif.');
        }

        foreach ($survey->questions as $question) {

            if (
                $this->isOptionQuestion($question->type) &&
                $question->options->isEmpty()
            ) {
                abort(
                    403,
                    'Ada pertanyaan yang belum memiliki pilihan jawaban. Hubungi Admin.'
                );
            }

            if (!in_array($question->type, [
                'pg',
                'likert',
                'yes_no',
                'short_text',
                'essay',
            ], true)) {
                abort(403, 'Jenis pertanyaan tidak dikenali.');
            }
        }
    }

    /**
     * STEP 1:
     * SURVEI TERSEDIA
     *
     * Hanya menampilkan survei aktif,
     * dalam periode pengisian,
     * dan belum pernah diisi siswa.
     */
    public function index()
    {
        $today = Carbon::today();
        $userId = auth()->id();

        $surveys = Survey::query()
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

            ->whereNotIn('id', function ($query) use ($userId) {
                $query->select('survey_id')
                    ->from('responses')
                    ->where('user_id', $userId);
            })

            ->latest()
            ->paginate(9);

        $mode = 'tersedia';

        return view('murid.surveys.index', compact(
            'surveys',
            'mode'
        ));
    }

    /**
     * STEP 2:
     * SURVEI SELESAI
     *
     * Menampilkan survei yang sudah diisi
     * oleh siswa yang sedang login.
     */
    public function completed()
    {
        $userId = auth()->id();

        $surveys = Survey::query()
            ->whereIn('id', function ($query) use ($userId) {
                $query->select('survey_id')
                    ->from('responses')
                    ->where('user_id', $userId);
            })
            ->latest()
            ->paginate(9);

        $mode = 'selesai';

        return view('murid.surveys.index', compact(
            'surveys',
            'mode'
        ));
    }

    /**
     * STEP 3:
     * DETAIL DAN HALAMAN PENGISIAN SURVEI.
     */
    public function show(Survey $survey)
    {
        if (!$this->surveyCanBeFilled($survey)) {
            abort(403, 'Survei belum tersedia atau sudah ditutup.');
        }

        $sudahMengisi = Response::query()
            ->where('survey_id', $survey->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($sudahMengisi) {
            return redirect()
                ->route('murid.surveys.history')
                ->with('error', 'Kamu sudah mengisi survei ini.');
        }

        $this->getSurveyWithQuestions($survey);

        $this->validateSurveyQuestions($survey);

        return view('murid.surveys.show', compact('survey'));
    }

    /**
     * STEP 4:
     * VALIDASI DAN PENYIMPANAN JAWABAN.
     */
    public function store(Request $request, Survey $survey)
    {
        if (!$this->surveyCanBeFilled($survey)) {
            abort(403, 'Survei belum tersedia atau sudah ditutup.');
        }

        $sudahMengisi = Response::query()
            ->where('survey_id', $survey->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($sudahMengisi) {
            return redirect()
                ->route('murid.surveys.history')
                ->with('error', 'Kamu sudah mengisi survei ini.');
        }

        $this->getSurveyWithQuestions($survey);

        $this->validateSurveyQuestions($survey);

        /*
         * VALIDASI JAWABAN
         */
        $rules = [
            'answers' => ['required', 'array'],
        ];

        foreach ($survey->questions as $question) {

            $field = 'answers.' . $question->id;

            if ($this->isOptionQuestion($question->type)) {

                $rules[$field] = [
                    'required',
                    'integer',
                    'exists:options,id',
                ];

            } elseif ($question->type === 'short_text') {

                $rules[$field] = [
                    'nullable',
                    'string',
                    'max:500',
                ];

            } elseif ($question->type === 'essay') {

                $rules[$field] = [
                    'nullable',
                    'string',
                    'max:5000',
                ];
            }
        }

        $validated = $request->validate($rules);

        /*
         * MEMASTIKAN PILIHAN BERASAL
         * DARI PERTANYAAN YANG BENAR.
         */
        foreach ($survey->questions as $question) {

            if (!$this->isOptionQuestion($question->type)) {
                continue;
            }

            $optionId = $validated['answers'][$question->id] ?? null;

            $optionValid = $question->options->contains(
                fn ($option) =>
                    (int) $option->id === (int) $optionId
            );

            if (!$optionValid) {
                return back()
                    ->withErrors([
                        'answers.' . $question->id =>
                            'Pilihan jawaban tidak sesuai dengan pertanyaan.'
                    ])
                    ->withInput();
            }
        }

        /*
         * PENYIMPANAN DATABASE
         * MENGGUNAKAN TRANSACTION.
         */
        try {

            DB::transaction(function () use ($survey, $validated) {

                $response = Response::create([
                    'survey_id' => $survey->id,
                    'user_id' => auth()->id(),
                    'submitted_at' => now(),
                ]);

                foreach ($survey->questions as $question) {

                    $value = $validated['answers'][$question->id] ?? null;

                    Answer::create([
                        'response_id' => $response->id,

                        'question_id' => $question->id,

                        'option_id' => $this->isOptionQuestion(
                            $question->type
                        ) ? $value : null,

                        'teks' => in_array(
                            $question->type,
                            ['short_text', 'essay'],
                            true
                        ) ? $value : null,
                    ]);
                }
            });

        } catch (QueryException $e) {

            /*
             * MENCEGAH PENGISIAN GANDA.
             */
            $sudahMengisi = Response::query()
                ->where('survey_id', $survey->id)
                ->where('user_id', auth()->id())
                ->exists();

            if ($sudahMengisi) {
                return redirect()
                    ->route('murid.surveys.history')
                    ->with('error', 'Kamu sudah mengisi survei ini.');
            }

            throw $e;
        }

        /*
         * PESAN BERHASIL.
         */
        $motivasi = [
            'Terima kasih! Pendapatmu membantu SMAKNIS menjadi sekolah yang lebih baik.',
            'Hebat! Satu kontribusi kecil darimu bisa membawa perubahan besar.',
            'Terima kasih sudah berpartisipasi. Suaramu penting bagi kemajuan sekolah!',
            'Terus semangat memberikan pendapat positif. SMAKNIS berkembang bersama kita!',
            'Survei selesai! Terus jadi bagian dari perubahan positif di sekolah.',
            'Partisipasimu sangat berarti. Bersama-sama kita wujudkan SMAKNIS yang lebih baik!',
        ];

        return redirect()
            ->route('murid.surveys.completed')
            ->with('success', $motivasi[array_rand($motivasi)]);
    }

    /**
     * STEP 5:
     * RIWAYAT SURVEI SISWA.
     */
    public function history()
    {
        $responses = Response::query()
            ->with('survey')
            ->where('user_id', auth()->id())
            ->latest('submitted_at')
            ->paginate(10);

        return view(
            'murid.surveys.history',
            compact('responses')
        );
    }

    /**
 * DETAIL RIWAYAT SURVEI
 * Siswa hanya boleh melihat jawaban miliknya sendiri.
 */
public function historyDetail(Response $response)
{
    $response = Response::query()
        ->with([
            'survey',
            'answers.question',
            'answers.option',
        ])
        ->where('id', $response->id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    $answers = $response->answers
        ->sortBy(fn ($answer) => $answer->question->urutan ?? 0)
        ->values();

    return view('murid.surveys.history-detail', compact(
        'response',
        'answers'
    ));
}

}