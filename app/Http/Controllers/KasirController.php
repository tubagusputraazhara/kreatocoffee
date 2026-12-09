<?php

namespace App\Http\Controllers;

use App\Models\DetailPemesanan;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Midtrans\CoreApi;
use Midtrans\Notification;
use Midtrans\Snap;

class KasirController extends Controller
{
    /** Login & peran sudah dicek middleware `auth` + `peran:admin,kasir` */
    public function index()
    {
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();
        // Menu yang ditandai "habis" oleh admin tidak ditampilkan
        $menus       = Menu::kelompokPerKategori(Menu::tersedia()->get());
        $daftarMeja  = Pengaturan::daftarMeja();
        $metodeAktif = Pengaturan::metodeKasir();

        $ringkasanHariIni = [
            'transaksi' => Pemesanan::whereDate('created_at', today())->where('status', 'lunas')->count(),
            'omzet'     => (float) Pemesanan::whereDate('created_at', today())->where('status', 'lunas')->sum('total_harga'),
        ];

        return view('kasir.index', compact('pelanggans', 'menus', 'daftarMeja', 'metodeAktif', 'ringkasanHariIni'));
    }

    // =====================================================================
    // DAFTAR PESANAN AKTIF (antrean bar) — dipakai tab "Pesanan" di kasir
    // =====================================================================

    /**
     * Pesanan yang masih perlu ditangani: belum dibayar, sedang dibuat, atau sedang diantar.
     * Termasuk pesanan pelanggan dari meja (sumber "customer").
     */
    public function pesananAktif()
    {
        $pesanan = Pemesanan::with('details')
            ->where('status', '!=', 'batal')
            ->where('created_at', '>=', now()->subDay())
            ->where(fn ($q) => $q->where('status', 'belum_lunas')
                ->orWhereIn('status_pesanan', ['diproses', 'diantarkan'])
                ->orWhereNull('status_pesanan'))
            ->oldest()
            ->limit(100)
            ->get()
            ->map(fn (Pemesanan $p) => $this->ringkasPesanan($p));

        return response()->json([
            'success' => true,
            'pesanan' => $pesanan,
            'ringkasan' => [
                'transaksi' => Pemesanan::whereDate('created_at', today())->where('status', 'lunas')->count(),
                'omzet'     => (float) Pemesanan::whereDate('created_at', today())->where('status', 'lunas')->sum('total_harga'),
            ],
        ]);
    }

    /** Majukan status: Sedang dibuat → Diantar → Selesai */
    public function lanjutkanPesanan(Pemesanan $pemesanan)
    {
        if ($pemesanan->status !== 'lunas') {
            return response()->json(['success' => false, 'message' => 'Pesanan belum dibayar. Terima pembayaran dulu.'], 422);
        }

        if (! $pemesanan->lanjutkanStatus()) {
            return response()->json(['success' => false, 'message' => 'Status pesanan sudah berubah. Daftar dimuat ulang.'], 409);
        }

        return response()->json(['success' => true, 'pesanan' => $this->ringkasPesanan($pemesanan->load('details'))]);
    }

    /** Pelanggan yang pesan dari meja memilih bayar tunai di kasir */
    public function terimaTunai(Pemesanan $pemesanan)
    {
        if ($pemesanan->status !== 'belum_lunas') {
            return response()->json(['success' => false, 'message' => 'Pesanan ini tidak menunggu pembayaran.'], 422);
        }

        if (! in_array('cash', Pengaturan::metodeKasir(), true)) {
            return response()->json(['success' => false, 'message' => 'Pembayaran tunai sedang dinonaktifkan admin.'], 422);
        }

        $pemesanan->tandaiLunas(['payment_type' => 'cash']);

        return response()->json(['success' => true, 'pesanan' => $this->ringkasPesanan($pemesanan->fresh('details'))]);
    }

    /** Batalkan pesanan yang belum dibayar */
    public function batalkanPesanan(Pemesanan $pemesanan)
    {
        if ($pemesanan->status !== 'belum_lunas') {
            return response()->json(['success' => false, 'message' => 'Hanya pesanan yang belum dibayar yang bisa dibatalkan.'], 422);
        }

        return $this->cancel($pemesanan->kode_pemesanan);
    }

