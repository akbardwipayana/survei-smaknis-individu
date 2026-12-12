<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('violations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('survey_id')
                ->constrained('surveys')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('status_penanganan')->default('menunggu');
            $table->string('jenis_sanksi')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('terdeteksi_pada')->nullable();

            $table->timestamps();

            // Satu siswa hanya memiliki satu catatan pelanggaran
            // untuk satu survei yang sama.
            $table->unique(['survey_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violations');
    }
};