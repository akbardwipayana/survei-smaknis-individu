<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('alamat_kampung')->nullable();
            $table->string('alamat_rt', 10)->nullable();
            $table->string('alamat_rw', 10)->nullable();
            $table->string('alamat_desa')->nullable();
            $table->string('alamat_kecamatan')->nullable();
            $table->string('alamat_kabupaten')->nullable();
            $table->string('alamat_provinsi')->nullable();
            $table->string('alamat_kode_pos', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'alamat_kampung',
                'alamat_rt',
                'alamat_rw',
                'alamat_desa',
                'alamat_kecamatan',
                'alamat_kabupaten',
                'alamat_provinsi',
                'alamat_kode_pos',
            ]);
        });
    }
};