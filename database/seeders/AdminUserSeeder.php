<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Membuat akun admin pertama.
 *
 * Isi ADMIN_EMAIL & ADMIN_PASSWORD di .env sebelum menjalankan seeder.
 * Jika ADMIN_PASSWORD kosong, password acak dibuat & ditampilkan SEKALI di terminal.
 * Jika email sudah terdaftar, akun tidak diubah.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('kreato.admin.email');

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Akun admin {$email} sudah ada, dilewati.");

            return;
        }

        $password = config('kreato.admin.password') ?: Str::password(12, symbols: false);

        User::create([
            'name'       => config('kreato.admin.name'),
            'email'      => $email,
            'password'   => $password,
            'user_group' => 'admin',
        ]);

        $this->command?->warn("Akun admin dibuat → email: {$email}");

        if (! config('kreato.admin.password')) {
            $this->command?->warn("Password acak: {$password}  (SEGERA catat & ganti)");
        }
    }
}
