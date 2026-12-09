<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal wajib untuk aplikasi.
     * Jalankan: php artisan db:seed --force
     */
    public function run(): void
    {
        $this->call([
            CoaSeeder::class,
            AdminUserSeeder::class,
            MenuSeeder::class, // menu awal + foto; menu yang sudah ada tidak diubah
        ]);
    }
}
