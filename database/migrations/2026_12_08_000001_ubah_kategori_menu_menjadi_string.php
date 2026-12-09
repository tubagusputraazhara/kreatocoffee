<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Kolom menu.kategori awalnya ENUM('Makanan','Minuman'), padahal form admin
 * menawarkan kategori lain (Espresso Based, Signature, dll) sehingga simpan
 * menu baru GAGAL. Diubah menjadi VARCHAR agar kategori bisa bebas.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE menu MODIFY kategori VARCHAR(50) NOT NULL");
    }

    public function down(): void
    {
        // Tidak dikembalikan ke ENUM karena data kategori baru akan hilang.
    }
};
