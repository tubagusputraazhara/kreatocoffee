<?php

namespace App\Models;

use App\Models\Concerns\HasKodeOtomatis;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasKodeOtomatis;

    protected static string $kodePrefix = 'M';
    protected static int $kodePanjang = 3;

    protected $table = 'menu';

    protected $primaryKey = 'id_menu';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_menu',
        'nama_menu',
        'harga',
        'kategori',
        'tersedia',
        'gambar',
        'deskripsi',
    ];

    protected $casts = [
        'harga'    => 'decimal:2',
        'tersedia' => 'boolean',
    ];

    /**
     * Jenis menu dari kategorinya (kategori diisi bebas oleh admin):
     * 'kopi', 'non-kopi', atau 'makanan'. Dipakai untuk warna label & foto cadangan.
     * Makanan dicek lebih dulu supaya mis. "Steak" tidak terbaca "tea".
     */
    public static function jenisDari(?string $kategori): string
    {
        $k = Str::lower((string) $kategori);

        return match (true) {
            Str::contains($k, ['makan', 'snack', 'food', 'roti', 'bread', 'pastry', 'dessert', 'cake', 'kue', 'camilan',
                'nasi', 'mie', 'main', 'course', 'sweet', 'toast', 'steak']) => 'makanan',
            Str::contains($k, ['non', 'teh', 'tea', 'matcha', 'milk', 'jus', 'juice', 'soda', 'cokelat', 'coklat',
                'chocolate', 'mocktail', 'squash']) => 'non-kopi',
            default => 'kopi',
        };
    }

    public function getJenisAttribute(): string
    {
        return self::jenisDari($this->kategori);
    }

    /**
     * Foto cadangan per jenis untuk menu yang belum diberi foto oleh admin
     * (public/images/menu, ikut ter-push). Foto dari Unsplash (Unsplash License,
     * bebas dipakai): kopi © Nathan Dumlao, non-kopi © TeaCora Rooibos,
     * makanan © Jojo Yuen.
     */
    public function getGambarCadanganUrlAttribute(): string
    {
        return asset('images/menu/' . $this->jenis . '.jpg');
    }

    /** Foto menu: unggahan admin, atau foto cadangan sesuai jenisnya */
    public function getGambarUrlAttribute(): string
    {
        return $this->gambar ? asset('storage/' . $this->gambar) : $this->gambar_cadangan_url;
    }

    /**
     * Kelompokkan menu per kategori, urut seperti daftar config('kreato.kategori_menu')
     * (minuman → makanan → manis). Kategori di luar daftar tampil paling akhir, urut abjad.
     *
     * @param  \Illuminate\Support\Collection<int, Menu>  $menus
     */
    public static function kelompokPerKategori(Collection $menus): Collection
    {
        $urutan = array_flip(config('kreato.kategori_menu', []));

        return $menus->sortBy('nama_menu')->groupBy('kategori')
            ->sortBy(fn ($items, $kategori) => [$urutan[$kategori] ?? PHP_INT_MAX, $kategori]);
    }

    /** Hanya menu yang tidak ditandai habis oleh admin */
    public function scopeTersedia($query)
    {
        return $query->where('tersedia', true);
    }

    /**
     * 1 Menu bisa muncul di banyak detail pemesanan
     */
    public function details()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_menu', 'id_menu');
    }
}
