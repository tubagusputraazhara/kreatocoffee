<?php

/*
|--------------------------------------------------------------------------
| Pengaturan khusus aplikasi Kreato Coffee
|--------------------------------------------------------------------------
*/

return [

    // Jumlah meja yang bisa dipilih di kasir & halaman order QR
    'jumlah_meja' => (int) env('KREATO_JUMLAH_MEJA', 30),

    // Peran akun staf (kolom users.user_group).
    // - admin : pemilik & staf IT, mengatur semuanya lewat /admin (termasuk tampilan kasir & order pelanggan)
    // - kasir : karyawan, hanya halaman /kasir (input pesanan, proses pesanan, pembayaran)
    // Pelanggan tidak punya akun: cukup pesan dari meja lewat /order.
    'peran' => [
        'admin' => 'Admin (pemilik / staf IT)',
        'kasir' => 'Kasir (karyawan)',
    ],

    // Kategori menu yang tersedia di form admin.
    // Urutan ini juga urutan tampil di halaman order & kasir (minuman → makanan → manis);
    // kategori baru buatan admin tampil paling akhir.
    'kategori_menu' => [
        'Signature',
        'Espresso Based',
        'Non Coffee',
        'Special Tea',
        'Main Course',
        'Snacks',
        'Sweet Corner',
        'Spesial Day',
        'Others',
    ],

    // Akun admin pertama (dipakai AdminUserSeeder)
    'admin' => [
        'name'     => env('ADMIN_NAME', 'Administrator'),
        'email'    => env('ADMIN_EMAIL', 'admin@kreatocoffee.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // Kode akun COA yang dipakai jurnal otomatis (lihat CoaSeeder)
    'coa' => [
        'kas'               => '1-001',
        'persediaan_bahan'  => '1-004',
        'pendapatan'        => '4-001',
        'beban_gaji'        => '5-001',
        'beban_operasional' => '5-002',
    ],
];
