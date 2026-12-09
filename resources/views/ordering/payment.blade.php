<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Pembayaran · Kreato Coffee</title>
    @include('partials.kreato.head')
    <style>
        main.k-kolom { flex: 1; display: flex; flex-direction: column; justify-content: center; padding-top: 24px; padding-bottom: 32px; gap: 14px; }
        .pusat { text-align: center; padding: 8px 0 6px; }
        .pusat .lingkar {
            width: 76px; height: 76px; border-radius: 24px; background: var(--k-ceri-muda); color: var(--k-ceri);
            display: grid; place-items: center; margin: 0 auto 16px;
        }
        .pusat .lingkar svg { width: 36px; height: 36px; }
        .pusat h1 { font-size: 26px; font-weight: 800; line-height: 1.2; }
        .pusat p { color: var(--k-abu); font-size: 15.5px; margin-top: 4px; }
        .total { text-align: center; padding: 22px 20px; }
        .total span { display: block; color: var(--k-abu); font-weight: 700; font-size: 15px; }
        .total strong { display: block; font-size: 34px; font-weight: 800; letter-spacing: -.01em; font-variant-numeric: tabular-nums; margin-top: 2px; }
        .kode { display: inline-block; margin-top: 8px; font-size: 14px; font-weight: 700; color: var(--k-kopi); background: var(--k-krem); padding: 4px 12px; border-radius: 99px; font-variant-numeric: tabular-nums; }
        .aksi { display: grid; gap: 6px; }
    </style>
</head>
<body>
<div class="k-hal">
    <header class="k-atas is-gulir">
        <div class="k-kolom k-atas__isi">
            @include('partials.kreato.merek')
            <div class="k-atas__kanan"><span class="k-pil-meja"><x-k-ikon nama="meja" />{{ session('no_meja') }}</span></div>
        </div>
    </header>

    <main class="k-kolom">
        <div class="pusat">
            <div class="lingkar"><x-k-ikon nama="qr" /></div>
            <h1>Selesaikan pembayaran</h1>
            <p>Pesananmu sudah kami catat dan langsung dibuat setelah pembayaran diterima.</p>
        </div>

        <section class="k-kartu total">
            <span>Total bayar</span>
            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            <span class="kode">{{ $kodePemesanan }}</span>
        </section>

        <section class="k-kartu">
            <div class="k-baris"><span class="k-baris__label">Nama</span><span class="k-baris__nilai">{{ session('nama_pemesan') }}</span></div>
            <div class="k-baris"><span class="k-baris__label">Meja</span><span class="k-baris__nilai">{{ session('no_meja') }}</span></div>
            @if (session('no_wa'))
                <div class="k-baris"><span class="k-baris__label">WhatsApp</span><span class="k-baris__nilai">{{ session('no_wa') }}</span></div>
            @endif
        </section>

        <div class="k-alert k-alert--galat" id="pesan-galat" role="alert" hidden>
            <x-k-ikon nama="peringatan" />
            <div><b id="pesan-galat-judul">Pembayaran belum berhasil</b><p id="pesan-galat-isi"></p></div>
        </div>

        <div class="aksi">
            <button class="k-btn k-btn--utama k-btn--penuh" id="pay-btn" onclick="bayar()" style="min-height:54px;font-size:17px">
                Bayar sekarang
            </button>
            <p class="k-bantuan" style="text-align:center">Jendela pembayaran Midtrans akan terbuka. Pilih QRIS atau e-wallet di sana.</p>
        </div>
    </main>
</div>

<script src="{{ config('services.midtrans.snap_url') }}"
    data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<script>
    const btn = document.getElementById('pay-btn');
    const labelAwal = btn.textContent.trim();

    function tampilkanGalat(judul, isi) {
        document.getElementById('pesan-galat-judul').textContent = judul;
        document.getElementById('pesan-galat-isi').textContent = isi;
        document.getElementById('pesan-galat').hidden = false;
    }

    function pulihkanTombol() {
        btn.disabled = false;
        btn.classList.remove('is-loading');
        btn.textContent = labelAwal;
    }

    function bayar() {
        document.getElementById('pesan-galat').hidden = true;

        if (typeof window.snap === 'undefined') {
            tampilkanGalat('Halaman pembayaran belum termuat', 'Periksa koneksi internet, lalu muat ulang halaman ini.');
            return;
        }

        btn.disabled = true;
        btn.classList.add('is-loading');
        btn.textContent = 'Membuka pembayaran...';

        window.snap.pay(@js($snapToken), {
            onSuccess: () => window.location.href = @js(route('order.success')),
            onPending: () => window.location.href = @js(route('order.success')),
            onError: () => {
                tampilkanGalat('Pembayaran gagal diproses', 'Coba lagi, atau pilih metode pembayaran lain di jendela pembayaran.');
                pulihkanTombol();
            },
            onClose: pulihkanTombol,
        });
    }
</script>
</body>
</html>
