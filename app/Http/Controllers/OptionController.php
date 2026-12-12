<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OptionController extends Controller
{

/**
 * Admin dapat mengelola semua opsi.
 * Guru hanya dapat mengelola opsi pada survei kategori Pembelajaran.
 */
private function authorizeQuestion(Question $question): void
{
    $user = Auth::user();

    abort_unless(
        $user && in_array($user->role, ['admin', 'guru'], true),
        403,
        'Kamu tidak memiliki akses untuk mengelola pilihan jawaban.'
    );

    $question->loadMissing('survey');

    abort_unless(
        $question->survey && !$question->survey->trashed(),
        404,
        'Survei tidak ditemukan.'
    );

    if ($user->role === 'guru') {
        abort_unless(
            $question->survey->kategori === 'Pembelajaran',
            403,
            'Guru hanya memiliki akses untuk mengelola opsi jawaban pada survei kategori Pembelajaran.'
        );
    }
}

    /**
     * Memastikan opsi merupakan milik pertanyaan.
     */
    private function checkOption(
        Question $question,
        Option $option
    ): void {
        abort_unless(
            (int) $option->question_id === (int) $question->id,
            404,
            'Pilihan jawaban tidak ditemukan pada pertanyaan ini.'
        );
    }

    /**
     * Essay tidak menggunakan opsi jawaban.
     */
    private function checkNotEssay(Question $question): void
    {
        abort_if(
            $question->type === 'essay',
            403,
            'Pertanyaan Essay tidak menggunakan pilihan jawaban.'
        );
    }

    /**
     * Opsi yang sudah digunakan siswa tidak boleh diubah atau dihapus.
     */
    private function checkOptionUnused(Option $option): void
    {
        abort_if(
            $option->answers()->exists(),
            403,
            'Pilihan ini sudah digunakan siswa. Opsi dikunci agar riwayat jawaban tetap terjaga.'
        );
    }

    /**
     * Validasi data opsi.
     */
    private function validateOption(
        Request $request,
        Question $question
    ): array {
        $rules = [
            'label' => ['required', 'string', 'max:150'],
        ];

        if ($question->type === 'likert') {
            $rules['nilai'] = [
                'required',
                'integer',
                'min:1',
                'max:5',
            ];
        } elseif ($question->type === 'yes_no') {
            $rules['nilai'] = [
                'required',
                'integer',
                Rule::in([0, 1]),
            ];
        } else {
            $rules['nilai'] = [
                'nullable',
                'integer',
            ];
        }

        return $request->validate($rules);
    }

    /**
     * Mencegah nilai yang sama dalam satu pertanyaan.
     */
    private function checkDuplicateValue(
        Question $question,
        int|string|null $nilai,
        ?int $ignoreOptionId = null
    ): void {
        if ($nilai === null || $nilai === '') {
            return;
        }

        $duplicate = $question->options()
            ->where('nilai', $nilai)
            ->when(
                $ignoreOptionId,
                fn ($query) => $query->where('id', '!=', $ignoreOptionId)
            )
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'nilai' => 'Nilai tersebut sudah digunakan oleh opsi lain pada pertanyaan ini.',
            ]);
        }
    }

    /**
     * Daftar opsi jawaban.
     */
    public function index(Question $question)
    {
        $this->authorizeQuestion($question);
        $this->checkNotEssay($question);

        $options = $question->options()
            ->withCount('answers')
            ->orderBy('id')
            ->get();

        return view('options.index', compact('question', 'options'));
    }

    /**
     * Form tambah opsi.
     */
    public function create(Question $question)
    {
        $this->authorizeQuestion($question);
        $this->checkNotEssay($question);

        return view('options.create', compact('question'));
    }

    /**
     * Simpan opsi baru.
     */
    public function store(Request $request, Question $question)
    {
        $this->authorizeQuestion($question);
        $this->checkNotEssay($question);

        $data = $this->validateOption($request, $question);

        DB::transaction(function () use ($question, $data) {
            $this->checkDuplicateValue(
                $question,
                $data['nilai'] ?? null
            );

            $question->options()->create($data);
        });

        return redirect()
            ->route('questions.options.index', $question->id)
            ->with('ok', 'Pilihan jawaban berhasil ditambahkan.');
    }

    /**
     * Form edit opsi.
     */
    public function edit(Question $question, Option $option)
    {
        $this->authorizeQuestion($question);
        $this->checkOption($question, $option);
        $this->checkNotEssay($question);
        $this->checkOptionUnused($option);

        return view('options.edit', compact('question', 'option'));
    }

    /**
     * Perbarui opsi.
     */
    public function update(
        Request $request,
        Question $question,
        Option $option
    ) {
        $this->authorizeQuestion($question);
        $this->checkOption($question, $option);
        $this->checkNotEssay($question);
        $this->checkOptionUnused($option);

        $data = $this->validateOption($request, $question);

        DB::transaction(function () use ($question, $option, $data) {
            $this->checkDuplicateValue(
                $question,
                $data['nilai'] ?? null,
                $option->id
            );

            $option->update($data);
        });

        return redirect()
            ->route('questions.options.index', $question->id)
            ->with('ok', 'Pilihan jawaban berhasil diperbarui.');
    }

    /**
     * Hapus opsi.
     */
    public function destroy(Question $question, Option $option)
    {
        $this->authorizeQuestion($question);
        $this->checkOption($question, $option);
        $this->checkNotEssay($question);
        $this->checkOptionUnused($option);

        $option->delete();

        return redirect()
            ->route('questions.options.index', $question->id)
            ->with('ok', 'Pilihan jawaban berhasil dihapus.');
    }
}