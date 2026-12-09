<?php

namespace App\Services;

use App\Models\Pemesanan;
use Barryvdh\DomPDF\PDF;
use Illuminate\Support\Facades\URL;

/**
 * Struk pesanan untuk pelanggan (halaman "pesanan berhasil"):
 * PDF yang bisa diunduh, dan teks + tautan untuk dibagikan (mis. ke WhatsApp).
 */
class StrukPesanan
{
    /** Lebar kertas struk 80 mm, dalam point (1 mm = 2,8346 pt) */
    private const LEBAR = 226.77;

    /**
     * Tautan struk yang ditandatangani: kode pesanan saja tidak cukup untuk membuka
     * struk orang lain, karena tanda tangannya hanya dibuat oleh server.
     */
    public static function url(Pemesanan $pemesanan, bool $unduh = false): string
    {
        return URL::signedRoute('order.struk', array_filter([
            'kode'  => $pemesanan->kode_pemesanan,
            'unduh' => $unduh ? 1 : null,
        ]));
    }

    public static function namaFile(Pemesanan $pemesanan): string
    {
        return 'struk-' . $pemesanan->kode_pemesanan . '.pdf';
    }

    /** Status pembayaran yang dicetak di struk */
    public static function status(Pemesanan $pemesanan): string
    {
        return match ($pemesanan->status) {
            'lunas'       => 'Lunas',
            'batal'       => 'Dibatalkan',
            default       => 'Belum dibayar',
        };
    }

    /** Cara bayar yang dicetak di struk */
    public static function caraBayar(Pemesanan $pemesanan): string
    {
        if ($pemesanan->status !== 'lunas') {
            return $pemesanan->snap_token ? 'Online' : 'Bayar di kasir';
        }

        return match ($pemesanan->payment_type) {
            'cash'          => 'Tunai',
            'qris'          => 'QRIS',
            'debit'         => 'Kartu debit/kredit',
            'gopay'         => 'GoPay',
            'shopeepay'     => 'ShopeePay',
            'bank_transfer' => 'Transfer bank',
            'echannel'      => 'Mandiri Bill',
            'credit_card'   => 'Kartu kredit/debit',
            null, ''        => $pemesanan->snap_token ? 'Online' : 'Tunai',
            default         => 'Online',
        };
    }

    public static function pdf(Pemesanan $pemesanan): PDF
    {
        $pemesanan->loadMissing('details');

        $html = view('pdf.struk', [
            'p'         => $pemesanan,
            'status'    => self::status($pemesanan),
            'caraBayar' => self::caraBayar($pemesanan),
            // Logo bintang yang sama dengan favicon (DomPDF tidak membaca <svg> langsung)
            'logo'      => 'data:image/svg+xml;base64,' . base64_encode((string) file_get_contents(public_path('favicon.svg'))),
        ])->render();

        // Struk = satu kertas panjang. Dirender sekali di kertas tinggi untuk mengukur
        // tinggi isinya, lalu dirender ulang dengan tinggi pas (tanpa sisa kosong / halaman 2).
        $tinggi = self::ukurTinggi($html) ?? (330 + 30 * $pemesanan->details->count());

        return self::buatPdf($html, $tinggi)
            // Hanya huruf yang dipakai yang ikut disimpan: file jadi kecil, ringan dikirim lewat WhatsApp
            ->setOption('isFontSubsettingEnabled', true);
    }

    private static function buatPdf(string $html, float $tinggi): PDF
    {
        return app('dompdf.wrapper')->loadHTML($html)->setPaper([0, 0, self::LEBAR, $tinggi]);
    }

    private static function ukurTinggi(string $html): ?float
    {
        try {
            $uji = self::buatPdf($html, 5000);

            // Catat bagian paling bawah dari isi struk selagi dirender (setelah render,
            // DomPDF membuang data posisinya). html/body diabaikan karena setinggi kertas.
            $bawah = 0;
            $uji->getDomPDF()->setCallbacks([[
                'event' => 'end_frame',
                'f'     => function ($frame) use (&$bawah) {
                    if (in_array($frame->get_node()->nodeName, ['html', 'body', '#document'], true)) {
                        return;
                    }
                    $kotak = $frame->get_border_box();
                    $bawah = max($bawah, (float) $kotak['y'] + (float) $kotak['h']);
                },
            ]]);
            $uji->render();

            // + margin bawah halaman (14pt) + sedikit ruang
            return $bawah > 0 ? ceil($bawah + 24) : null;
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
    }

    /** Teks singkat untuk dibagikan (WhatsApp mendukung *tebal*) */
    public static function teks(Pemesanan $pemesanan, string $url): string
    {
        $pemesanan->loadMissing('details');
        $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');

        $baris = [
            '*Struk Kreato Coffee*',
            'Kode: ' . $pemesanan->kode_pemesanan,
            $pemesanan->created_at->translatedFormat('j F Y, H.i'),
            'Nama: ' . $pemesanan->nama_pemesan . ($pemesanan->no_meja ? ' (' . $pemesanan->no_meja . ')' : ''),
            '',
        ];

        foreach ($pemesanan->details as $item) {
            $baris[] = $item->qty . '× ' . $item->nama_menu . ' — ' . $rp($item->subtotal);
        }

        $baris[] = '';
        $baris[] = '*Total: ' . $rp($pemesanan->total_harga) . '* (' . self::status($pemesanan) . ')';
        $baris[] = '';
        $baris[] = 'Lihat struk: ' . $url;

        return implode("\n", $baris);
    }
}
