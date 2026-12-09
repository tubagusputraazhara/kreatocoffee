<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan toko (key-value) yang diatur admin di menu "Pengaturan Toko".
 *
 * Pemakaian: Pengaturan::jumlahMeja(), Pengaturan::metodeKasir(), Pengaturan::orderOnlineDibuka()
 */
class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'kunci';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['kunci', 'nilai'];

    private const CACHE_KEY = 'kreato.pengaturan';

    /** Metode bayar yang bisa dipakai di kasir */
    public const METODE_KASIR = [
        'cash'  => 'Tunai',
        'qris'  => 'QRIS',
        'debit' => 'Kartu (debit/kredit)',
    ];

    /** Cara bayar yang bisa dipilih pelanggan yang memesan dari meja */
    public const METODE_ORDER = [
        'online' => 'Bayar online (QRIS, e-wallet, kartu)',
        'kasir'  => 'Bayar di kasir',
    ];

    /** Nilai bawaan jika admin belum pernah menyimpan pengaturan */
    public static function bawaan(): array
    {
        return [
            'jumlah_meja'        => (int) config('kreato.jumlah_meja', 30),
            'metode_kasir'       => array_keys(self::METODE_KASIR),
            'metode_order'       => array_keys(self::METODE_ORDER),
            'order_online_buka'  => true,
            'pesan_order_tutup'  => 'Pemesanan online sedang tutup. Silakan pesan langsung di kasir.',
        ];
    }

    public static function semua(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $tersimpan = Schema::hasTable('pengaturan')
                ? static::query()->pluck('nilai', 'kunci')
                    ->map(fn ($nilai) => json_decode((string) $nilai, true))
                    ->all()
                : [];

            return array_merge(self::bawaan(), array_filter($tersimpan, fn ($v) => $v !== null));
        });
    }

    public static function ambil(string $kunci, mixed $default = null): mixed
    {
        return self::semua()[$kunci] ?? $default;
    }

    public static function simpan(array $nilai): void
    {
        foreach ($nilai as $kunci => $isi) {
            static::updateOrCreate(['kunci' => $kunci], ['nilai' => json_encode($isi)]);
        }

        Cache::forget(self::CACHE_KEY);
    }

    // ---------- Pintasan yang dipakai kasir & halaman order ----------

    public static function jumlahMeja(): int
    {
        return max(1, (int) self::ambil('jumlah_meja', 30));
    }

    /** @return array<int, string> contoh: ['Meja 1', 'Meja 2', ...] */
    public static function daftarMeja(): array
    {
        return array_map(fn ($i) => 'Meja ' . $i, range(1, self::jumlahMeja()));
    }

    /** @return array<int, string> kode metode yang aktif, mis. ['cash', 'qris'] */
    public static function metodeKasir(): array
    {
        $aktif = array_values(array_intersect(array_keys(self::METODE_KASIR), (array) self::ambil('metode_kasir', [])));

        return $aktif ?: ['cash']; // tunai selalu jadi cadangan agar kasir tidak terkunci
    }

    /** @return array<int, string> mis. ['online', 'kasir'] */
    public static function metodeOrderPelanggan(): array
    {
        $aktif = array_values(array_intersect(array_keys(self::METODE_ORDER), (array) self::ambil('metode_order', [])));

        return $aktif ?: ['kasir'];
    }

    public static function orderOnlineDibuka(): bool
    {
        return (bool) self::ambil('order_online_buka', true);
    }

    public static function pesanOrderTutup(): string
    {
        return (string) self::ambil('pesan_order_tutup', self::bawaan()['pesan_order_tutup']);
    }
}
