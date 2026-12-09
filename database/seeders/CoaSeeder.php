<?php

namespace Database\Seeders;

use App\Models\Coa;
use Illuminate\Database\Seeder;

/**
 * Akun-akun COA minimal yang WAJIB ada agar jurnal otomatis berjalan
 * (penjualan, pembelian bahan baku, penggajian, biaya operasional).
 * Aman dijalankan berulang kali (tidak membuat duplikat).
 */
class CoaSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['1-001', 'Kas',                      'Aset',       'Debit',  'Kas dan setara kas café'],
            ['1-002', 'Bank',                     'Aset',       'Debit',  'Saldo rekening bank / payment gateway'],
            ['1-004', 'Persediaan Bahan Baku',    'Aset',       'Debit',  'Persediaan bahan baku kopi & makanan'],
            ['2-001', 'Utang Usaha',              'Kewajiban',  'Kredit', 'Utang kepada supplier'],
            ['3-001', 'Modal Pemilik',            'Modal',      'Kredit', 'Modal disetor pemilik'],
            ['4-001', 'Pendapatan Penjualan',     'Pendapatan', 'Kredit', 'Pendapatan dari penjualan menu'],
            ['5-001', 'Beban Gaji',               'Beban',      'Debit',  'Beban gaji karyawan'],
            ['5-002', 'Beban Operasional',        'Beban',      'Debit',  'Listrik, air, gas, dan biaya operasional lain'],
        ];

        foreach ($akun as [$kode, $nama, $kategori, $jenis, $deskripsi]) {
            Coa::firstOrCreate(
                ['kode_akun' => $kode],
                [
                    'nama_akun'      => $nama,
                    'kategori_akun'  => $kategori,
                    'jenis_akun'     => $jenis,
                    'saldo_normal'   => 0,
                    'deskripsi'      => $deskripsi,
                    'tanggal_dibuat' => now()->toDateString(),
                    'status_akun'    => 'Aktif',
                ]
            );
        }
    }
}
