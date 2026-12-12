<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notif_keamanan')->default(true);
            $table->boolean('notif_aktivitas')->default(true);
            $table->boolean('notif_survei')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'notif_keamanan',
                'notif_aktivitas',
                'notif_survei',
            ]);
        });
    }
};