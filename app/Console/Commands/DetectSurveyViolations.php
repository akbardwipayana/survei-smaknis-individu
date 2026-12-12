<?php

namespace App\Console\Commands;

use App\Models\Survey;
use App\Models\User;
use App\Models\Violation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DetectSurveyViolations extends Command
{
    protected $signature = 'surveys:detect-violations';

    protected $description = 'Mengirim pengingat dan mendeteksi pelanggaran survei wajib';

    public function handle(): int
    {
        $today = now('Asia/Jakarta')->startOfDay();

        $totalReminder = 0;
        $totalViolation = 0;
        $totalClosed = 0;

        // Periksa semua survei wajib, baik aktif maupun nonaktif.
        $surveys = Survey::query()
            ->where('wajib_diisi', true)
            ->whereNotNull('tanggal_selesai')
            ->whereDate('tanggal_selesai', '<', $today->toDateString())
            ->get();

        $students = User::query()
            ->where('role', 'murid')
            ->get();

        foreach ($surveys as $survey) {

            $deadline = Carbon::parse(
                $survey->tanggal_selesai,
                'Asia/Jakarta'
            )->startOfDay();

            $daysAfter = (int) $deadline->diffInDays($today);

            foreach ($students as $student) {

                // Siswa yang sudah mengisi tidak diberi pengingat
                // dan tidak dicatat sebagai pelanggaran.
                $sudahMengisi = $survey->responses()
                    ->where('user_id', $student->id)
                    ->exists();

                if ($sudahMengisi) {
                    continue;
                }

                // Pengingat H+1, H+3, dan H+4.
                $reminders = [
                    1 => [
                        'level' => 'ringan',
                        'judul' => 'Pengingat Survei',
                        'pesan' => 'Kamu belum mengisi survei "' .
                            $survey->judul .
                            '". Segera selesaikan pengisian survei.',
                    ],
                    3 => [
                        'level' => 'sedang',
                        'judul' => 'Peringatan Sedang',
                        'pesan' => 'Survei "' .
                            $survey->judul .
                            '" belum kamu kerjakan. Segera isi sebelum batas toleransi berakhir.',
                    ],
                    4 => [
                        'level' => 'besar',
                        'judul' => 'Peringatan Penting',
                        'pesan' => 'Ini peringatan terakhir. Survei "' .
                            $survey->judul .
                            '" harus segera kamu kerjakan.',
                    ],
                ];

                if (isset($reminders[$daysAfter])) {

                    $reminder = $reminders[$daysAfter];

                    $data = [
                        'survey_id' => $survey->id,
                        'stage' => $daysAfter,
                        'level' => $reminder['level'],
                        'judul' => $reminder['judul'],
                        'pesan' => $reminder['pesan'],
                        'url' => '/murid/surveys',
                    ];

                    // Cegah pengingat tahap yang sama terkirim berulang.
                    $exists = DB::table('notifications')
                        ->where('type', 'survey_reminder')
                        ->where('notifiable_type', User::class)
                        ->where('notifiable_id', $student->id)
                        ->where('data', json_encode($data))
                        ->exists();

                    if (!$exists) {
                        DB::table('notifications')->insert([
                            'id' => (string) Str::uuid(),
                            'type' => 'survey_reminder',
                            'notifiable_type' => User::class,
                            'notifiable_id' => $student->id,
                            'data' => json_encode($data),
                            'read_at' => null,
                            'created_at' => now('Asia/Jakarta'),
                            'updated_at' => now('Asia/Jakarta'),
                        ]);

                        $totalReminder++;
                    }
                }

                // H+5: catat pelanggaran hanya satu kali.
                if ($daysAfter >= 5) {

                    $violation = Violation::firstOrCreate(
                        [
                            'survey_id' => $survey->id,
                            'user_id' => $student->id,
                        ],
                        [
                            'status_penanganan' => 'menunggu',
                            'jenis_sanksi' => null,
                            'catatan' => 'Belum mengisi survei wajib hingga lima hari setelah batas pengisian.',
                            'terdeteksi_pada' => now('Asia/Jakarta'),
                        ]
                    );

                    if ($violation->wasRecentlyCreated) {
                        $totalViolation++;
                    }
                }
            }

            // H+5: nonaktifkan jika belum nonaktif.
            if (
                $daysAfter >= 5 &&
                $survey->status !== 'nonaktif'
            ) {
                $survey->update([
                    'status' => 'nonaktif',
                ]);

                $totalClosed++;
            }
        }

        $this->info('Pemeriksaan survei selesai.');
        $this->info("Pengingat baru: {$totalReminder}");
        $this->info("Pelanggaran baru: {$totalViolation}");
        $this->info("Survei dinonaktifkan: {$totalClosed}");

        return self::SUCCESS;
    }
}