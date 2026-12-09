<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Cek pesanan · Kreato Coffee</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.kreato.head')
    <style>
        main.kolom-cek { padding-top: 8px; padding-bottom: calc(270px + env(safe-area-inset-bottom)); }
        .tata-cek, .tata-cek__kiri, .tata-cek__kanan { display: grid; gap: 14px; align-content: start; }
        .item { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--k-garis); }
        .item:last-child { border-bottom: 0; }
        .item__foto { position: relative; flex-shrink: 0; }
        .item__foto img { width: 56px; height: 56px; border-radius: 12px; object-fit: cover; background: var(--k-krem); }
        .item__qty {
            position: absolute; right: -6px; bottom: -6px;
            min-width: 28px; height: 24px; padding: 0 6px; border-radius: 99px; background: var(--k-ceri); color: #fff;
            border: 2px solid var(--k-putih);
            display: grid; place-items: center; font-weight: 800; font-size: 12.5px; font-variant-numeric: tabular-nums;
        }
        .item__nama { font-weight: 800; font-size: 15.5px; line-height: 1.3; }
        .item__harga { font-size: 14px; color: var(--k-abu); font-variant-numeric: tabular-nums; }
        .item__sub { margin-left: auto; font-weight: 800; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .kepala-kartu { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
        .kepala-kartu .k-judul-bagian { margin-bottom: 0; }
        .kepala-kartu a { display: inline-flex; align-items: center; gap: 6px; font-weight: 800; font-size: 15px; color: var(--k-ceri); text-decoration: none; min-height: 44px; padding: 0 4px; }
        .kepala-kartu a svg { width: 18px; height: 18px; }
        .bayar-total { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 12px; }
        .bayar-total span { color: var(--k-abu); font-weight: 700; font-size: 15px; }
        .bayar-total strong { font-size: 24px; font-weight: 800; font-variant-numeric: tabular-nums; }
        .tombol-bayar { display: grid; gap: 8px; }
        .ket-bayar { margin-top: 10px; font-size: 13.5px; color: var(--k-abu); text-align: center; }
        @media (min-width: 640px) { .tombol-bayar.dua { grid-template-columns: 1fr 1fr; } }

        /* Desktop: daftar di kiri, ringkasan + tombol bayar menempel di kanan */
        @media (min-width: 960px) {
            .k-kolom.kolom-cek { max-width: 1040px; }
            main.kolom-cek { padding-top: 20px; padding-bottom: 56px; }
            .panel-bayar .bayar-total { display: none; } /* total sudah ada di Ringkasan */
            .tata-cek { grid-template-columns: minmax(0, 1fr) 380px; gap: 24px; align-items: start; }
            .tata-cek__kanan { position: sticky; top: 92px; }
            .k-bar-bawah.panel-bayar {
                position: static; z-index: auto; padding: 18px;
                background: var(--k-putih); -webkit-backdrop-filter: none; backdrop-filter: none;
                border: 1px solid var(--k-garis); border-radius: var(--k-r-besar); box-shadow: var(--k-bayangan);
            }
            .panel-bayar .k-bar-bawah__isi { max-width: none; }
            .tombol-bayar.dua { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="k-hal">
    <header class="k-atas is-gulir">
        <div class="k-kolom kolom-cek k-atas__isi">
            <a class="k-ikon-btn" href="{{ route('order.menu') }}" aria-label="Kembali ke menu"><x-k-ikon nama="kembali" /></a>
            <div>
                <p class="k-atas__judul">Cek pesanan</p>
                <p class="k-atas__sub">{{ session('no_meja') }} · {{ session('nama_pemesan') }}</p>
            </div>
        </div>
    </header>

    <main class="k-kolom kolom-cek">
        @if ($errors->any())
            <div class="k-alert k-alert--galat" role="alert" style="margin-bottom:14px">
                <x-k-ikon nama="peringatan" />
                <div>@foreach ($errors->all() as $pesan)<p>{{ $pesan }}</p>@endforeach</div>
            </div>
        @endif

        <div class="tata-cek">
            <div class="tata-cek__kiri">
                <section class="k-kartu" aria-labelledby="judul-pesanan">
                    <div class="kepala-kartu">
                        <h2 class="k-judul-bagian" id="judul-pesanan">Pesananmu</h2>
                        <a href="{{ route('order.menu') }}"><x-k-ikon nama="pensil" />Ubah</a>
                    </div>
                    @foreach ($cart as $item)
                        <div class="item">
                            <span class="item__foto">
                                <img src="{{ $foto[$item['id_menu']] ?? asset('images/menu/kopi.jpg') }}" alt="" width="56" height="56" loading="lazy"
                                     onerror="this.onerror=null;this.src={{ Js::from(asset('images/menu/kopi.jpg')) }}">
                                <span class="item__qty" aria-label="{{ $item['qty'] }} porsi">{{ $item['qty'] }}×</span>
                            </span>
                            <div style="min-width:0">
                                <p class="item__nama">{{ $item['nama_menu'] }}</p>
                                <p class="item__harga">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                            </div>
                            <span class="item__sub">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </section>

                <section class="k-kartu">
                    <label class="k-judul-bagian" for="catatan" style="display:block">Catatan untuk barista <small>opsional</small></label>
                    <textarea class="k-input" id="catatan" rows="3" maxlength="500"
                        placeholder="Contoh: kurang manis, tanpa es">{{ old('catatan') }}</textarea>
                </section>
            </div>

            <aside class="tata-cek__kanan" aria-label="Ringkasan dan pembayaran">
                <section class="k-kartu" aria-labelledby="judul-ringkasan">
                    <h2 class="k-judul-bagian" id="judul-ringkasan">Ringkasan</h2>
                    <div class="k-baris"><span class="k-baris__label">Meja</span><span class="k-baris__nilai">{{ session('no_meja') }}</span></div>
                    <div class="k-baris"><span class="k-baris__label">Nama</span><span class="k-baris__nilai">{{ session('nama_pemesan') }}</span></div>
                    @if (session('no_wa'))
                        <div class="k-baris"><span class="k-baris__label">WhatsApp</span><span class="k-baris__nilai">{{ session('no_wa') }}</span></div>
                    @endif
                    @if (session('email'))
                        <div class="k-baris"><span class="k-baris__label">Email</span><span class="k-baris__nilai">{{ session('email') }}</span></div>
                    @endif
                    <div class="k-baris"><span class="k-baris__label">Subtotal</span><span class="k-baris__nilai">Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                    <div class="k-baris"><span class="k-baris__label">Biaya layanan</span><span class="k-baris__nilai">Rp 0</span></div>
                    <div class="k-baris k-baris--total"><span class="k-baris__label">Total</span><span class="k-baris__nilai">Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                </section>

                {{-- HP: menempel di bawah layar. Desktop: panel di kolom kanan --}}
                <div class="k-bar-bawah panel-bayar">
                    <div class="k-bar-bawah__isi">
                        <div class="bayar-total">
                            <span>Total bayar</span>
                            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                        {{-- Cara bayar yang muncul diatur admin di Pengaturan Toko --}}
                        <form action="{{ route('order.payment') }}" method="POST" id="form-bayar">
                            @csrf
                            <input type="hidden" name="catatan" id="catatan-input">
                            <input type="hidden" name="metode" id="metode-input" value="{{ $metodeBayar[0] }}">
                            <div class="tombol-bayar {{ count($metodeBayar) > 1 ? 'dua' : '' }}">
                                @foreach ($metodeBayar as $i => $metode)
                                    <button type="submit" value="{{ $metode }}"
                                        class="k-btn k-btn--penuh {{ $i === 0 ? 'k-btn--utama' : 'k-btn--kedua' }}">
                                        @if ($metode === 'online')
                                            <x-k-ikon nama="qr" /> Bayar online
                                        @else
                                            <x-k-ikon nama="uang" /> Bayar di kasir
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                            @if (in_array('kasir', $metodeBayar, true))
                                <p class="ket-bayar">
                                    @if (in_array('online', $metodeBayar, true))
                                        Online: QRIS atau e-wallet. Di kasir: tunai atau cara lain yang tersedia.
                                    @else
                                        Bayar di kasir setelah memesan. Pesananmu langsung kami catat.
                                    @endif
                                </p>
                            @endif
                        </form>
                    </div>
                </div>
            </aside>
        </div>
    </main>
</div>

<script>
    // Salin catatan & cara bayar ke form, lalu cegah klik ganda (pesanan dobel)
    document.getElementById('form-bayar').addEventListener('submit', function (e) {
        document.getElementById('catatan-input').value = document.getElementById('catatan').value;
        if (e.submitter && e.submitter.value) {
            document.getElementById('metode-input').value = e.submitter.value;
        }
        this.querySelectorAll('button').forEach((b) => b.disabled = true);
        if (e.submitter) {
            e.submitter.classList.add('is-loading');
            e.submitter.textContent = 'Memproses pesanan...';
        }
    });

    // Kembali dengan tombol "back" browser: muat ulang supaya tombol aktif lagi
    window.addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });
</script>
</body>
</html>
