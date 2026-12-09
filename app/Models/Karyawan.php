<?php

namespace App\Models;

use App\Models\Concerns\HasKodeOtomatis;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory, HasKodeOtomatis;

    protected static string $kodePrefix = 'KYN';
    protected static int $kodePanjang = 2;

    protected $primaryKey = 'id_karyawan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_karyawan',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'jabatan',
        'alamat',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi ke master data Jabatan (dicocokkan lewat nama jabatan)
    public function jabatanRelasi()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan', 'jabatan');
    }

    public function penggajians()
    {
        return $this->hasMany(Penggajian::class, 'id_karyawan', 'id_karyawan');
    }
}
