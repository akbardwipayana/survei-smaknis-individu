<?php

namespace App\Http\Controllers;

use App\Models\Response;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Hanya Admin yang boleh mengakses data responden.'
        );
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $filters = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'survey_id' => ['nullable', 'integer', 'exists:surveys,id'],
        ]);

        $query = Response::query()
            ->with(['user', 'survey'])
            ->whereHas('user', function ($q) {
                $q->where('role', 'murid');
            });

        if (!empty($filters['cari'])) {
            $cari = $filters['cari'];

            $query->whereHas('user', function ($q) use ($cari) {
                $q->where(function ($userQuery) use ($cari) {
                    $userQuery->where('nama', 'like', "%{$cari}%")
                        ->orWhere('nis', 'like', "%{$cari}%");
                });
            });
        }

        if (!empty($filters['survey_id'])) {
            $query->where('survey_id', $filters['survey_id']);
        }

        $responses = $query
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $surveys = Survey::query()
            ->orderBy('judul')
            ->get(['id', 'judul']);

        $totalPengisian = Response::whereHas('user', function ($q) {
            $q->where('role', 'murid');
        })->count();

        $totalResponden = Response::whereHas('user', function ($q) {
            $q->where('role', 'murid');
        })
            ->distinct()
            ->count('user_id');

        return view('respondents.index', compact(
            'responses',
            'surveys',
            'totalPengisian',
            'totalResponden'
        ));
    }

    public function show(Response $response)
    {
        $this->authorizeAdmin();

        $response->load([
            'user',
            'survey',
            'answers' => function ($query) {
                $query->orderBy('id');
            },
            'answers.question',
            'answers.option',
        ]);

        abort_unless(
            $response->user && $response->user->role === 'murid',
            404,
            'Data responden tidak ditemukan.'
        );

        abort_unless(
            $response->survey,
            404,
            'Data survei tidak ditemukan.'
        );

        // Hanya tampilkan jawaban yang soalnya berasal
        // dari survei yang sedang dibuka.
        $response->setRelation(
            'answers',
            $response->answers->filter(function ($answer) use ($response) {
                return $answer->question
                    && (int) $answer->question->survey_id === (int) $response->survey_id;
            })->values()
        );

        return view('respondents.show', compact('response'));
    }
}