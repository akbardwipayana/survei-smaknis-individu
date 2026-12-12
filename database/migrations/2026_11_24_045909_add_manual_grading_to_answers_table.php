<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->decimal('nilai_manual', 5, 2)->nullable()->after('teks');
            $table->text('catatan_penilaian')->nullable()->after('nilai_manual');

            $table->foreignId('dinilai_oleh')
                ->nullable()
                ->after('catatan_penilaian')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('dinilai_pada')->nullable()->after('dinilai_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->dropForeign(['dinilai_oleh']);

            $table->dropColumn([
                'nilai_manual',
                'catatan_penilaian',
                'dinilai_oleh',
                'dinilai_pada',
            ]);
        });
    }
};