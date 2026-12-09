<?php

namespace App\Models;

use App\Models\Concerns\HasKodeOtomatis;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory, HasKodeOtomatis;

    protected static string $kodePrefix = 'P';
    protected static int $kodePanjang = 3;

    protected $table = 'pelanggan';

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'nama_pelanggan',
        'no_hp',
    ];
}
