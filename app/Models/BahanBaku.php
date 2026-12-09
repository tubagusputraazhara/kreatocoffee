<?php

namespace App\Models;

use App\Models\Concerns\HasKodeOtomatis;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory, HasKodeOtomatis;

    protected static string $kodePrefix = 'B';
    protected static int $kodePanjang = 3;

    // Tabel di-rename dari `bahanBaku` → `bahan_baku`
    // (lihat migration 2026_12_08_000002_rename_bahan_baku_table)
    protected $table = 'bahan_baku';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'nama_bahan',
        'kategori',
        'satuan',
        'harga',
        'stok',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok'  => 'integer',
    ];

    public function pembelian()
    {
        return $this->hasMany(PembelianBahanBaku::class, 'bahanBaku_id', 'id');
    }

    public function suppliers()
    {
        return $this->hasMany(Supplier::class, 'bahan_baku_id', 'id');
    }
}
