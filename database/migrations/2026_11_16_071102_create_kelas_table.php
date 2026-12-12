<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 50);
            $table->foreignId('jurusan_id')
                ->constrained('jurusans')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['nama_kelas', 'jurusan_id'],
                'kelas_nama_jurusan_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};