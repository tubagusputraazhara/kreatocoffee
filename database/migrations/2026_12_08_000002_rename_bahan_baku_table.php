<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Nama tabel `bahanBaku` (camelCase) bermasalah saat pindah server:
 * MySQL Windows/XAMPP menyimpannya sebagai `bahanbaku`, sedangkan MySQL Linux
 * (hosting) case-sensitive → "Table 'bahanBaku' doesn't exist".
 * Diseragamkan menjadi `bahan_baku`. Foreign key ikut terupdate otomatis.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bahan_baku')) {
            return;
        }

        $namaLama = collect(DB::select('SHOW TABLES'))
            ->map(fn ($row) => array_values((array) $row)[0])
            ->first(fn ($nama) => strtolower($nama) === 'bahanbaku');

        if ($namaLama) {
            DB::statement("RENAME TABLE `{$namaLama}` TO `bahan_baku`");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bahan_baku')) {
            DB::statement('RENAME TABLE `bahan_baku` TO `bahanBaku`');
        }
    }
};
