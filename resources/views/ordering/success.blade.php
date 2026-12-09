<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Status pesanan · Kreato Coffee</title>
    @include('partials.kreato.head')
    <style>
        main.k-kolom { flex: 1; display: flex; flex-direction: column; justify-content: center; padding-top: 20px; padding-bottom: 28px; gap: 14px; }
        .status { text-align: center; padding: 10px 0 4px; }
        .status__ikon {
            width: 88px; height: 88px; border-radius: 28px; display: grid; place-items: center; margin: 0 auto 18px;
            animation: muncul 420ms cubic-bezier(.2, .9, .3, 1.3);
        }
        .status__ikon svg { width: 44px; height: 44px; }
        .status__ikon.ok { background: var(--k-matcha); color: #fff; box-shadow: 0 10px 28px rgba(79, 125, 67, .28); }
        .status__ikon.tunggu { background: var(--k-karamel); color: var(--k-espresso); box-shadow: 0 10px 28px rgba(227, 161, 74, .3); }
        .status__ikon.batal { background: var(--k-ceri); color: #fff; box-shadow: 0 10px 28px rgba(200, 65, 46, .25); }
        @keyframes muncul { from { transform: scale(.6); opacity: 0; } to { transform: none; opacity: 1; } }
        .status h1 { font-size: 27px; font-weight: 800; line-height: 1.2; letter-spacing: -.01em; }
        .status p { color: var(--k-kopi); font-size: 16px; margin: 6px auto 0; max-width: 38ch; }
        .kode-besar { text-align: center; padding: 18px; }
        .kode-besar span { display: block; font-size: 14px; font-weight: 700; color: var(--k-abu); }
        .kode-besar strong { display: block; font-size: clamp(28px, 8vw, 36px); font-weight: 900; letter-spacing: .01em; margin-top: 4px; word-break: break-all; font-variant-numeric: tabular-nums; color: var(--k-espresso); }
        .kode-besar small { display: block; margin-top: 4px; font-size: 14px; color: var(--k-abu); }
        .aksi { display: grid; gap: 8px; margin-top: 4px; }

        /* Struk: unduh PDF atau bagikan (WhatsApp / aplikasi lain) */
        .struk__kepala { display: flex; gap: 12px; align-items: center; margin-bottom: 14px; }
        .struk__ikon { width: 44px; height: 44px; border-radius: 14px; display: grid; place-items: center; flex-shrink: 0; background: var(--k-krem); color: var(--k-ceri-tua); }
        .struk__ikon svg { width: 24px; height: 24px; }
        .struk__kepala h2 { margin: 0; }
        .struk__kepala p { margin: 2px 0 0; }
        .struk__aksi { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .struk__aksi .lebar { grid-column: 1 / -1; }
        .struk__aksi .ikon-wa { color: #1F9D55; }
        .struk__aksi [hidden] { display: none; }
    </style>
</head>
<body>
@php
    $status = $pemesanan?->status;
    $bayarDiKasir = $status === 'belum_lunas' && ! $pemesanan?->snap_token;
    $keadaan = match (true) {
        $bayarDiKasir             => ['ikon' => 'uang',   'kelas' => 'tunggu', 'judul' => 'Pesanan tercatat',      'teks' => 'Silakan bayar di kasir dan sebutkan nama atau kode pesananmu. Pesanan langsung kami buat setelah dibayar.'],
        $status === 'lunas'       => ['ikon' => 'cek',    'kelas' => 'ok',     'judul' => 'Pembayaran diterima',   'teks' => 'Terima kasih! Pesananmu sudah masuk ke bar dan sedang kami siapkan.'],
        $status === 'batal'       => ['ikon' => 'silang', 'kelas' => 'batal',  'judul' => 'Pembayaran dibatalkan', 'teks' => 'Pesanan tidak diproses karena pembayaran dibatalkan atau kedaluwarsa. Silakan pesan ulang.'],
        $status === 'belum_lunas' => ['ikon' => 'jam',    'kelas' => 'tunggu', 'judul' => 'Menunggu pembayaran',   'teks' => 'Selesaikan pembayaran sesuai instruksi. Pesanan otomatis diproses setelah pembayaran kami terima.'],
        default                   => ['ikon' => 'cek',    'kelas' => 'ok',     'judul' => 'Pesanan tercatat',      'teks' => 'Tunjukkan halaman ini ke kasir jika ada pertanyaan tentang pesananmu.'],
    };
@endphp

<div class="k-hal">
    <header class="k-atas">
        <div class="k-kolom k-atas__isi">
            @include('partials.kreato.merek')
            @if ($pemesanan?->no_meja)
                <div class="k-atas__kanan"><span class="k-pil-meja"><x-k-ikon nama="meja" />{{ $pemesanan->no_meja }}</span></div>
            @endif
        </div>
    </header>

    <main class="k-kolom">
        <div class="status" role="status">
            <div class="status__ikon {{ $keadaan['kelas'] }}" aria-hidden="true">
                <x-k-ikon :nama="$keadaan['ikon']" stroke-width="2.6" />
            </div>
            <h1>{{ $keadaan['judul'] }}</h1>
            <p>{{ $keadaan['teks'] }}</p>
        </div>

        @if ($bayarDiKasir)
            <section class="k-kartu kode-besar">
                <span>Tunjukkan kode ini ke kasir</span>
                <strong>{{ $pemesanan->kode_pemesanan }}</strong>
                {{-- Tanggal sengaja di luar kode supaya kodenya tetap pendek --}}
                <small>{{ $pemesanan->created_at->translatedFormat('l, j F Y · H.i') }}</small>
            </section>
        @endif

        @if ($pemesanan)
            <section class="k-kartu" aria-labelledby="judul-rincian">
                <h2 class="k-judul-bagian" id="judul-rincian">Rincian pesanan</h2>
                @unless ($bayarDiKasir)
                    <div class="k-baris"><span class="k-baris__label">Kode</span><span class="k-baris__nilai">{{ $pemesanan->kode_pemesanan }}</span></div>
                    <div class="k-baris"><span class="k-baris__label">Waktu</span><span class="k-baris__nilai">{{ $pemesanan->created_at->translatedFormat('j M Y · H.i') }}</span></div>
                @endunless
                <div class="k-baris"><span class="k-baris__label">Nama</span><span class="k-baris__nilai">{{ $pemesanan->nama_pemesan }}</span></div>
                @foreach ($pemesanan->details as $item)
                    <div class="k-baris">
                        <span class="k-baris__label">{{ $item->qty }}× {{ $item->nama_menu }}</span>
                        <span class="k-baris__nilai">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="k-baris k-baris--total">
                    <span class="k-baris__label">Total</span>
                    <span class="k-baris__nilai">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                </div>
            </section>
        @endif

        @if ($struk)
            <section class="k-kartu" aria-labelledby="judul-struk">
                <div class="struk__kepala">
                    <span class="struk__ikon" aria-hidden="true"><x-k-ikon nama="struk" /></span>
                    <div>
                        <h2 class="k-judul-bagian" id="judul-struk">Struk pesanan</h2>
                        <p class="k-bantuan">Simpan sebagai PDF, atau kirim ke WhatsApp dan aplikasi lain.</p>
                    </div>
                </div>
                <div class="struk__aksi">
                    <a href="{{ $struk['unduh'] }}" class="k-btn k-btn--kedua lebar" id="btn-unduh" download="{{ $struk['namaFile'] }}">
                        <x-k-ikon nama="unduh" /> Unduh struk (PDF)
                    </a>
                    <a href="https://wa.me/?text={{ rawurlencode($struk['teks']) }}" class="k-btn k-btn--kedua" target="_blank" rel="noopener">
                        <x-k-ikon nama="chat" class="ikon-wa" /> WhatsApp
                    </a>
                    {{-- "Lainnya" memakai menu bagikan bawaan HP (Telegram, email, dll.); jika tidak didukung, tampil "Salin link" --}}
                    <button type="button" class="k-btn k-btn--kedua" id="btn-bagikan" hidden>
                        <x-k-ikon nama="bagikan" /> Lainnya
                    </button>
                    <button type="button" class="k-btn k-btn--kedua" id="btn-salin">
                        <x-k-ikon nama="salin" /> Salin link
                    </button>
                </div>
            </section>
        @endif

        @if ($status === 'lunas' || ! $pemesanan)
            <div class="k-alert k-alert--sukses">
                <x-k-ikon nama="cangkir" />
                <p>Estimasi penyajian 10–15 menit. Kami antar ke mejamu.</p>
            </div>
        @elseif ($bayarDiKasir)
            <div class="k-alert k-alert--tunggu">
                <x-k-ikon nama="muat-ulang" />
                <p>Sudah bayar? Ketuk <b style="display:inline">Cek status</b> untuk melihat status terbaru.</p>
            </div>
        @elseif ($status === 'belum_lunas')
            <div class="k-alert k-alert--tunggu">
                <x-k-ikon nama="jam" />
                <p>Sudah bayar tapi status belum berubah? Tunggu beberapa detik lalu ketuk <b style="display:inline">Cek status</b>, atau tunjukkan kode pesanan ke kasir.</p>
            </div>
        @endif

        <div class="aksi">
            @if ($bayarDiKasir || $status === 'belum_lunas')
                <a href="{{ url()->current() }}" class="k-btn k-btn--utama k-btn--penuh" id="btn-cek"
                    onclick="this.classList.add('is-loading'); this.textContent = 'Mengecek...'; location.reload(); return false;">
                    <x-k-ikon nama="muat-ulang" /> Cek status
                </a>
                <a href="{{ route('order.index') }}" class="k-btn k-btn--kedua k-btn--penuh">Pesan lagi</a>
            @else
                <a href="{{ route('order.index') }}" class="k-btn k-btn--utama k-btn--penuh">
                    {{ $status === 'batal' ? 'Pesan ulang' : 'Pesan lagi' }}
                </a>
            @endif
        </div>
    </main>

    <footer class="k-kaki">© {{ date('Y') }} Kreato Coffee</footer>
</div>

@if ($struk)
<div class="k-toast-wadah" id="toast" aria-live="polite"></div>
<template id="ikon-cek"><x-k-ikon nama="cek" /></template>
<template id="ikon-galat"><x-k-ikon nama="peringatan" /></template>
<script>
    (function () {
        const struk = @json($struk);
        const judul = 'Struk Kreato Coffee';
        const btnUnduh = document.getElementById('btn-unduh');
        const btnBagikan = document.getElementById('btn-bagikan');
        const btnSalin = document.getElementById('btn-salin');

        function toast(pesan, jenis) {
            const el = document.createElement('div');
            el.className = 'k-toast k-toast--' + jenis;
            el.innerHTML = document.getElementById(jenis === 'sukses' ? 'ikon-cek' : 'ikon-galat').innerHTML;
            const teks = document.createElement('span');
            teks.textContent = pesan;
            el.appendChild(teks);
            document.getElementById('toast').appendChild(el);
            setTimeout(() => { el.classList.add('is-keluar'); setTimeout(() => el.remove(), 200); }, 3200);
        }

        // Unduh: struk dibuat di server (±1 detik), beri tanda supaya tidak diketuk berulang
        btnUnduh.addEventListener('click', () => {
            if (btnUnduh.classList.contains('is-loading')) return;
            btnUnduh.classList.add('is-loading');
            setTimeout(() => btnUnduh.classList.remove('is-loading'), 2500);
        });

        // Menu bagikan bawaan HP. File PDF disiapkan lebih dulu, karena browser hanya
        // mengizinkan "bagikan" sesaat setelah diketuk.
        let filePdf = null;
        if (navigator.share) {
            btnBagikan.hidden = false;
            btnSalin.hidden = true;

            if (navigator.canShare) {
                fetch(struk.unduh, { credentials: 'same-origin' })
                    .then((r) => r.ok ? r.blob() : Promise.reject())
                    .then((blob) => {
                        const file = new File([blob], struk.namaFile, { type: 'application/pdf' });
                        if (navigator.canShare({ files: [file] })) filePdf = file;
                    })
                    .catch(() => {});
            }

            btnBagikan.addEventListener('click', async () => {
                try {
                    await navigator.share(filePdf
                        ? { files: [filePdf], title: judul, text: struk.teks }
                        : { title: judul, text: struk.teks });
                } catch (e) {
                    if (e.name !== 'AbortError') toast('Gagal membuka menu bagikan. Coba tombol WhatsApp.', 'galat');
                }
            });
        }

        btnSalin.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(struk.lihat);
            } catch (e) {
                // Cadangan untuk browser lama / halaman tanpa https
                const area = document.createElement('textarea');
                area.value = struk.lihat;
                area.setAttribute('readonly', '');
                area.style.position = 'fixed';
                area.style.opacity = '0';
                document.body.appendChild(area);
                area.select();
                const ok = document.execCommand('copy');
                area.remove();
                if (!ok) { toast('Link tidak bisa disalin di browser ini.', 'galat'); return; }
            }
            toast('Link struk disalin.', 'sukses');
        });
    })();
</script>
@endif
</body>
</html>
