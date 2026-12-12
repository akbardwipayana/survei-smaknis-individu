<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Response;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    private function validateFilters(Request $request): void
    {
        $request->validate([
            'tab' => ['nullable', 'in:laporan,monitoring,responden'],
            'cari' => ['nullable', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:aktif,nonaktif,selesai'],
            'monitoring_cari' => ['nullable', 'string', 'max:150'],
            'monitoring_kategori' => ['nullable', 'string', 'max:100'],
            'responden_cari' => ['nullable', 'string', 'max:100'],
            'responden_survey_id' => [
                'nullable',
                'integer',
                'exists:surveys,id'
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DATA LAPORAN
    |--------------------------------------------------------------------------
    */

    private function getSurveys(Request $request)
    {
        return Survey::query()
            ->withCount('questions')
            ->withCount([
                'responses as total_responden' => function ($query) {
                    $query->whereHas('user', function ($userQuery) {
                        $userQuery->where('role', 'murid');
                    });
                }
            ])
            ->addSelect([
                'total_jawaban' => DB::table('answers')
                    ->join('responses', 'answers.response_id', '=', 'responses.id')
                    ->join('users', 'responses.user_id', '=', 'users.id')
                    ->whereColumn('responses.survey_id', 'surveys.id')
                    ->where('users.role', 'murid')
                    ->selectRaw('COUNT(*)')
            ])
            ->when($request->filled('cari'), function ($query) use ($request) {
                $query->where('judul', 'like', '%' . $request->input('cari') . '%');
            })
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('kategori', $request->input('kategori'));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->latest()
            ->get()
            ->each(function ($survey) {
                $survey->total_jawaban = (int) $survey->total_jawaban;
                $survey->total_responden = (int) $survey->total_responden;
            });
    }

    private function getTotalUniqueRespondents($surveyIds): int
    {
        if ($surveyIds->isEmpty()) {
            return 0;
        }

        return DB::table('responses')
            ->join('users', 'responses.user_id', '=', 'users.id')
            ->whereIn('responses.survey_id', $surveyIds)
            ->where('users.role', 'murid')
            ->distinct()
            ->count('responses.user_id');
    }

    private function getQuestionReports($surveyIds)
    {
        if ($surveyIds->isEmpty()) {
            return collect();
        }

        $questions = DB::table('questions')
            ->join('surveys', 'questions.survey_id', '=', 'surveys.id')
            ->whereIn('questions.survey_id', $surveyIds)
            ->select(
                'questions.id',
                'questions.survey_id',
                'questions.teks',
                'questions.type',
                'questions.urutan',
                'surveys.judul as judul_survei',
                'surveys.kategori'
            )
            ->orderBy('surveys.id')
            ->orderBy('questions.urutan')
            ->get();

        return $questions->map(function ($question) {
            $baseQuery = DB::table('answers')
                ->join('responses', 'answers.response_id', '=', 'responses.id')
                ->join('users', 'responses.user_id', '=', 'users.id')
                ->where('responses.survey_id', $question->survey_id)
                ->where('answers.question_id', $question->id)
                ->where('users.role', 'murid');

            $question->total_jawaban = (clone $baseQuery)->count();
            $question->rekap_pilihan = collect();
            $question->jawaban_teks = collect();
            $question->rata_rata = null;

            if (in_array($question->type, ['pg', 'likert', 'yes_no'])) {
                $rekap = DB::table('answers')
                    ->join('responses', 'answers.response_id', '=', 'responses.id')
                    ->join('users', 'responses.user_id', '=', 'users.id')
                    ->leftJoin('options', 'answers.option_id', '=', 'options.id')
                    ->where('responses.survey_id', $question->survey_id)
                    ->where('answers.question_id', $question->id)
                    ->where('users.role', 'murid')
                    ->select(
                        'options.id as option_id',
                        'options.label',
                        'options.nilai',
                        DB::raw('COUNT(answers.id) as jumlah')
                    )
                    ->groupBy('options.id', 'options.label', 'options.nilai')
                    ->orderBy('options.nilai')
                    ->orderBy('options.id')
                    ->get();

                $totalPilihan = $rekap->sum('jumlah');

                $question->rekap_pilihan = $rekap->map(
                    function ($item) use ($totalPilihan) {
                        $item->jumlah = (int) $item->jumlah;
                        $item->persentase = $totalPilihan > 0
                            ? round(($item->jumlah / $totalPilihan) * 100, 1)
                            : 0;

                        return $item;
                    }
                );

                if ($question->type === 'likert') {
                    $average = DB::table('answers')
                        ->join('responses', 'answers.response_id', '=', 'responses.id')
                        ->join('users', 'responses.user_id', '=', 'users.id')
                        ->join('options', 'answers.option_id', '=', 'options.id')
                        ->where('responses.survey_id', $question->survey_id)
                        ->where('answers.question_id', $question->id)
                        ->where('users.role', 'murid')
                        ->whereNotNull('options.nilai')
                        ->avg('options.nilai');

                    $question->rata_rata = $average !== null
                        ? round((float) $average, 2)
                        : null;
                }
            }

            if (in_array($question->type, ['short_text', 'essay'])) {
                $question->jawaban_teks = DB::table('answers')
                    ->join('responses', 'answers.response_id', '=', 'responses.id')
                    ->join('users', 'responses.user_id', '=', 'users.id')
                    ->where('responses.survey_id', $question->survey_id)
                    ->where('answers.question_id', $question->id)
                    ->where('users.role', 'murid')
                    ->whereNotNull('answers.teks')
                    ->where('answers.teks', '!=', '')
                    ->orderByDesc('responses.submitted_at')
                    ->select('answers.teks', 'responses.submitted_at')
                    ->limit(100)
                    ->get();
            }

            return $question;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | DATA MONITORING
    |--------------------------------------------------------------------------
    */

    private function getMonitoringSurveys(Request $request)
    {
        $today = now()->toDateString();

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
            ->when($request->filled('monitoring_cari'), function ($query) use ($request) {
                $query->where('judul', 'like', '%' . $request->input('monitoring_cari') . '%');
            })
            ->when($request->filled('monitoring_kategori'), function ($query) use ($request) {
                $query->where('kategori', $request->input('monitoring_kategori'));
            })
            ->withCount([
                'responses as jumlah_pengisi' => function ($query) {
                    $query->whereHas('user', function ($userQuery) {
                        $userQuery->where('role', 'murid');
                    });
                }
            ])
            ->orderBy('judul')
            ->get();

        $totalSiswa = User::where('role', 'murid')->count();

        foreach ($surveys as $survei) {
            $survei->jumlah_pengisi = (int) $survei->jumlah_pengisi;
            $survei->belum_mengisi = max(0, $totalSiswa - $survei->jumlah_pengisi);
            $survei->persentase = $totalSiswa > 0
                ? round(($survei->jumlah_pengisi / $totalSiswa) * 100, 1)
                : 0;
        }

        return $surveys;
    }

    /*
    |--------------------------------------------------------------------------
    | DATA RESPONDEN
    |--------------------------------------------------------------------------
    */

    private function getRespondentsQuery(Request $request)
    {
        return Response::query()
            ->with(['user', 'survey'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'murid');
            })
            ->when($request->filled('responden_cari'), function ($query) use ($request) {
                $cari = $request->input('responden_cari');

                $query->whereHas('user', function ($userQuery) use ($cari) {
                    $userQuery->where(function ($subQuery) use ($cari) {
                        $subQuery->where('nama', 'like', "%{$cari}%")
                            ->orWhere('nis', 'like', "%{$cari}%");
                    });
                });
            })
            ->when($request->filled('responden_survey_id'), function ($query) use ($request) {
                $query->where('survey_id', $request->input('responden_survey_id'));
            });
    }

    private function getTotalPengisian(): int
    {
        return Response::whereHas('user', function ($query) {
            $query->where('role', 'murid');
        })->count();
    }

    private function getTotalRespondents(): int
    {
        return Response::whereHas('user', function ($query) {
            $query->where('role', 'murid');
        })
            ->distinct()
            ->count('user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | UTILITAS CSV DAN PDF
    |--------------------------------------------------------------------------
    */

    private function safeCsvText($value): string
    {
        $value = (string) ($value ?? '');

        if (preg_match('/^[\s]*[=+\-@]/u', $value)) {
            return "'" . $value;
        }

        return $value;
    }

    private function csvResponse(string $filename, array $headers, $rows)
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                return;
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $headers, ';', '"', '');

            foreach ($rows as $row) {
                $safeRow = array_map(function ($value) {
                    return $this->safeCsvText($value);
                }, $row);

                fputcsv($output, $safeRow, ';', '"', '');
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    private function pdfTable(string $title, array $headers, $rows, array $summary = [])
    {
        $logoPath = public_path('images/logo-smaknis.png');
        $logoHtml = '';

        if (file_exists($logoPath)) {
            $logoHtml = '<img src="' . $logoPath . '" style="width:58px;height:58px;object-fit:contain;">';
        }

        $tanggalCetak = now()->format('d-m-Y H:i');

        $html = '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <style>
                @page {
                    size: A4 landscape;
                    margin: 28px 30px 48px 30px;
                }

                body {
                    font-family: DejaVu Sans, sans-serif;
                    font-size: 9px;
                    color: #26364b;
                    line-height: 1.5;
                }

                .header {
                    width: 100%;
                    border-bottom: 3px solid #2563eb;
                    padding-bottom: 13px;
                    margin-bottom: 17px;
                }

                .header-table, .footer-table {
                    width: 100%;
                    border-collapse: collapse;
                }

                .header-table td, .footer-table td {
                    border: none;
                    padding: 0;
                    vertical-align: middle;
                }

                .brand {
                    color: #102b50;
                    font-size: 17px;
                    font-weight: bold;
                }

                .subtitle, .date {
                    color: #64748b;
                    font-size: 9px;
                }

                .document-label {
                    text-align: right;
                    color: #2563eb;
                    font-size: 9px;
                    font-weight: bold;
                }

                .report-title {
                    color: #102b50;
                    font-size: 17px;
                    font-weight: bold;
                    margin: 0 0 4px;
                }

                .date {
                    margin-bottom: 16px;
                }

                .summary-title, .table-title {
                    color: #102b50;
                    font-size: 10px;
                    font-weight: bold;
                    margin-bottom: 7px;
                }

                .summary-table {
                    width: 100%;
                    border-collapse: separate;
                    border-spacing: 6px 0;
                    margin: 0 -6px 17px;
                }

                .summary-table td {
                    background: #eff6ff;
                    border: 1px solid #dbeafe;
                    padding: 10px;
                    vertical-align: top;
                }

                .summary-label {
                    color: #64748b;
                    font-size: 8px;
                    font-weight: bold;
                    text-transform: uppercase;
                }

                .summary-value {
                    color: #102b50;
                    font-size: 12px;
                    font-weight: bold;
                    margin-top: 4px;
                }

                .data-table {
                    width: 100%;
                    border-collapse: collapse;
                }

                .data-table thead {
                    display: table-header-group;
                }

                .data-table th {
                    background: #102b50;
                    color: #fff;
                    font-size: 8px;
                    text-align: left;
                    padding: 9px 7px;
                    border: 1px solid #102b50;
                }

                .data-table td {
                    border: 1px solid #dbe3ee;
                    padding: 8px 7px;
                    vertical-align: top;
                    font-size: 8px;
                    word-wrap: break-word;
                }

                .data-table tr:nth-child(even) {
                    background: #f1f5f9;
                }

                .empty {
                    text-align: center;
                    color: #64748b;
                    padding: 18px !important;
                }

                .footer {
                    position: fixed;
                    bottom: -30px;
                    left: 0;
                    right: 0;
                    border-top: 1px solid #dbe3ee;
                    padding-top: 7px;
                    color: #64748b;
                    font-size: 8px;
                }

                .page-number {
                    text-align: right;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <table class="header-table">
                    <tr>
                        <td style="width:65px;">' . $logoHtml . '</td>
                        <td>
                            <div class="brand">SMAKNIS</div>
                            <div class="subtitle">SISTEM INFORMASI SURVEI SISWA</div>
                        </td>
                        <td class="document-label">
                            DOKUMEN RESMI<br>
                            LAPORAN SISTEM SURVEI
                        </td>
                    </tr>
                </table>
            </div>

            <h1 class="report-title">' . e($title) . '</h1>
            <div class="date">Tanggal cetak: ' . e($tanggalCetak) . '</div>
        ';

        if (!empty($summary)) {
            $html .= '
                <div class="summary-title">RINGKASAN DATA</div>
                <table class="summary-table"><tr>
            ';

            foreach ($summary as $label => $value) {
                $html .= '
                    <td>
                        <div class="summary-label">' . e($label) . '</div>
                        <div class="summary-value">' . e((string) $value) . '</div>
                    </td>
                ';
            }

            $html .= '</tr></table>';
        }

        $html .= '
            <div class="table-title">DETAIL DATA</div>
            <table class="data-table">
                <thead><tr>
        ';

        foreach ($headers as $header) {
            $html .= '<th>' . e($header) . '</th>';
        }

        $html .= '</tr></thead><tbody>';

        if (count($rows) > 0) {
            foreach ($rows as $row) {
                $html .= '<tr>';

                foreach ($row as $cell) {
                    $html .= '<td>' . nl2br(e((string) ($cell ?? '-'))) . '</td>';
                }

                $html .= '</tr>';
            }
        } else {
            $html .= '
                <tr>
                    <td colspan="' . count($headers) . '" class="empty">
                        Tidak ada data yang tersedia.
                    </td>
                </tr>
            ';
        }

        $html .= '
                </tbody>
            </table>

            <div class="footer">
                <table class="footer-table">
                    <tr>
                        <td>
                            SMAKNIS &copy; ' . now()->format('Y') . '
                            | Dokumen dibuat secara otomatis oleh sistem.
                        </td>
                        <td class="page-number"></td>
                    </tr>
                </table>
            </div>
        </body>
        </html>
        ';

        $pdf = Pdf::loadHTML($html)->setPaper('a4', 'landscape');

        $pdf->render();

        $canvas = $pdf->getDomPDF()->getCanvas();
        $font = $pdf->getDomPDF()->getFontMetrics()->get_font('DejaVu Sans', 'normal');

        $canvas->page_text(
            760,
            570,
            'Halaman {PAGE_NUM} dari {PAGE_COUNT}',
            $font,
            8,
            [100, 116, 139]
        );

        return $pdf;
    }

    private function respondentDate($value): string
    {
        return $value
            ? Carbon::parse($value)->format('d-m-Y H:i')
            : '-';
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN UTAMA
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->validateFilters($request);

        $allSurveys = $this->getSurveys($request);

        $totalSurveys = $allSurveys->count();
        $surveyIds = $allSurveys->pluck('id');

        $totalResponden = $this->getTotalUniqueRespondents($surveyIds);
        $totalJawaban = $allSurveys->sum('total_jawaban');

        $categories = Survey::whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $questionReports = $this->getQuestionReports($surveyIds);

        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage('laporan_page');

        $surveys = new LengthAwarePaginator(
            $allSurveys->forPage($page, $perPage)->values(),
            $totalSurveys,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
                'pageName' => 'laporan_page',
            ]
        );

        $totalSiswa = User::where('role', 'murid')->count();
        $monitoringSurvei = $this->getMonitoringSurveys($request);

        $monitoringCategories = Survey::whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $respondenQuery = $this->getRespondentsQuery($request);

        $responses = $respondenQuery
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'responden_page')
            ->withQueryString();

        $surveysForRespondents = Survey::query()
            ->orderBy('judul')
            ->get(['id', 'judul']);

        $totalPengisian = $this->getTotalPengisian();
        $totalRespondenSemua = $this->getTotalRespondents();

        return view('reports.index', compact(
            'surveys',
            'allSurveys',
            'totalSurveys',
            'totalResponden',
            'totalJawaban',
            'categories',
            'questionReports',
            'totalSiswa',
            'monitoringSurvei',
            'monitoringCategories',
            'responses',
            'surveysForRespondents',
            'totalPengisian',
            'totalRespondenSemua'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | EKSPOR CSV
    |--------------------------------------------------------------------------
    */

    public function export(Request $request)
    {
        $this->validateFilters($request);

        $tab = $request->input('tab', 'laporan');
        $tanggal = now()->format('Y-m-d');

        if ($tab === 'laporan') {
            $surveys = $this->getSurveys($request);
            $rows = [];

            foreach ($surveys as $index => $survey) {
                $rows[] = [
                    $index + 1,
                    $survey->judul,
                    $survey->kategori,
                    $survey->status,
                    $survey->questions_count,
                    $survey->total_responden,
                    $survey->total_jawaban,
                ];
            }

            return $this->csvResponse(
                "SMAKNIS_Laporan_Survei_{$tanggal}.csv",
                [
                    'No',
                    'Judul Survei',
                    'Kategori',
                    'Status',
                    'Jumlah Pertanyaan',
                    'Jumlah Responden',
                    'Jumlah Jawaban',
                ],
                $rows
            );
        }

        if ($tab === 'monitoring') {
            $surveys = $this->getMonitoringSurveys($request);
            $rows = [];

            foreach ($surveys as $index => $survey) {
                $rows[] = [
                    $index + 1,
                    $survey->judul,
                    $survey->kategori,
                    $survey->jumlah_pengisi,
                    $survey->belum_mengisi,
                    $survey->persentase . '%',
                ];
            }

            return $this->csvResponse(
                "SMAKNIS_Monitoring_Survei_{$tanggal}.csv",
                [
                    'No',
                    'Nama Survei',
                    'Kategori',
                    'Sudah Mengisi',
                    'Belum Mengisi',
                    'Partisipasi',
                ],
                $rows
            );
        }

        $responses = $this->getRespondentsQuery($request)
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->get();

        $rows = [];

        foreach ($responses as $index => $response) {
            $rows[] = [
                $index + 1,
                $response->user->nama ?? 'Nama tidak tersedia',
                $response->user->nis ?? '-',
                $response->survey->judul ?? 'Survei tidak tersedia',
                $this->respondentDate($response->submitted_at),
            ];
        }

        return $this->csvResponse(
            "SMAKNIS_Data_Responden_{$tanggal}.csv",
            [
                'No',
                'Nama Siswa',
                'NIS',
                'Survei',
                'Tanggal Pengisian',
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EKSPOR PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request)
    {
        $this->validateFilters($request);

        $tab = $request->input('tab', 'laporan');
        $tanggal = now()->format('Y-m-d');

        if ($tab === 'laporan') {
            $surveys = $this->getSurveys($request);
            $surveyIds = $surveys->pluck('id');

            $pdf = Pdf::loadView('reports.pdf', [
                'surveys' => $surveys,
                'totalSurveys' => $surveys->count(),
                'totalResponden' => $this->getTotalUniqueRespondents($surveyIds),
                'totalJawaban' => $surveys->sum('total_jawaban'),
                'questionReports' => $this->getQuestionReports($surveyIds),
                'tanggalCetak' => now(),
                'filterCari' => $request->input('cari'),
                'filterKategori' => $request->input('kategori'),
                'filterStatus' => $request->input('status'),
            ])->setPaper('a4', 'landscape');

            return $pdf->download("SMAKNIS_Laporan_Survei_{$tanggal}.pdf");
        }

        if ($tab === 'monitoring') {
            $surveys = $this->getMonitoringSurveys($request);
            $rows = [];

            foreach ($surveys as $index => $survey) {
                $rows[] = [
                    $index + 1,
                    $survey->judul,
                    $survey->kategori,
                    $survey->jumlah_pengisi . ' siswa',
                    $survey->belum_mengisi . ' siswa',
                    $survey->persentase . '%',
                ];
            }

            return $this->pdfTable(
                'Monitoring Pengisian Survei SMAKNIS',
                [
                    'No',
                    'Nama Survei',
                    'Kategori',
                    'Sudah Mengisi',
                    'Belum Mengisi',
                    'Partisipasi',
                ],
                $rows,
                [
                    'Total Siswa' => User::where('role', 'murid')->count(),
                    'Survei Ditampilkan' => $surveys->count(),
                    'Total Pengisian' => $this->getTotalPengisian(),
                ]
            )->download("SMAKNIS_Monitoring_Survei_{$tanggal}.pdf");
        }

        $responses = $this->getRespondentsQuery($request)
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->get();

        $rows = [];

        foreach ($responses as $index => $response) {
            $rows[] = [
                $index + 1,
                $response->user->nama ?? 'Nama tidak tersedia',
                $response->user->nis ?? '-',
                $response->survey->judul ?? 'Survei tidak tersedia',
                $this->respondentDate($response->submitted_at),
            ];
        }

        return $this->pdfTable(
            'Data Responden Survei SMAKNIS',
            [
                'No',
                'Nama Siswa',
                'NIS',
                'Survei',
                'Tanggal Pengisian',
            ],
            $rows,
            [
                'Total Pengisian' => $this->getTotalPengisian(),
                'Total Responden Unik' => $this->getTotalRespondents(),
                'Data Ditampilkan' => $responses->count(),
            ]
        )->download("SMAKNIS_Data_Responden_{$tanggal}.pdf");
    }
}