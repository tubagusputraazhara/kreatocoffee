<?php

namespace App\Http\Controllers;

use App\Models\DetailPemesanan;
use App\Models\Menu;
use App\Models\Pemesanan;
use App\Models\Pengaturan;
use App\Services\MidtransService;
use App\Services\StrukPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Midtrans\Snap;

class OrderingController extends Controller
{
    // Jumlah meja diatur admin di Pengaturan Toko
    private function daftarMeja(): array
    {
        return Pengaturan::daftarMeja();
    }

    /** Jika admin menutup order dari meja, semua langkah pemesanan dihentikan */
    private function jikaTutup(Request $request)
    {
        if (Pengaturan::orderOnlineDibuka()) {
            return null;
        }

        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => Pengaturan::pesanOrderTutup()], 423)
            : redirect()->route('order.index');
    }

    /**
     * Halaman pertama setelah pelanggan scan QR (satu QR untuk semua meja).
     * Opsional: /order?meja=5 langsung memilih Meja 5.
     */
    public function index(Request $request)
    {
        $daftarMeja   = $this->daftarMeja();
        $pesanTutup   = Pengaturan::orderOnlineDibuka() ? null : Pengaturan::pesanOrderTutup();
        $mejaTerpilih = $request->filled('meja') ? 'Meja ' . (int) $request->query('meja') : null;

        if (! in_array($mejaTerpilih, $daftarMeja, true)) {
            $mejaTerpilih = null;
        }

        return view('ordering.index', compact('daftarMeja', 'pesanTutup', 'mejaTerpilih'));
    }

    public function storeInfo(Request $request)
    {
        if ($tutup = $this->jikaTutup($request)) {
            return $tutup;
        }

        $request->validate([
            // Nama wajib supaya pesanan tidak tertukar antar pelanggan
            'nama_pemesan' => ['required', 'string', 'min:2', 'max:100'],
            'no_meja'      => ['required', 'string', Rule::in($this->daftarMeja())],
            'no_wa'        => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'email'        => ['nullable', 'email', 'max:100'],
        ], [
            'nama_pemesan.required' => 'Tulis namamu supaya pesananmu tidak tertukar.',
            'nama_pemesan.min'      => 'Nama minimal 2 huruf.',
            'no_meja.required'      => 'Ketuk nomor meja tempat kamu duduk.',
            'no_meja.in'            => 'Nomor meja tidak dikenal. Pilih dari daftar.',
            'no_wa.regex'           => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);

        session([
            'nama_pemesan' => trim((string) $request->nama_pemesan),
            'no_meja'      => $request->no_meja,
            'no_wa'        => $request->no_wa,
            'email'        => $request->email,
            'cart'         => [],
        ]);

        return redirect()->route('order.menu');
    }

    public function menu(Request $request)
    {
        if ($tutup = $this->jikaTutup($request)) {
            return $tutup;
        }

        if (! session('nama_pemesan')) {
            return redirect()->route('order.index');
        }

        $menus = Menu::kelompokPerKategori(Menu::tersedia()->get());
        $cart  = session('cart', []);

        return view('ordering.menu', compact('menus', 'cart'));
    }

    private function cartResponse(array $cart)
    {
        return response()->json([
            'success' => true,
            'cart'    => $cart,
            'total'   => collect($cart)->sum(fn ($item) => $item['harga'] * $item['qty']),
            'count'   => collect($cart)->sum('qty'),
        ]);
    }

    public function addToCart(Request $request)
    {
        $request->validate(['id_menu' => ['required', 'string']]);

        // Harga & nama diambil dari database, bukan dari browser
        if ($tutup = $this->jikaTutup($request)) {
            return $tutup;
        }

        // Menu yang ditandai habis oleh admin tidak bisa ditambahkan
        $menu = Menu::tersedia()->find($request->id_menu);

        if (! $menu) {
            return response()->json(['success' => false, 'message' => 'Menu tidak ditemukan.'], 404);
        }

        $cart = session('cart', []);
        $id   = $menu->id_menu;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = min(99, $cart[$id]['qty'] + 1);
        } else {
            $cart[$id] = [
                'id_menu'   => $id,
                'nama_menu' => $menu->nama_menu,
                'harga'     => (int) round((float) $menu->harga),
                'qty'       => 1,
            ];
        }

        session(['cart' => $cart]);

        return $this->cartResponse($cart);
    }

    public function removeFromCart(Request $request)
    {
        $cart = session('cart', []);
        $id   = (string) $request->id_menu;

        if (isset($cart[$id])) {
            if ($cart[$id]['qty'] > 1) {
                $cart[$id]['qty'] -= 1;
            } else {
                unset($cart[$id]);
            }
        }

        session(['cart' => $cart]);

        return $this->cartResponse($cart);
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'id_menu' => ['required', 'string'],
            'qty'     => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = session('cart', []);
        $id   = (string) $request->id_menu;
        $qty  = (int) $request->qty;

        if ($qty <= 0) {
            unset($cart[$id]);
        } elseif (isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
        }

        session(['cart' => $cart]);

        return $this->cartResponse($cart);
    }

    public function checkout()
    {
        if (! session('nama_pemesan') || empty(session('cart'))) {
            return redirect()->route('order.index');
        }

        $cart  = session('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['harga'] * $item['qty']);
        $metodeBayar = Pengaturan::metodeOrderPelanggan();

        // Foto kecil di daftar pesanan (hanya untuk tampilan)
        $foto = Menu::whereIn('id_menu', collect($cart)->pluck('id_menu'))->get()
            ->mapWithKeys(fn (Menu $m) => [$m->id_menu => $m->gambar_url]);

        return view('ordering.checkout', compact('cart', 'total', 'metodeBayar', 'foto'));
    }

    public function payment(Request $request)
    {
        if ($tutup = $this->jikaTutup($request)) {
            return $tutup;
        }

        if (! session('nama_pemesan') || empty(session('cart'))) {
            return redirect()->route('order.index');
        }

        $metodeTersedia = Pengaturan::metodeOrderPelanggan();

        $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
            'metode'  => ['nullable', Rule::in($metodeTersedia)],
        ]);

        // "online" = Midtrans (QRIS/e-wallet/kartu), "kasir" = bayar langsung ke kasir
        $metode = $request->input('metode', $metodeTersedia[0]);

        // Validasi ulang isi keranjang dengan data menu terbaru di database
        $cart  = session('cart', []);
        $menus = Menu::tersedia()->whereIn('id_menu', array_keys($cart))->get()->keyBy('id_menu');
        $cart  = collect($cart)
            ->filter(fn ($item, $id) => $menus->has($id))
            ->map(fn ($item, $id) => array_merge($item, [
                'nama_menu' => $menus[$id]->nama_menu,
                'harga'     => (int) round((float) $menus[$id]->harga),
            ]))
            ->all();

        if (empty($cart)) {
            return redirect()->route('order.menu')->withErrors(['cart' => 'Menu di keranjang sudah tidak tersedia.']);
        }

        $total = collect($cart)->sum(fn ($item) => $item['harga'] * $item['qty']);

        $pemesanan = DB::transaction(function () use ($cart, $total, $request) {
            // kode_pemesanan (ORD-<nomor>-M<meja>) dibuat otomatis oleh model setelah tersimpan
            $pemesanan = Pemesanan::create([
                'nama_pemesan'    => session('nama_pemesan'),
                'jenis_pemesanan' => 'dine_in',
                'no_meja'         => session('no_meja'),
                'no_wa'           => session('no_wa'),
                'email'           => session('email'),
                'sumber'          => 'customer',
                'total_harga'     => $total,
                'status'          => 'belum_lunas',
                'status_pesanan'  => 'diproses',
                'jurnal_dibuat'   => false,
                'catatan'         => $request->catatan,
            ]);

            foreach ($cart as $item) {
                DetailPemesanan::create([
                    'id_pemesanan' => $pemesanan->id_pemesanan,
                    'id_menu'      => $item['id_menu'],
                    'nama_menu'    => $item['nama_menu'],
                    'harga_satuan' => $item['harga'],
                    'qty'          => $item['qty'],
                    'subtotal'     => $item['harga'] * $item['qty'],
                ]);
            }

            return $pemesanan->load('details');
        });

        // ---------- Bayar di kasir: pesanan menunggu, kasir yang menerima uangnya ----------
        if ($metode === 'kasir') {
            session()->forget('cart');
            session(['order_id' => $pemesanan->kode_pemesanan]);

            return redirect()->route('order.success');
        }

        try {
            MidtransService::configure();

            $snapToken = Snap::getSnapToken([
                'transaction_details' => [
                    'order_id'     => $pemesanan->siapkanOrderIdMidtrans(),
                    'gross_amount' => (int) $total,
                ],
                'item_details'     => MidtransService::itemDetails($pemesanan),
                'customer_details' => array_filter([
                    'first_name' => session('nama_pemesan'),
                    'phone'      => session('no_wa'),
                    'email'      => session('email'),
                ]),
            ]);
        } catch (\Throwable $e) {
            report($e);
            $pemesanan->update(['status' => 'batal']);

            return redirect()->route('order.checkout')
                ->withErrors(['payment' => in_array('kasir', $metodeTersedia, true)
                    ? 'Pembayaran online sedang tidak tersedia. Pilih "Bayar di kasir" atau coba lagi nanti.'
                    : 'Pembayaran online sedang tidak tersedia. Silakan coba lagi beberapa saat lagi.']);
        }

        $pemesanan->update(['snap_token' => $snapToken]);

        session()->forget('cart');
        session(['order_id' => $pemesanan->kode_pemesanan]);

        $kodePemesanan = $pemesanan->kode_pemesanan;

        return view('ordering.payment', compact('snapToken', 'total', 'kodePemesanan'));
    }

    /**
     * Dipanggil browser setelah popup Snap. Status dicek ulang ke Midtrans
     * (data dari browser tidak dipercaya).
     */
    public function updateStatus(Request $request)
    {
        $request->validate(['order_id' => ['required', 'string']]);

        $pemesanan = Pemesanan::kodeAtauOrderId($request->order_id)->first();

        if ($pemesanan) {
            try {
                MidtransService::sinkronkan($pemesanan, MidtransService::status($pemesanan->orderIdMidtrans()));
            } catch (\Throwable $e) {
                // transaksi belum terdaftar di Midtrans
            }
        }

        return response()->json(['success' => true]);
    }

    public function success()
    {
        $orderId   = session('order_id');
        $pemesanan = $orderId ? Pemesanan::with('details')->where('kode_pemesanan', $orderId)->first() : null;

        // Hanya pesanan yang dibayar online (punya Snap token) yang dicek ke Midtrans
        if ($pemesanan && $pemesanan->snap_token && $pemesanan->status === 'belum_lunas') {
            try {
                MidtransService::sinkronkan($pemesanan, MidtransService::status($pemesanan->orderIdMidtrans()));
                $pemesanan->refresh();
            } catch (\Throwable $e) {
                // Gagal cek status → biarkan belum_lunas, callback Midtrans akan memperbarui
            }
        }

        session()->forget(['nama_pemesan', 'no_meja', 'no_wa', 'email', 'cart']);

        // Selama pembayaran masih pending, order_id disimpan agar pelanggan bisa
        // memuat ulang halaman ini untuk mengecek status terbaru.
        if (! $pemesanan || $pemesanan->status !== 'belum_lunas') {
            session()->forget('order_id');
        }

        // Struk bisa diunduh / dibagikan selama pesanan tidak dibatalkan
        $struk = null;
        if ($pemesanan && $pemesanan->status !== 'batal') {
            $urlLihat = StrukPesanan::url($pemesanan);
            $struk = [
                'lihat'    => $urlLihat,
                'unduh'    => StrukPesanan::url($pemesanan, unduh: true),
                'namaFile' => StrukPesanan::namaFile($pemesanan),
                'teks'     => StrukPesanan::teks($pemesanan, $urlLihat),
            ];
        }

        return view('ordering.success', compact('pemesanan', 'struk'));
    }

    /** Struk PDF pesanan (tautan bertanda tangan, lihat route order.struk) */
    public function struk(Request $request, string $kode)
    {
        $pemesanan = Pemesanan::with('details')->where('kode_pemesanan', $kode)->firstOrFail();
        $pdf       = StrukPesanan::pdf($pemesanan);
        $namaFile  = StrukPesanan::namaFile($pemesanan);

        return $request->boolean('unduh') ? $pdf->download($namaFile) : $pdf->stream($namaFile);
    }
}
