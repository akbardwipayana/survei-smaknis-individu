<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SurveyController extends Controller
{
    /**
     * Mengambil kategori yang boleh digunakan.
     * Admin: semua kategori aktif.
     * Guru: kategori yang diaktifkan Admin melalui guru_category_access.
     */

private function categories(): array
{
    $user = Auth::user();

    $query = Category::query()
        ->where('is_active', true)
        ->whereNull('deleted_at');

    if ($user->role === 'guru') {
        $query->where('nama', 'Pembelajaran');
    }

    return $query->orderBy('nama')
        ->pluck('nama')
        ->toArray();
}


    /**
     * Memastikan pengguna adalah Admin atau Guru.
     * Guru hanya boleh membuka survei dari kategori yang diizinkan.
     */
    private function authorizeSurvey(?Survey $survey = null): void
    {
        $user = Auth::user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'guru'], true),
            403,
            'Akses ditolak.'
        );

        if ($user->role === 'guru' && $survey !== null) {
            abort_unless(
                in_array($survey->kategori, $this->categories(), true),
                403,
                'Kategori survei ini belum diberikan akses oleh Admin.'
            );
        }
    }

    /**
     * Memastikan hanya Admin yang dapat mengelola informasi survei.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Hanya Admin yang dapat mengelola informasi survei.'
        );
    }

    /**
     * Menampilkan daftar survei.
     * Admin melihat semua survei.
     * Guru melihat survei dalam kategori yang diizinkan Admin.
     */
    public function index()
    {
        $this->authorizeSurvey();

        $user = Auth::user();
        $categories = $this->categories();

        $surveys = Survey::withCount([
            'questions',
            'responses' => function ($query) {
                $query->whereHas('user', function ($userQuery) {
                    $userQuery->where('role', 'murid');
                });
            },
        ])
        ->when($user->role === 'guru', function ($query) use ($categories) {
            $query->whereIn('kategori', $categories);
        })
        ->latest()
        ->get();

        return view('surveys.index', compact('surveys', 'categories'));
    }

    /**
     * Form tambah survei hanya untuk Admin.
     */
    public function create()
    {
        $this->authorizeAdmin();

        return view('surveys.form', [
            'survey' => null,
            'categories' => $this->categories(),
        ]);
    }

    /**
     * Menyimpan survei hanya untuk Admin.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $categories = $this->categories();

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'kategori' => [
                'required',
                Rule::in($categories),
            ],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'wajib_diisi' => ['required', 'boolean'],
        ]);

        $data['wajib_diisi'] = $request->boolean('wajib_diisi');
        $data['created_by'] = Auth::id();

        Survey::create($data);

        return redirect()
            ->route('surveys.index')
            ->with('ok', 'Survei berhasil dibuat.');
    }

    /**
     * Form edit informasi survei hanya untuk Admin.
     */
    public function edit(Survey $survey)
    {
        $this->authorizeAdmin();

        return view('surveys.form', [
            'survey' => $survey,
            'categories' => $this->categories(),
        ]);
    }

    /**
     * Memperbarui informasi survei hanya untuk Admin.
     */
    public function update(Request $request, Survey $survey)
    {
        $this->authorizeAdmin();

        $categories = $this->categories();

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'kategori' => [
                'required',
                Rule::in($categories),
            ],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'wajib_diisi' => ['required', 'boolean'],
        ]);

        $data['wajib_diisi'] = $request->boolean('wajib_diisi');

        if ($survey->responses()->exists()) {
            $informasiBerubah =
                $data['judul'] !== $survey->judul ||
                ($data['deskripsi'] ?? null) !== ($survey->deskripsi ?? null) ||
                $data['kategori'] !== $survey->kategori;

            if ($informasiBerubah) {
                return redirect()
                    ->route('surveys.index')
                    ->with(
                        'error',
                        'Survei sudah memiliki respons siswa. Judul, deskripsi, dan kategori tidak dapat diubah.'
                    );
            }
        }

        $survey->update($data);

        return redirect()
            ->route('surveys.index')
            ->with('ok', 'Survei berhasil diperbarui.');
    }

    /**
     * Menghapus survei hanya untuk Admin.
     */
    public function destroy(Survey $survey)
    {
        $this->authorizeAdmin();

        if ($survey->responses()->exists()) {
            return redirect()
                ->route('surveys.index')
                ->with(
                    'error',
                    'Survei tidak dapat dihapus karena sudah memiliki respons siswa.'
                );
        }

        $survey->delete();

        return redirect()
            ->route('surveys.index')
            ->with('ok', 'Survei berhasil dipindahkan ke Pemulihan Data.');
    }

    /**
     * Pemulihan Data khusus Admin.
     */
    public function trash(Request $request)
    {
        $this->authorizeAdmin();

        $surveys = Survey::onlyTrashed()
            ->withCount('questions')
            ->orderByDesc('deleted_at')
            ->get();

        $categories = Category::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->get();

        $users = User::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->get();

        $tab = $request->query('tab', 'surveys');

        if (!in_array($tab, ['surveys', 'categories', 'users'], true)) {
            $tab = 'surveys';
        }

        return view('surveys.trash', compact(
            'surveys',
            'categories',
            'users',
            'tab'
        ));
    }

    /**
     * Memulihkan survei khusus Admin.
     */
    public function restore($id)
    {
        $this->authorizeAdmin();

        $survey = Survey::onlyTrashed()->findOrFail($id);

        $survey->restore();

        return redirect()
            ->route('surveys.trash', ['tab' => 'surveys'])
            ->with('ok', 'Survei berhasil dipulihkan.');
    }

    /**
     * Menghapus survei permanen khusus Admin.
     */
    public function forceDelete($id)
    {
        $this->authorizeAdmin();

        $survey = Survey::onlyTrashed()->findOrFail($id);

        if ($survey->responses()->exists()) {
            return redirect()
                ->route('surveys.trash', ['tab' => 'surveys'])
                ->with(
                    'error',
                    'Survei tidak dapat dihapus permanen karena memiliki respons siswa.'
                );
        }

        foreach ($survey->questions()->with('options')->get() as $question) {
            $question->options()->delete();
            $question->delete();
        }

        $survey->forceDelete();

        return redirect()
            ->route('surveys.trash', ['tab' => 'surveys'])
            ->with('ok', 'Survei berhasil dihapus permanen.');
    }

    /**
     * Mengubah status survei hanya untuk Admin.
     */
    public function publish(Request $request, Survey $survey)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ]);

        if ($data['status'] === 'aktif') {
            $survey->load('questions.options');

            if ($survey->questions->whereNull('archived_at')->isEmpty()) {
                return back()->with(
                    'error',
                    'Survei belum dapat diaktifkan karena belum memiliki pertanyaan aktif.'
                );
            }

            foreach ($survey->questions->whereNull('archived_at') as $question) {
                if (
                    $question->type === 'pg' &&
                    $question->options->count() < 2
                ) {
                    return back()->with(
                        'error',
                        'Setiap pertanyaan pilihan ganda wajib memiliki minimal 2 pilihan jawaban.'
                    );
                }

                if ($question->type === 'likert') {
                    $nilaiLikert = $question->options
                        ->pluck('nilai')
                        ->map(fn ($nilai) => (int) $nilai)
                        ->sort()
                        ->values()
                        ->all();

                    if ($nilaiLikert !== [1, 2, 3, 4, 5]) {
                        return back()->with(
                            'error',
                            'Setiap pertanyaan Likert wajib memiliki tepat 5 pilihan dengan nilai 1, 2, 3, 4, dan 5.'
                        );
                    }
                }
            }
        }

        $survey->update($data);

        return redirect()
            ->route('surveys.index')
            ->with('ok', 'Status survei berhasil diubah.');
    }
}