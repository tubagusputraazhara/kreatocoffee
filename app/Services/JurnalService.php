<?php

namespace App\Services;

use App\Models\Coa;
use App\Models\DetailJurnalUmum;
use App\Models\JurnalUmum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JurnalService
{
    /**
     * Nomor jurnal unik, contoh: JU-20261208143015-A1B2
     */
    public static function generateNomorJurnal(): string
    {
        do {
            $nomor = 'JU-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
        } while (JurnalUmum::where('nomor_jurnal', $nomor)->exists());

        return $nomor;
    }

    private static function coa(string $jenis): int
    {
        $kodeAkun = config("kreato.coa.{$jenis}");
        $coa      = Coa::where('kode_akun', $kodeAkun)->first();

        if (! $coa) {
            throw new \RuntimeException(
                "COA dengan kode '{$kodeAkun}' tidak ditemukan. Jalankan: php artisan db:seed --class=CoaSeeder"
            );
        }

        return $coa->id_coa;
    }

    public static function createJurnal($tanggal, string $keterangan, array $details = [], ?string $ref = null): JurnalUmum
    {
        return DB::transaction(function () use ($tanggal, $keterangan, $details, $ref) {
            $jurnal = JurnalUmum::create([
                'nomor_jurnal'   => self::generateNomorJurnal(),
                'tanggal_jurnal' => $tanggal,
                'keterangan'     => $keterangan,
                'ref'            => $ref,
            ]);

            foreach ($details as $detail) {
                DetailJurnalUmum::create([
                    'id_jurnal' => $jurnal->id_jurnal,
                    'id_coa'    => $detail['id_coa'],
                    'debit'     => $detail['debit'],
                    'kredit'    => $detail['kredit'],
                ]);
            }

            return $jurnal;
        });
    }

    public static function jurnalPenjualan($pemesanan): JurnalUmum
    {
        return self::createJurnal(
            now(),
            'Penjualan #' . $pemesanan->kode_pemesanan,
            [
                ['id_coa' => self::coa('kas'), 'debit' => $pemesanan->total_harga, 'kredit' => 0],
                ['id_coa' => self::coa('pendapatan'), 'debit' => 0, 'kredit' => $pemesanan->total_harga],
            ],
            $pemesanan->kode_pemesanan
        );
    }

    public static function jurnalPembelian($pembelian): JurnalUmum
    {
        return self::createJurnal(
            $pembelian->tgl ?? now(),
            'Pembelian Bahan Baku #' . $pembelian->no_faktur,
            [
                ['id_coa' => self::coa('persediaan_bahan'), 'debit' => $pembelian->total_harga, 'kredit' => 0],
                ['id_coa' => self::coa('kas'), 'debit' => 0, 'kredit' => $pembelian->total_harga],
            ],
            $pembelian->no_faktur
        );
    }

    public static function jurnalPenggajian($penggajian): JurnalUmum
    {
        return self::createJurnal(
            $penggajian->tanggal_bayar ?? now(),
            'Penggajian ' . $penggajian->id_penggajian,
            [
                ['id_coa' => self::coa('beban_gaji'), 'debit' => $penggajian->gaji_bersih, 'kredit' => 0],
                ['id_coa' => self::coa('kas'), 'debit' => 0, 'kredit' => $penggajian->gaji_bersih],
            ],
            $penggajian->id_penggajian
        );
    }

    public static function jurnalOperasional($operasional): JurnalUmum
    {
        return self::createJurnal(
            $operasional->tgl_biaya ?? now(),
            'Biaya Operasional - ' . $operasional->nama_biaya,
            [
                ['id_coa' => self::coa('beban_operasional'), 'debit' => $operasional->jumlah_biaya, 'kredit' => 0],
                ['id_coa' => self::coa('kas'), 'debit' => 0, 'kredit' => $operasional->jumlah_biaya],
            ],
            'BOP-' . $operasional->id_biaya
        );
    }
}
