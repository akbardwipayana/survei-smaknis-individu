<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_category_access', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->unique()
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->timestamps();
        });

        // Lima kategori awal yang tersedia untuk Guru.
        $kategoriAwal = [
            'Fasilitas Sekolah',
            'Pembelajaran',
            'Pelayanan Sekolah',
            'Kegiatan Siswa',
            'Kepuasan Siswa',
        ];

        $categories = DB::table('categories')
            ->whereIn('nama', $kategoriAwal)
            ->whereNull('deleted_at')
            ->get(['id', 'nama']);

        $sekarang = now();

        foreach ($categories as $category) {
            DB::table('guru_category_access')->insert([
                'category_id' => $category->id,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_category_access');
    }
};