<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ID login staf (mis. ADM001 untuk admin, KSR001 untuk kasir).
 * Di halaman /login staf bisa masuk memakai email ATAU ID ini.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'id_login')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('id_login', 30)->nullable()->unique()->after('email');
            });
        }

        // Isi ID untuk akun yang sudah ada
        $nomor = ['admin' => 0, 'kasir' => 0];

        foreach (DB::table('users')->whereNull('id_login')->orderBy('id')->get() as $user) {
            $peran  = $user->user_group === 'admin' ? 'admin' : 'kasir';
            $prefix = $peran === 'admin' ? 'ADM' : 'KSR';

            do {
                $nomor[$peran]++;
                $id = $prefix . str_pad((string) $nomor[$peran], 3, '0', STR_PAD_LEFT);
            } while (DB::table('users')->where('id_login', $id)->exists());

            DB::table('users')->where('id', $user->id)->update(['id_login' => $id]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'id_login')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['id_login']);
                $table->dropColumn('id_login');
            });
        }
    }
};
