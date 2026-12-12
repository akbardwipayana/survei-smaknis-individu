<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('saran_masukans', function (Blueprint $table) {
            $table->string('jenis_pengajuan', 30)
                ->default('masukan')
                ->after('kategori');

            $table->string('kategori_survei', 100)
                ->nullable()
                ->after('jenis_pengajuan');

            $table->index('jenis_pengajuan');
        });
    }

    public function down(): void
    {
        Schema::table('saran_masukans', function (Blueprint $table) {
            $table->dropIndex(['jenis_pengajuan']);
            $table->dropColumn([
                'jenis_pengajuan',
                'kategori_survei',
            ]);
        });
    }
};