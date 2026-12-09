<?php

namespace App\Models;

use App\Models\Concerns\HasKodeOtomatis;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory, HasKodeOtomatis;

    protected static string $kodePrefix = 'JBN';
    protected static int $kodePanjang = 2;

    // Nama tabel sesuai migration 2026_05_13_044251_create_jabatans_table
    protected $table = 'jabatan';

    protected $primaryKey = 'id_jabatan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_jabatan',
        'jabatan',
        'gaji_pokok',
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2',
    ];

    /**
     * Karyawan menyimpan NAMA jabatan (kolom karyawans.jabatan), bukan id.
     */
    public function karyawans()
    {
        return $this->hasMany(Karyawan::class, 'jabatan', 'jabatan');
    }
}
