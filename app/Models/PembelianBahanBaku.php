<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PembelianBahanBaku extends Model
{
    use HasFactory;

    protected $table = 'pembelian_bahan_bakus';

    protected $fillable = [
        'no_faktur',
        'tgl',
        'bahanBaku_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
    ];

    protected $casts = [
        'tgl'          => 'datetime',
        'jumlah'       => 'integer',
        'harga_satuan' => 'decimal:2',
        'total_harga'  => 'decimal:2',
    ];

    public static function getKodeFaktur(): string
    {
        $max = (int) DB::table('pembelian_bahan_bakus')
            ->selectRaw("MAX(CAST(SUBSTRING(no_faktur, 4) AS UNSIGNED)) as nomor")
            ->value('nomor');

        return 'PB-' . str_pad((string) ($max + 1), 7, '0', STR_PAD_LEFT);
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class, 'bahanBaku_id', 'id');
    }

    protected static function booted(): void
    {
        static::creating(function (self $pembelian) {
            if (empty($pembelian->no_faktur)) {
                $pembelian->no_faktur = static::getKodeFaktur();
            }

            // Total selalu dihitung ulang di server
            $pembelian->total_harga = (float) $pembelian->jumlah * (float) $pembelian->harga_satuan;
        });

        static::updating(function (self $pembelian) {
            $pembelian->total_harga = (float) $pembelian->jumlah * (float) $pembelian->harga_satuan;
        });

        // Saat pembelian DIBUAT → stok bertambah
        static::created(function (self $pembelian) {
            BahanBaku::whereKey($pembelian->bahanBaku_id)->increment('stok', $pembelian->jumlah);
        });

        // Saat pembelian DIEDIT → sesuaikan stok
        static::updated(function (self $pembelian) {
            $jumlahLama = (int) $pembelian->getOriginal('jumlah');
            $bahanLama  = $pembelian->getOriginal('bahanBaku_id');

            if ($bahanLama !== $pembelian->bahanBaku_id) {
                BahanBaku::whereKey($bahanLama)->decrement('stok', $jumlahLama);
                BahanBaku::whereKey($pembelian->bahanBaku_id)->increment('stok', $pembelian->jumlah);

                return;
            }

            $selisih = $pembelian->jumlah - $jumlahLama;

            if ($selisih > 0) {
                BahanBaku::whereKey($pembelian->bahanBaku_id)->increment('stok', $selisih);
            } elseif ($selisih < 0) {
                BahanBaku::whereKey($pembelian->bahanBaku_id)->decrement('stok', abs($selisih));
            }
        });

        // Saat pembelian DIHAPUS → stok dikurangi kembali
        static::deleted(function (self $pembelian) {
            BahanBaku::whereKey($pembelian->bahanBaku_id)->decrement('stok', $pembelian->jumlah);
        });
    }
}
