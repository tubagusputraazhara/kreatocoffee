<?php

namespace App\Services;

use App\Models\Pemesanan;
use Midtrans\Config;
use Midtrans\Transaction;

class MidtransService
{
    public static function configure(): void
    {
        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum diatur di file .env');
        }

        Config::$serverKey    = $serverKey;
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /**
     * Ambil status transaksi LANGSUNG dari server Midtrans (bukan dari input browser).
     */
    public static function status(string $orderId): array
    {
        self::configure();

        $status = Transaction::status($orderId);

        return is_array($status) ? $status : json_decode(json_encode($status), true);
    }

    /**
     * Sinkronkan status pembayaran pesanan berdasarkan data dari Midtrans.
     * Return: status transaksi Midtrans (settlement, pending, expire, dst).
     */
    public static function sinkronkan(Pemesanan $pemesanan, array $status): ?string
    {
        $transactionStatus = $status['transaction_status'] ?? null;
        $fraudStatus       = $status['fraud_status'] ?? null;

        $atribut = array_filter([
            'transaction_status' => $transactionStatus,
            'payment_type'       => $status['payment_type'] ?? null,
        ]);

        $berhasil = in_array($transactionStatus, ['capture', 'settlement'], true)
            && in_array($fraudStatus, [null, 'accept'], true);

        if ($berhasil) {
            $pemesanan->tandaiLunas($atribut);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
            if ($pemesanan->status !== 'lunas') {
                $pemesanan->update($atribut + ['status' => 'batal']);
            }
        } elseif ($atribut) {
            $pemesanan->update($atribut);
        }

        return $transactionStatus;
    }

    /**
     * Data item untuk dikirim ke Midtrans. Harga diambil dari detail pesanan
     * (yang sudah divalidasi dari database), bukan dari browser.
     */
    public static function itemDetails(Pemesanan $pemesanan): array
    {
        return $pemesanan->details->map(fn ($d) => [
            'id'       => $d->id_menu,
            'price'    => (int) round((float) $d->harga_satuan),
            'quantity' => (int) $d->qty,
            'name'     => mb_substr($d->nama_menu, 0, 50),
        ])->values()->all();
    }
}
