<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{

/**
 * Guru hanya boleh mengelola survei kategori Pembelajaran.
 */
private function guruCategories(): array
{
    return ['Pembelajaran'];
}


    /**
     * Admin boleh mengelola semua survei.
     * Guru hanya boleh mengelola soal survei dalam kategori
     * yang diberikan Admin.
     */
    private function authorizeSurvey(Survey $survey): void
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'guru'], true),
            403,
            'Kamu tidak memiliki akses untuk mengelola pertanyaan.'
        );

        abort_if(
            $survey->trashed(),
            404,
            'Survei tidak ditemukan.'
        );

        if ($user->role === 'guru') {
            abort_unless(
                in_array($survey->kategori, $this->guruCategories(), true),
                403,
                'Guru hanya memiliki akses untuk mengelola survei kategori Pembelajaran.'
            );
        }
    }

    /**
     * Memastikan pertanyaan memang milik survei tersebut.
     */
    private function checkQuestion(
        Survey $survey,
        Question $question
    ): void {
        abort_unless(
            (int) $question->survey_id === (int) $survey->id,
            404,
            'Pertanyaan tidak ditemukan dalam survei ini.'
        );
    }

    /**
     * Validasi pertanyaan.
     */
    private function validateQuestion(Request $request): array
    {
        return $request->validate([
            'teks' => [
                'required',
                'string',
                'max:5000',
            ],
            'type' => [
                'required',
                'in:pg,likert,yes_no,short_text,essay',
            ],
            'urutan' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
        ]);
    }

    /**
     * Membuat opsi bawaan untuk tipe tertentu.
     */
    private function createDefaultOptions(Question $question): void
    {
        if ($question->options()->exists()) {
            return;
        }

        $options = [];

        if ($question->type === 'likert') {
            $options = [
                ['label' => 'Sangat Tidak Puas', 'nilai' => 1],
                ['label' => 'Tidak Puas', 'nilai' => 2],
                ['label' => 'Cukup', 'nilai' => 3],
                ['label' => 'Puas', 'nilai' => 4],
                ['label' => 'Sangat Puas', 'nilai' => 5],
            ];
        }

        if ($question->type === 'yes_no') {
            $options = [
                ['label' => 'Ya', 'nilai' => 1],
                ['label' => 'Tidak', 'nilai' => 0],
            ];
        }

        if (!empty($options)) {
            $question->options()->createMany($options);
        }
    }

    /**
     * Daftar pertanyaan aktif dan arsip.
     */
    public function index(Request $request, Survey $survey)
    {
        $this->authorizeSurvey($survey);

        $status = $request->query('status', 'aktif');

        if (!in_array($status, ['aktif', 'arsip'], true)) {
            $status = 'aktif';
        }

        $query = $survey->questions()
            ->withCount(['options', 'answers']);

        if ($status === 'arsip') {
            $query->whereNotNull('archived_at');
        } else {
            $query->whereNull('archived_at');
        }

        $questions = $query
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $totalQuestions = $survey->questions()
            ->whereNull('archived_at')
            ->count();

        $archivedQuestions = $survey->questions()
            ->whereNotNull('archived_at')
            ->count();

        return view('questions.index', compact(
            'survey',
            'questions',
            'status',
            'totalQuestions',
            'archivedQuestions'
        ));
    }

    /**
     * Form tambah pertanyaan.
     */
    public function create(Survey $survey)
    {
        $this->authorizeSurvey($survey);

        return view('questions.create', compact('survey'));
    }

    /**
     * Menyimpan pertanyaan baru.
     */
    public function store(Request $request, Survey $survey)
    {
        $this->authorizeSurvey($survey);

        $data = $this->validateQuestion($request);

        DB::transaction(function () use ($survey, $data) {
            $question = $survey->questions()->create($data);

            $this->createDefaultOptions($question);
        });

        return redirect()
            ->route('surveys.questions.index', $survey->id)
            ->with('ok', 'Pertanyaan berhasil ditambahkan.');
    }

    /**
     * Form edit pertanyaan.
     */
    public function edit(Survey $survey, Question $question)
    {
        $this->authorizeSurvey($survey);
        $this->checkQuestion($survey, $question);

        $question->loadCount([
            'answers',
            'options',
        ]);

        return view('questions.edit', compact('survey', 'question'));
    }

    /**
     * Memperbarui pertanyaan.
     */
    public function update(
        Request $request,
        Survey $survey,
        Question $question
    ) {
        $this->authorizeSurvey($survey);
        $this->checkQuestion($survey, $question);

        $data = $this->validateQuestion($request);

        $tipeBerubah = $data['type'] !== $question->type;

        if ($tipeBerubah) {
            $sudahDijawab = $question->answers()->exists();
            $memilikiOpsi = $question->options()->exists();

            if ($sudahDijawab || $memilikiOpsi) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'type' => $sudahDijawab
                            ? 'Tipe soal tidak bisa diubah karena sudah memiliki jawaban siswa.'
                            : 'Tipe soal tidak bisa diubah karena sudah memiliki pilihan jawaban.',
                    ]);
            }
        }

        DB::transaction(function () use ($question, $data) {
            $question->update($data);

            $this->createDefaultOptions($question);
        });

        return redirect()
            ->route('surveys.questions.index', [
                'survey' => $survey->id,
                'status' => $question->isArchived() ? 'arsip' : 'aktif',
            ])
            ->with('ok', 'Pertanyaan berhasil diperbarui.');
    }

    /**
     * Mengarsipkan pertanyaan.
     * Jawaban siswa tetap dipertahankan.
     */
    public function archive(Survey $survey, Question $question)
    {
        $this->authorizeSurvey($survey);
        $this->checkQuestion($survey, $question);

        if (!$question->isArchived()) {
            $question->update([
                'archived_at' => now(),
            ]);
        }

        return redirect()
            ->route('surveys.questions.index', [
                'survey' => $survey->id,
                'status' => 'arsip',
            ])
            ->with(
                'ok',
                'Pertanyaan berhasil diarsipkan. Jawaban siswa tetap tersimpan.'
            );
    }

    /**
     * Memulihkan pertanyaan.
     */
    public function restore(Survey $survey, Question $question)
    {
        $this->authorizeSurvey($survey);
        $this->checkQuestion($survey, $question);

        if ($question->isArchived()) {
            $question->update([
                'archived_at' => null,
            ]);
        }

        return redirect()
            ->route('surveys.questions.index', $survey->id)
            ->with('ok', 'Pertanyaan berhasil dipulihkan dan kembali aktif.');
    }

    /**
     * Menghapus pertanyaan yang belum memiliki jawaban.
     */
    public function destroy(
        Survey $survey,
        Question $question
    ) {
        $this->authorizeSurvey($survey);
        $this->checkQuestion($survey, $question);

        abort_if(
            $question->answers()->exists(),
            403,
            'Pertanyaan sudah memiliki jawaban siswa. Gunakan fitur arsip.'
        );

        DB::transaction(function () use ($question) {
            $question->options()->delete();

            $question->delete();
        });

        return redirect()
            ->route('surveys.questions.index', [
                'survey' => $survey->id,
                'status' => 'aktif',
            ])
            ->with('ok', 'Pertanyaan berhasil dihapus.');
    }
}