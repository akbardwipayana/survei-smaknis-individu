<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        $kategoriAwal = [
            'Fasilitas Sekolah',
            'Pembelajaran',
            'Pelayanan Sekolah',
            'Kegiatan Siswa',
            'Kepuasan Siswa',
            'Kebersihan Lingkungan',
            'Keamanan Sekolah',
            'Kedisiplinan Siswa',
            'Kesehatan Siswa',
            'Ekstrakurikuler',
            'Perpustakaan',
            'Teknologi Pendidikan',
            'Bimbingan Konseling',
            'Hubungan Sosial',
            'Organisasi Siswa',
            'Praktik Kerja Lapangan (PKL)',
            'Pengembangan Karier',
            'Kantin Sekolah',
            'Lingkungan Belajar',
            'Prestasi Siswa',
            'Komunikasi Sekolah',
            'Administrasi Sekolah',
            'Kesejahteraan Siswa',
            'Evaluasi Sekolah',
            'Budaya Sekolah',
        ];

        foreach ($kategoriAwal as $nama) {
            DB::table('categories')->insert([
                'nama' => $nama,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};