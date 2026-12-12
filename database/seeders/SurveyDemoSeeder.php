<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SurveyDemoSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = DB::table('users')
            ->where('role', 'admin')
            ->value('id');

        $adminId = $adminId ?? DB::table('users')->value('id');

        if (!$adminId) {
            throw new RuntimeException('Akun pengguna belum tersedia.');
        }

        $likert = [
            ['Sangat Tidak Setuju', 1],
            ['Tidak Setuju', 2],
            ['Netral', 3],
            ['Setuju', 4],
            ['Sangat Setuju', 5],
        ];

        $data = [
            ['Fasilitas Ruang Kelas', 'Penilaian kondisi ruang kelas.', 'Fasilitas Sekolah', [
                'Ruang kelas memiliki pencahayaan yang baik.',
                'Meja dan kursi nyaman digunakan.',
                'Ventilasi udara berfungsi dengan baik.',
                'Kebersihan ruang kelas selalu terjaga.',
                'Apa saran kamu untuk meningkatkan fasilitas ruang kelas?',
            ]],
            ['Kebersihan Lingkungan Sekolah', 'Penilaian kebersihan lingkungan sekolah.', 'Fasilitas Sekolah', [
                'Halaman sekolah selalu bersih.',
                'Tempat sampah tersedia dengan cukup.',
                'Toilet sekolah memiliki kondisi bersih.',
                'Lingkungan sekolah nyaman untuk belajar.',
                'Apa saran kamu untuk meningkatkan kebersihan sekolah?',
            ]],
            ['Fasilitas Perpustakaan dan Laboratorium', 'Evaluasi fasilitas perpustakaan dan laboratorium.', 'Fasilitas Sekolah', [
                'Buku perpustakaan menunjang pembelajaran.',
                'Perpustakaan nyaman digunakan.',
                'Peralatan laboratorium mendukung praktik.',
                'Fasilitas laboratorium dalam kondisi baik.',
                'Fasilitas apa yang perlu ditambahkan?',
            ]],
            ['Metode Pembelajaran Guru', 'Evaluasi metode mengajar guru.', 'Pembelajaran', [
                'Guru menjelaskan materi dengan mudah dipahami.',
                'Guru memberikan kesempatan bertanya.',
                'Metode pembelajaran membuat siswa aktif.',
                'Guru memberikan contoh sesuai materi.',
                'Apa saran kamu untuk meningkatkan metode pembelajaran?',
            ]],
            ['Pemahaman Materi Pelajaran', 'Evaluasi pemahaman materi siswa.', 'Pembelajaran', [
                'Saya memahami materi yang disampaikan guru.',
                'Materi sesuai dengan kemampuan siswa.',
                'Tugas membantu memahami materi.',
                'Guru menjelaskan ulang ketika diperlukan.',
                'Materi apa yang perlu dijelaskan lebih lanjut?',
            ]],
            ['Media dan Teknologi Pembelajaran', 'Penilaian penggunaan teknologi belajar.', 'Pembelajaran', [
                'Media pembelajaran membantu memahami materi.',
                'Teknologi membuat pembelajaran menarik.',
                'Peralatan presentasi tersedia dengan baik.',
                'Materi digital mudah diakses.',
                'Teknologi apa yang perlu ditingkatkan?',
            ]],
            ['Pelayanan Tata Usaha', 'Evaluasi pelayanan administrasi.', 'Pelayanan Sekolah', [
                'Petugas tata usaha melayani dengan ramah.',
                'Pelayanan administrasi dilakukan dengan cepat.',
                'Informasi administrasi mudah diperoleh.',
                'Petugas memberikan penjelasan dengan jelas.',
                'Apa saran kamu untuk pelayanan tata usaha?',
            ]],
            ['Pelayanan Guru dan Wali Kelas', 'Penilaian pelayanan guru dan wali kelas.', 'Pelayanan Sekolah', [
                'Guru mudah dihubungi ketika dibutuhkan.',
                'Wali kelas memperhatikan perkembangan siswa.',
                'Guru membantu siswa yang kesulitan.',
                'Guru memperlakukan siswa secara adil.',
                'Apa yang perlu ditingkatkan dari pelayanan guru?',
            ]],
            ['Pelayanan Bimbingan Konseling', 'Evaluasi pelayanan BK.', 'Pelayanan Sekolah', [
                'Layanan BK mudah diakses siswa.',
                'Guru BK memberikan arahan bermanfaat.',
                'Siswa mendapat kesempatan menyampaikan masalah.',
                'Pelayanan BK dilakukan dengan baik.',
                'Apa saran kamu untuk meningkatkan layanan BK?',
            ]],
            ['Kegiatan Ekstrakurikuler', 'Evaluasi kegiatan ekstrakurikuler.', 'Kegiatan Siswa', [
                'Kegiatan ekstrakurikuler menarik.',
                'Jadwal ekstrakurikuler sesuai waktu siswa.',
                'Pembina memberikan bimbingan.',
                'Fasilitas ekstrakurikuler memadai.',
                'Ekstrakurikuler apa yang ingin ditambahkan?',
            ]],
            ['Kegiatan Organisasi Siswa', 'Evaluasi organisasi siswa.', 'Kegiatan Siswa', [
                'Organisasi memiliki program bermanfaat.',
                'Kegiatan organisasi melibatkan banyak siswa.',
                'Organisasi mengembangkan kemampuan siswa.',
                'Kegiatan organisasi berjalan baik.',
                'Apa saran kamu untuk organisasi siswa?',
            ]],
            ['Kegiatan dan Acara Sekolah', 'Evaluasi acara sekolah.', 'Kegiatan Siswa', [
                'Acara sekolah menarik diikuti.',
                'Kegiatan sekolah memberikan pengalaman positif.',
                'Informasi kegiatan disampaikan dengan baik.',
                'Pelaksanaan acara berjalan tertib.',
                'Kegiatan apa yang ingin kamu adakan?',
            ]],
            ['Kepuasan terhadap Lingkungan Sekolah', 'Survei kepuasan lingkungan sekolah.', 'Kepuasan Siswa', [
                'Saya nyaman berada di lingkungan sekolah.',
                'Saya merasa aman selama di sekolah.',
                'Lingkungan mendukung kegiatan belajar.',
                'Saya senang menjadi bagian SMAKNIS.',
                'Apa yang perlu diperbaiki dari lingkungan sekolah?',
            ]],
            ['Kepuasan terhadap Pembelajaran', 'Survei kepuasan pembelajaran.', 'Kepuasan Siswa', [
                'Saya puas dengan proses pembelajaran.',
                'Jadwal pelajaran tersusun dengan baik.',
                'Guru membantu siswa mencapai hasil belajar.',
                'Tugas dan penilaian diberikan secara adil.',
                'Apa harapan kamu terhadap pembelajaran?',
            ]],
            ['Kepuasan terhadap Pelayanan Sekolah', 'Survei kepuasan pelayanan sekolah.', 'Kepuasan Siswa', [
                'Saya puas dengan pelayanan administrasi.',
                'Saya puas dengan pelayanan guru dan staf.',
                'Informasi sekolah disampaikan dengan jelas.',
                'Sekolah memperhatikan kebutuhan siswa.',
                'Apa masukan kamu untuk meningkatkan pelayanan?',
            ]],
        ];

        DB::transaction(function () use ($data, $adminId, $likert) {
            $berhasil = 0;
            $dilewati = 0;

            foreach ($data as [$judul, $deskripsi, $kategori, $soal]) {
                $ada = DB::table('surveys')
                    ->where('judul', $judul)
                    ->exists();

                if ($ada) {
                    $dilewati++;
                    continue;
                }

                $surveyId = DB::table('surveys')->insertGetId([
                    'judul' => $judul,
                    'deskripsi' => $deskripsi,
                    'kategori' => $kategori,
                    'status' => 'aktif',
                    'created_by' => $adminId,
                    'tanggal_mulai' => now()->toDateString(),
                    'tanggal_selesai' => now()->addMonth()->toDateString(),
                    'wajib_diisi' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($soal as $index => $teks) {
                    $essay = $index === 4;

                    $questionId = DB::table('questions')->insertGetId([
                        'survey_id' => $surveyId,
                        'teks' => $teks,
                        'type' => $essay ? 'essay' : 'likert',
                        'urutan' => $index + 1,
                        'archived_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    if (!$essay) {
                        foreach ($likert as [$label, $nilai]) {
                            DB::table('options')->insert([
                                'question_id' => $questionId,
                                'label' => $label,
                                'nilai' => $nilai,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }

                $berhasil++;
            }

            $this->command->info("Survei baru dibuat: {$berhasil}");
            $this->command->info("Survei dilewati: {$dilewati}");
        });

        $this->command->info('Pembuatan survei SMAKNIS selesai.');
    }
}
