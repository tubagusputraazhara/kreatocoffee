<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;

/**
 * Generate primary key berformat PREFIX + angka (contoh: KYN01, JBN02, M003).
 *
 * Model yang memakai trait ini wajib mendefinisikan:
 *   protected static string $kodePrefix = 'KYN';
 *   protected static int    $kodePanjang = 2;   // panjang angka (zero padded)
 *
 * Nomor berikutnya diambil dari angka TERBESAR yang sudah ada (bukan count()),
 * sehingga tidak bentrok walaupun ada data yang dihapus.
 */
trait HasKodeOtomatis
{
    public static function bootHasKodeOtomatis(): void
    {
        static::creating(function ($model) {
            $key = $model->getKeyName();

            if (empty($model->{$key})) {
                $model->{$key} = static::kodeBerikutnya();
            }
        });
    }

    public static function kodeBerikutnya(): string
    {
        $model  = new static();
        $prefix = static::$kodePrefix;
        $key    = $model->getKeyName();
        $start  = strlen($prefix) + 1;

        $max = (int) DB::table($model->getTable())
            ->where($key, 'like', $prefix . '%')
            ->selectRaw("MAX(CAST(SUBSTRING({$key}, {$start}) AS UNSIGNED)) as nomor")
            ->value('nomor');

        return $prefix . str_pad((string) ($max + 1), static::$kodePanjang, '0', STR_PAD_LEFT);
    }
}
