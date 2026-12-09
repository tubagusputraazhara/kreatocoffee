<?php

namespace App\Http\Controllers;

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;

/**
 * SATU QR untuk semua meja. Pelanggan scan → halaman /order → pilih nomor meja → pesan.
 * QR berisi alamat sesuai domain yang sedang dipakai (APP_URL saat di hosting).
 */
class QrMejaController extends Controller
{
    public static function alamatOrder(): string
    {
        return route('order.index');
    }

    public static function svg(int $ukuran = 320): string
    {
        $qr = QrCode::create(self::alamatOrder())
            ->setSize($ukuran)
            ->setMargin(0)
            ->setErrorCorrectionLevel(ErrorCorrectionLevel::Medium)
            ->setForegroundColor(new Color(36, 25, 21)); // espresso, tetap kontras untuk kamera

        return (new SvgWriter())->write($qr, options: [
            SvgWriter::WRITER_OPTION_EXCLUDE_XML_DECLARATION => true,
        ])->getString();
    }

    /** Halaman siap cetak (kartu meja) */
    public function cetak()
    {
        return view('qr-meja.cetak', [
            'svg'    => self::svg(520),
            'alamat' => self::alamatOrder(),
        ]);
    }

    /** Unduh file SVG untuk dikirim ke percetakan */
    public function unduh()
    {
        return response(self::svg(1024), 200, [
            'Content-Type'        => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-order-kreato-coffee.svg"',
        ]);
    }
}
