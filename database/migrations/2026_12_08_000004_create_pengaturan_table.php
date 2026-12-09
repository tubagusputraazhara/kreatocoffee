<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan toko yang diatur admin dari panel /admin dan memengaruhi
 * tampilan kasir & halaman order pelanggan (jumlah meja, metode bayar, buka/tutup order).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pengaturan')) {
            Schema::create('pengaturan', function (Blueprint $table) {
                $table->string('kunci', 100)->primary();
                $table->text('nilai')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('menu', 'tersedia')) {
            Schema::table('menu', function (Blueprint $table) {
                // false = "habis": disembunyikan dari kasir & halaman order pelanggan
                $table->boolean('tersedia')->default(true)->after('kategori');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');

        if (Schema::hasColumn('menu', 'tersedia')) {
            Schema::table('menu', function (Blueprint $table) {
                $table->dropColumn('tersedia');
            });
        }
    }
};
