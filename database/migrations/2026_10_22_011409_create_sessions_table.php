<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Tabel sessions sudah dibuat oleh migrasi users.
     * Migrasi ini dipertahankan agar riwayat migrasi tetap utuh.
     */
    public function up(): void
    {
        //
    }

    /**
     * Tidak menghapus sessions karena tabel tersebut
     * dimiliki oleh migrasi create_users_table.
     */
    public function down(): void
    {
        //
    }
};
