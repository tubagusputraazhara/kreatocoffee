<?php

namespace App\Models;

use App\Models\Concerns\HasKodeOtomatis;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
    use HasFactory, HasKodeOtomatis;

    protected static string $kodePrefix = 'GJI';
    protected static int $kodePanjang = 2;

    protected $primaryKey = 'id_penggajian';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_penggajian',
        'id_karyawan',
        'bulan',
        'tahun',
        'gaji_pokok',
        'tunjangan',
        'potongan',
        'gaji_bersih',
        'status',
        'tanggal_bayar',
        'keterangan',
    ];

    protected $casts = [
        'bulan'         => 'integer',
        'tahun'         => 'integer',
        'gaji_pokok'    => 'decimal:2',
        'tunjangan'     => 'decimal:2',
        'potongan'      => 'decimal:2',
        'gaji_bersih'   => 'decimal:2',
        'tanggal_bayar' => 'date',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }

    /**
     * Gaji bersih selalu dihitung ulang di server sebelum disimpan.
     */
    protected static function booted(): void
    {
        static::saving(function (Penggajian $penggajian) {
            $penggajian->gaji_bersih =
                ((float) $penggajian->gaji_pokok + (float) $penggajian->tunjangan) - (float) $penggajian->potongan;
        });
    }

    /**
     * Nama bulan dalam Bahasa Indonesia
     */
    public static function namaBulan(): array
    {
        return [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }
}
