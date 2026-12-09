<?php

namespace App\Models;

use App\Services\JurnalService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';

    protected $fillable = [
        'kode_pemesanan',
        'nama_pemesan',
        'jenis_pemesanan',
        'no_meja',
        'no_wa',
        'email',
        'sumber',
        'total_harga',
        'status',
        'status_pesanan',
        'jurnal_dibuat',
        'catatan',
        'order_id',
        'snap_token',
        'payment_type',
        'transaction_status',
    ];

    protected $casts = [
        'total_harga'   => 'decimal:2',
        'jurnal_dibuat' => 'boolean',
    ];

    /** Awalan kode sementara, dipakai sebelum pesanan punya nomor (id) */
    private const KODE_SEMENTARA = 'TMP-';

    /**
     * Kode pesanan yang dibaca orang: ORD-<nomor>-<meja>.
     *   ORD-12-M7  → pesanan ke-12, meja 7
     *   ORD-13-BP  → pesanan ke-13, bawa pulang
     * Nomor = id pesanan (urut & tidak pernah berulang), jadi kode baru bisa dibuat
     * setelah pesanan tersimpan (lihat booted()). Tanggal sengaja tidak dimasukkan;
     * tampilkan created_at sebagai teks terpisah di bawah kode.
     * Pesanan lama tetap memakai kode lamanya (ORD-20261208143015-X7KD).
     */
    public static function formatKode(int $nomor, ?string $noMeja, ?string $jenis): string
    {
        $angkaMeja = preg_replace('/\D+/', '', (string) $noMeja);

        $meja = match (true) {
            $jenis === 'take_away' => 'BP',
            $angkaMeja !== ''      => 'M' . (int) $angkaMeja,
            default                => null,
        };

        return 'ORD-' . $nomor . ($meja ? '-' . $meja : '');
    }

    /**
     * Kode sementara yang unik. Diganti otomatis menjadi ORD-<nomor>-<meja>
     * begitu pesanan tersimpan. Dipertahankan untuk kode lama yang memanggilnya.
     */
    public static function generateKode(): string
    {
        return self::KODE_SEMENTARA . Str::ulid();
    }

    protected static function booted(): void
    {
        static::creating(function (Pemesanan $pemesanan) {
            if (blank($pemesanan->kode_pemesanan)) {
                $pemesanan->kode_pemesanan = self::generateKode();
            }
        });

        // Setelah id tersedia, ganti kode sementara dengan kode pendek
        static::created(function (Pemesanan $pemesanan) {
            if (str_starts_with((string) $pemesanan->kode_pemesanan, self::KODE_SEMENTARA)) {
                $pemesanan->kode_pemesanan = self::formatKode(
                    (int) $pemesanan->getKey(),
                    $pemesanan->no_meja,
                    $pemesanan->jenis_pemesanan,
                );
                $pemesanan->saveQuietly();
            }
        });
    }

    /**
     * ID transaksi khusus Midtrans. Midtrans menolak order_id yang pernah dipakai,
     * padahal nomor pesanan bisa mulai dari 1 lagi (database di-reset, atau beberapa
     * laptop memakai key sandbox yang sama). Karena itu diberi stempel waktu.
     * Tidak ditampilkan ke pelanggan maupun kasir; yang mereka lihat kode_pemesanan.
     */
    public function siapkanOrderIdMidtrans(): string
    {
        $this->forceFill([
            'order_id' => $this->kode_pemesanan . '-' . now()->format('ymdHis') . strtoupper(Str::random(2)),
        ])->save();

        return $this->order_id;
    }

    /** Cari pesanan dari kode yang tampil ATAU order_id Midtrans */
    public function scopeKodeAtauOrderId($query, string $kode)
    {
        return $query->where(fn ($q) => $q->where('kode_pemesanan', $kode)->orWhere('order_id', $kode));
    }

    /** order_id yang dipakai saat bertanya ke Midtrans (pesanan lama: sama dengan kodenya) */
    public function orderIdMidtrans(): string
    {
        return $this->order_id ?: $this->kode_pemesanan;
    }

    public function details()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_pemesanan', 'id_pemesanan');
    }

    /**
     * Hitung ulang total_harga dari detail pesanan.
     */
    public function hitungUlangTotal(): void
    {
        $total = (float) $this->details()->sum('subtotal');

        if ((float) $this->total_harga !== $total) {
            $this->forceFill(['total_harga' => $total])->saveQuietly();
        }
    }

    /**
     * Tandai pesanan LUNAS dan buat jurnal penjualan TEPAT SATU KALI.
     *
     * Aman dipanggil berkali-kali (callback Midtrans, polling status, tombol admin)
     * karena flag jurnal_dibuat di-update secara atomik.
     */
    public function tandaiLunas(array $atributTambahan = []): void
    {
        $this->forceFill(array_merge($atributTambahan, ['status' => 'lunas']))->save();

        $berhasilDikunci = DB::table($this->getTable())
            ->where($this->getKeyName(), $this->getKey())
            ->where('jurnal_dibuat', false)
            ->update(['jurnal_dibuat' => true]);

        if ($berhasilDikunci === 0) {
            return; // jurnal sudah pernah dibuat
        }

        $this->jurnal_dibuat = true;
        $this->syncOriginalAttribute('jurnal_dibuat');

        try {
            JurnalService::jurnalPenjualan($this);
        } catch (\Throwable $e) {
            // Kembalikan flag supaya jurnal bisa dibuat ulang setelah COA diperbaiki
            DB::table($this->getTable())
                ->where($this->getKeyName(), $this->getKey())
                ->update(['jurnal_dibuat' => false]);
            $this->jurnal_dibuat = false;
            $this->syncOriginalAttribute('jurnal_dibuat');

            report($e);
        }
    }

    /** Urutan proses pesanan di bar: diproses → diantarkan → selesai */
    public const ALUR_STATUS = ['diproses' => 'diantarkan', 'diantarkan' => 'selesai'];

    /**
     * Majukan status pesanan satu langkah. Hanya untuk pesanan yang sudah lunas.
     * Mengembalikan false jika tidak bisa dimajukan (belum bayar, batal, atau sudah selesai).
     */
    public function lanjutkanStatus(): bool
    {
        $berikutnya = self::ALUR_STATUS[$this->status_pesanan ?? 'diproses'] ?? null;

        if ($this->status !== 'lunas' || $berikutnya === null) {
            return false;
        }

        // Update bersyarat: dua kasir yang menekan tombol bersamaan tidak melompati status
        $berhasil = static::whereKey($this->getKey())
            ->where('status_pesanan', $this->status_pesanan)
            ->update(['status_pesanan' => $berikutnya]);

        if ($berhasil) {
            $this->status_pesanan = $berikutnya;
            $this->syncOriginalAttribute('status_pesanan');
        }

        return (bool) $berhasil;
    }
}