    private function ringkasPesanan(Pemesanan $p): array
    {
        return [
            'id'             => $p->id_pemesanan,
            'kode'           => $p->kode_pemesanan,
            // Label singkat di kartu: #12 untuk kode baru (ORD-12-M7), 4 karakter terakhir untuk kode lama
            'label'          => preg_match('/^ORD-(\d{1,9})(?:-(?:M\d+|BP))?$/', (string) $p->kode_pemesanan, $m)
                ? '#' . $m[1]
                : '#' . substr((string) $p->kode_pemesanan, -4),
            'nama'           => $p->nama_pemesan,
            'meja'           => $p->jenis_pemesanan === 'take_away' ? null : $p->no_meja,
            'jenis'          => $p->jenis_pemesanan,
            'sumber'         => $p->sumber,
            'status'         => $p->status,
            'status_pesanan' => $p->status_pesanan ?? 'diproses',
            'metode'         => $p->payment_type,
            'total'          => (int) round((float) $p->total_harga),
            'catatan'        => trim(preg_replace('/^\[[^\]]+\]\s*/', '', (string) $p->catatan)),
            'jam'            => $p->created_at?->format('H:i'),
            'dibuat'         => $p->created_at?->toIso8601String(),
            'items'          => $p->details->map(fn ($d) => ['nama' => $d->nama_menu, 'qty' => (int) $d->qty])->values(),
        ];
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan'  => ['required', 'string', 'max:100'],
            'jenis_pemesanan' => ['required', Rule::in(['dine_in', 'take_away'])],
            'meja'            => ['nullable', 'required_if:jenis_pemesanan,dine_in', 'string', Rule::in(Pengaturan::daftarMeja())],
            'catatan'         => ['nullable', 'string', 'max:500'],
            // Hanya metode yang diaktifkan admin di Pengaturan Toko
            'metode'          => ['required', Rule::in(Pengaturan::metodeKasir())],
            'uang_diterima'   => ['nullable', 'numeric', 'min:0'],
            'items'           => ['required', 'array', 'min:1'],
            'items.*.id'      => ['required', 'string'],
            'items.*.qty'     => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'meja.required_if'        => 'Meja wajib dipilih untuk pesanan Dine In.',
            'meja.in'                 => 'Meja tidak valid. Muat ulang halaman kasir.',
            'metode.in'               => 'Metode pembayaran ini sedang dinonaktifkan admin.',
            'items.required'          => 'Keranjang masih kosong.',
        ]);

        // Harga & nama menu SELALU diambil dari database, bukan dari browser.
        // Menu yang ditandai habis tidak bisa dijual.
        $menus = Menu::tersedia()->whereIn('id_menu', collect($data['items'])->pluck('id'))->get()->keyBy('id_menu');

        $items = collect($data['items'])
            ->groupBy('id')
            ->map(function ($baris, $idMenu) use ($menus) {
                $menu = $menus->get($idMenu);

                return $menu ? [
                    'menu' => $menu,
                    'qty'  => (int) $baris->sum('qty'),
                ] : null;
            })
            ->filter()
            ->values();

        if ($items->isEmpty() || $items->count() !== collect($data['items'])->pluck('id')->unique()->count()) {
            return response()->json([
                'success' => false,
                'message' => 'Ada menu yang sudah habis atau tidak ditemukan. Muat ulang halaman kasir.',
            ], 422);
        }

        $metode = $data['metode'];
        $total  = $items->sum(fn ($i) => (int) round((float) $i['menu']->harga) * $i['qty']);

        if ($metode === 'cash' && isset($data['uang_diterima']) && (float) $data['uang_diterima'] < $total) {
            return response()->json(['success' => false, 'message' => 'Uang yang diterima kurang dari total.'], 422);
        }

        $labelMetode = match ($metode) {
            'cash'  => 'CASH',
            'debit' => 'DEBIT/KARTU',
            default => 'QRIS',
        };

        try {
            $pemesanan = DB::transaction(function () use ($data, $items, $total, $labelMetode) {
                // kode_pemesanan (ORD-<nomor>-M<meja> / -BP) dibuat otomatis oleh model
                $pemesanan = Pemesanan::create([
                    'nama_pemesan'    => $data['nama_pelanggan'],
                    'jenis_pemesanan' => $data['jenis_pemesanan'],
                    'no_meja'         => $data['jenis_pemesanan'] === 'dine_in' ? $data['meja'] : null,
                    'sumber'          => 'kasir',
                    'total_harga'     => $total,
                    'status'          => 'belum_lunas',
                    'status_pesanan'  => 'diproses',
                    'catatan'         => trim('[' . $labelMetode . '] ' . ($data['catatan'] ?? '')),
                ]);

                foreach ($items as $item) {
                    $harga = (int) round((float) $item['menu']->harga);

                    DetailPemesanan::create([
                        'id_pemesanan' => $pemesanan->id_pemesanan,
                        'id_menu'      => $item['menu']->id_menu,
                        'nama_menu'    => $item['menu']->nama_menu,
                        'harga_satuan' => $harga,
                        'qty'          => $item['qty'],
                        'subtotal'     => $harga * $item['qty'],
                    ]);
                }

                return $pemesanan->load('details');
            });
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Gagal menyimpan pesanan. Silakan coba lagi.'], 500);
        }

        // ---------- CASH: langsung lunas ----------
        if ($metode === 'cash') {
            $pemesanan->tandaiLunas(['payment_type' => 'cash']);

            return response()->json([
                'success'      => true,
                'metode'       => 'cash',
                'order_id'     => $pemesanan->kode_pemesanan,
                'pemesanan_id' => $pemesanan->id_pemesanan,
                'total'        => (int) $total,
                'kembalian'    => isset($data['uang_diterima']) ? (int) $data['uang_diterima'] - (int) $total : 0,
            ]);
        }

        $payload = [
            'transaction_details' => [
                // ID unik khusus Midtrans; kasir & struk tetap menampilkan kode_pemesanan
                'order_id'     => $pemesanan->siapkanOrderIdMidtrans(),
                'gross_amount' => (int) $total,
            ],
            'item_details'     => MidtransService::itemDetails($pemesanan),
            'customer_details' => ['first_name' => $pemesanan->nama_pemesan],
        ];

        // ---------- DEBIT/KARTU: Midtrans Snap popup ----------
        if ($metode === 'debit') {
            try {
                MidtransService::configure();
                $snapToken = Snap::getSnapToken($payload);
            } catch (\Throwable $e) {
                report($e);
                $pemesanan->update(['status' => 'batal']);

                return response()->json(['success' => false, 'message' => self::pesanGagalMidtrans($e, 'Transaksi kartu')], 502);
            }

            $pemesanan->update(['snap_token' => $snapToken]);

            return response()->json([
                'success'    => true,
                'metode'     => 'debit',
                'order_id'   => $pemesanan->kode_pemesanan,
                'snap_token' => $snapToken,
                'total'      => (int) $total,
            ]);
        }

        // ---------- QRIS: Midtrans Core API (QR tampil langsung) ----------
        try {
            MidtransService::configure();

            $charge    = CoreApi::charge(['payment_type' => 'qris'] + $payload);
            $chargeArr = is_array($charge) ? $charge : json_decode(json_encode($charge), true);

            $qrUrl = collect($chargeArr['actions'] ?? [])
                ->firstWhere('name', 'generate-qr-code')['url'] ?? null;

            if (! $qrUrl) {
                throw new \RuntimeException('URL QRIS tidak ditemukan pada respons Midtrans.');
            }
        } catch (\Throwable $e) {
            report($e);
            $pemesanan->update(['status' => 'batal']);

            return response()->json(['success' => false, 'message' => self::pesanGagalMidtrans($e, 'QRIS')], 502);
        }

        $pemesanan->update(['payment_type' => 'qris']);

        return response()->json([
            'success'  => true,
            'metode'   => 'qris',
            'order_id' => $pemesanan->kode_pemesanan,
            'qr_url'   => $qrUrl,
            'total'    => (int) $total,
        ]);
    }

    /**
     * Dipanggil browser setelah popup Snap sukses.
     * Status TIDAK dipercaya dari browser — selalu dicek ulang ke Midtrans.
     */
    public function paymentSuccess(Request $request)
    {
        $request->validate(['order_id' => ['required', 'string']]);

        return $this->checkStatus($request->order_id);
    }

    /**
     * Polling status pembayaran QRIS / kartu.
     * Route: GET /kasir/check-status/{orderId}
     */
    public function checkStatus(string $orderId)
    {
        $pemesanan = Pemesanan::kodeAtauOrderId($orderId)->first();

        if (! $pemesanan) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($pemesanan->status === 'lunas') {
            return response()->json(['success' => true, 'transaction_status' => 'settlement', 'lunas' => true]);
        }

        try {
            $transactionStatus = MidtransService::sinkronkan($pemesanan, MidtransService::status($pemesanan->orderIdMidtrans()));
        } catch (\Throwable $e) {
            // 404 dari Midtrans = QR belum discan, anggap masih pending
            return response()->json(['success' => true, 'transaction_status' => 'pending', 'lunas' => false]);
        }

        return response()->json([
            'success'            => true,
            'transaction_status' => $transactionStatus,
            'lunas'              => $pemesanan->fresh()->status === 'lunas',
        ]);
    }

    /**
     * Batalkan pesanan yang belum dibayar (modal QRIS ditutup kasir).
     */
    public function cancel(string $orderId)
    {
        $pemesanan = Pemesanan::kodeAtauOrderId($orderId)->where('status', 'belum_lunas')->first();

        if ($pemesanan) {
            try {
                MidtransService::configure();
                \Midtrans\Transaction::cancel($pemesanan->orderIdMidtrans());
            } catch (\Throwable $e) {
                // transaksi mungkin belum terdaftar di Midtrans; abaikan
            }

            $pemesanan->update(['status' => 'batal']);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Webhook / HTTP Notification dari Midtrans.
     * Set URL ini di dashboard Midtrans: https://domain-anda/midtrans/callback
     */
    public function midtransCallback(Request $request)
    {
        try {
            MidtransService::configure();
            // new Notification() mengambil ulang status dari API Midtrans (terverifikasi)
            $notif = new Notification();
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['message' => 'Notifikasi tidak valid'], 400);
        }

        $pemesanan = Pemesanan::kodeAtauOrderId((string) $notif->order_id)->first();

        if (! $pemesanan) {
            return response()->json(['message' => 'Pemesanan tidak ditemukan'], 404);
        }

        MidtransService::sinkronkan($pemesanan, [
            'transaction_status' => $notif->transaction_status ?? null,
            'fraud_status'       => $notif->fraud_status ?? null,
            'payment_type'       => $notif->payment_type ?? null,
        ]);

        return response()->json(['message' => 'OK']);
    }

    /**
     * Pesan galat Midtrans yang bisa ditindaklanjuti kasir (detail teknis tetap di log).
     */
    private static function pesanGagalMidtrans(\Throwable $e, string $apa): string
    {
        $pesan = $e->getMessage();

        return match (true) {
            $e->getCode() === 401 || str_contains($pesan, '401')
                => "$apa belum bisa dibuat: kunci Midtrans ditolak. Minta admin memeriksa MIDTRANS_SERVER_KEY & MIDTRANS_IS_PRODUCTION di .env. Sementara pakai Tunai.",
            stripos($pesan, 'curl') !== false || stripos($pesan, 'timed out') !== false
                => "$apa belum bisa dibuat: tidak terhubung ke Midtrans. Periksa internet lalu coba lagi, atau pakai Tunai.",
            default
                => "$apa belum bisa dibuat. Coba lagi sebentar, atau pakai Tunai.",
        };
    }
}
