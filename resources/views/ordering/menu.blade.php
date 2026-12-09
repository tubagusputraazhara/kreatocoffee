<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Pilih menu · Kreato Coffee</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.kreato.head')
    <style>
        .atas-baris { display: flex; align-items: center; gap: 10px; min-height: 64px; padding-top: 8px; }
        .tombol-tas { position: relative; }
        .tombol-tas .angka-tas {
            position: absolute; top: -6px; right: -6px; min-width: 22px; height: 22px; padding: 0 6px;
            border-radius: 99px; background: var(--k-ceri); color: #fff; font-size: 12.5px; font-weight: 800;
            display: grid; place-items: center; border: 2px solid var(--k-busa);
        }
        .tombol-tas .angka-tas[data-nol="1"] { display: none; }

        .kategori { display: flex; gap: 8px; overflow-x: auto; padding: 6px 0 12px; scrollbar-width: none; }
        .kategori::-webkit-scrollbar { display: none; }

        .sapa { padding: 10px 0 6px; }
        .sapa h1 { font-size: 26px; font-weight: 800; line-height: 1.2; letter-spacing: -.01em; }
        .sapa p { color: var(--k-abu); font-size: 15.5px; }

        .bagian { padding-top: 22px; scroll-margin-top: 140px; }
        .bagian__judul { display: flex; align-items: baseline; gap: 8px; font-size: 19px; font-weight: 800; margin-bottom: 12px; }
        .bagian__judul small { font-size: 14px; font-weight: 600; color: var(--k-abu); }

        .daftar { display: grid; gap: 12px; grid-template-columns: 1fr; }
        @media (min-width: 700px) { .daftar { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1024px) { .daftar { grid-template-columns: repeat(3, 1fr); } }
        @media (min-width: 1240px) { .daftar { grid-template-columns: repeat(4, 1fr); gap: 14px; } }

        /* HP: foto kecil di kiri. Tablet/desktop: foto besar di atas (lihat @media di bawah) */
        .menu {
            background: var(--k-putih); border-radius: 18px; padding: 10px; box-shadow: var(--k-bayangan);
            display: grid; grid-template-columns: 104px 1fr; gap: 14px; align-items: stretch;
            transition: box-shadow var(--k-cepat) ease;
        }
        .menu[data-qty]:not([data-qty="0"]) { box-shadow: 0 0 0 2px var(--k-ceri), var(--k-bayangan); }
        .menu__foto {
            width: 104px; height: 104px; border-radius: 14px; background: var(--k-krem); overflow: hidden;
        }
        .menu__foto img { width: 100%; height: 100%; object-fit: cover; }
        .menu__isi { display: flex; flex-direction: column; min-width: 0; padding: 2px 2px 0 0; }
        @media (min-width: 700px) {
            .menu { grid-template-columns: 1fr; grid-template-rows: auto 1fr; gap: 12px; padding: 10px 10px 14px; }
            .menu__foto { width: 100%; height: auto; aspect-ratio: 4 / 3; border-radius: 12px; }
            .menu__isi { padding: 0 6px; }
        }
        .menu__nama { font-size: 16.5px; font-weight: 800; line-height: 1.25; }
        .menu__ket {
            font-size: 14px; color: var(--k-abu); line-height: 1.4; margin-top: 2px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .menu__bawah { margin-top: auto; padding-top: 8px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; }
        .harga { font-size: 16.5px; font-weight: 800; font-variant-numeric: tabular-nums; }

        .btn-tambah {
            width: 44px; height: 44px; border-radius: 13px; border: 0; background: var(--k-ceri); color: #fff;
            display: grid; place-items: center; transition: background-color var(--k-cepat) ease, transform 100ms ease;
        }
        .btn-tambah:hover { background: var(--k-ceri-tua); }
        .btn-tambah:active { transform: scale(.94); }
        .btn-tambah svg { width: 22px; height: 22px; }

        .stepper { display: inline-flex; align-items: center; gap: 4px; background: var(--k-ceri-muda); border-radius: 14px; padding: 4px; }
        .stepper button {
            width: 38px; height: 38px; border-radius: 10px; border: 0; background: var(--k-putih); color: var(--k-ceri-tua);
            display: grid; place-items: center; transition: transform 100ms ease;
        }
        .stepper button:active { transform: scale(.92); }
        .stepper button svg { width: 18px; height: 18px; }
        .stepper .qty { min-width: 26px; text-align: center; font-weight: 800; font-size: 16.5px; color: var(--k-ceri-tua); font-variant-numeric: tabular-nums; }

        /* qty 0 → tombol tambah; qty > 0 → stepper */
        .menu .stepper { display: none; }
        .menu:not([data-qty="0"]) .stepper { display: inline-flex; }
        .menu:not([data-qty="0"]) .btn-tambah { display: none; }
        .menu.is-sibuk .menu__bawah button { opacity: .5; pointer-events: none; }

        /* Rekomendasi */
        .rekom { display: flex; gap: 10px; overflow-x: auto; padding: 2px 2px 8px; scrollbar-width: none; }
        .rekom::-webkit-scrollbar { display: none; }
        .rekom-kartu {
            flex: 0 0 auto; width: 210px; background: var(--k-putih); border-radius: 16px; padding: 12px;
            border: 1px solid var(--k-garis); display: flex; flex-direction: column; gap: 4px;
        }
        .rekom-kartu img { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; border-radius: 10px; margin-bottom: 6px; background: var(--k-krem); }
        .rekom-kartu b { font-size: 15.5px; font-weight: 800; line-height: 1.25; }
        .rekom-kartu span { font-size: 14.5px; font-weight: 700; color: var(--k-kopi); font-variant-numeric: tabular-nums; }
        .rekom-kartu .k-btn { margin-top: 8px; }
        .label-rekom { display: inline-flex; align-items: center; gap: 6px; }
        .label-rekom svg { width: 18px; height: 18px; color: var(--k-karamel-teks); }

        /* Bar keranjang */
        .bar-tas { display: none; }
        .bar-tas.visible { display: block; }
        .bar-tas .k-bar-bawah__isi { display: flex; gap: 10px; align-items: center; }
        .ringkas {
            flex: 1; display: flex; align-items: center; gap: 12px; min-height: 52px; padding: 6px 12px 6px 6px;
            background: var(--k-krem); border: 0; border-radius: 16px; text-align: left; min-width: 0;
        }
        .ringkas__ikon { width: 40px; height: 40px; border-radius: 12px; background: var(--k-putih); display: grid; place-items: center; color: var(--k-espresso); flex-shrink: 0; }
        .ringkas__ikon svg { width: 20px; height: 20px; }
        .ringkas small { display: block; font-size: 13px; font-weight: 700; color: var(--k-kopi); line-height: 1.2; }
        .ringkas strong { display: block; font-size: 18px; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; }
        .bar-tas .k-btn { flex-shrink: 0; min-height: 52px; padding-inline: 22px; }

        /* Isi lembar keranjang */
        .tas-item { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--k-garis); }
        .tas-item:last-child { border-bottom: 0; }
        .tas-item__nama { font-weight: 800; font-size: 15.5px; line-height: 1.3; }
        .tas-item__harga { font-size: 14px; color: var(--k-abu); font-variant-numeric: tabular-nums; }
        .tas-item__sub { min-width: 84px; text-align: right; font-weight: 800; font-variant-numeric: tabular-nums; }
        .tas-total { display: flex; justify-content: space-between; align-items: baseline; padding: 16px 0 14px; border-top: 1.5px dashed var(--k-garis-tegas); margin-top: 4px; }
        .tas-total span { color: var(--k-abu); font-weight: 700; }
        .tas-total strong { font-size: 22px; font-weight: 800; font-variant-numeric: tabular-nums; }
    </style>
</head>
<body>
@php
    $nama = (string) session('nama_pemesan');
    $sapaan = \Illuminate\Support\Str::startsWith($nama, 'Tamu ') || $nama === '' ? 'Halo' : 'Halo, ' . $nama;
@endphp

<div class="k-hal">
    <header class="k-atas" id="atas">
        <div class="k-kolom k-kolom--lebar">
            <div class="atas-baris">
                @include('partials.kreato.merek')
                <div class="k-atas__kanan">
                    <span class="k-pil-meja"><x-k-ikon nama="meja" />{{ session('no_meja') }}</span>
                    <button type="button" class="k-ikon-btn tombol-tas" onclick="toggleModal()" aria-label="Lihat keranjang">
                        <x-k-ikon nama="tas" />
                        <span class="angka-tas" id="cart-count" data-nol="1">0</span>
                    </button>
                </div>
            </div>
            @if ($menus->isNotEmpty())
                <nav class="kategori" aria-label="Kategori menu">
                    <button type="button" class="k-chip is-aktif" aria-pressed="true" onclick="filterKategori('semua', this)">Semua</button>
                    @foreach ($menus->keys() as $kategori)
                        <button type="button" class="k-chip" aria-pressed="false" onclick="filterKategori('{{ Str::slug($kategori) }}', this)">{{ $kategori }}</button>
                    @endforeach
                </nav>
            @endif
        </div>
    </header>

    <main class="k-kolom k-kolom--lebar" style="padding-bottom:120px">
        <div class="sapa">
            <h1>{{ $sapaan }}</h1>
            <p>Mau pesan apa hari ini?</p>
        </div>

        @if ($errors->any())
            <div class="k-alert k-alert--galat" role="alert" style="margin-top:12px">
                <x-k-ikon nama="peringatan" />
                <div>@foreach ($errors->all() as $pesan)<p>{{ $pesan }}</p>@endforeach</div>
            </div>
        @endif

        {{-- Rekomendasi (Apriori): muncul setelah ada isi keranjang --}}
        <section id="rekomendasi-section" class="bagian" style="display:none" aria-labelledby="judul-rekom">
            <h2 class="bagian__judul" id="judul-rekom"><span class="label-rekom"><x-k-ikon nama="bintang" />Cocok dipesan bareng</span></h2>
            <div class="rekom" id="rekomendasi-list"></div>
        </section>

        @forelse ($menus as $kategori => $items)
            <section class="bagian kategori-section" data-kategori="{{ Str::slug($kategori) }}">
                <h2 class="bagian__judul">{{ $kategori }} <small>{{ $items->count() }} menu</small></h2>
                <div class="daftar">
                    @foreach ($items as $menu)
                        <article class="menu" id="menu-{{ $menu->id_menu }}" data-qty="0">
                            <div class="menu__foto">
                                {{-- Belum ada foto / file hilang: pakai foto cadangan sesuai jenis menu --}}
                                <img src="{{ $menu->gambar_url }}" alt="" width="400" height="400" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src={{ Js::from($menu->gambar_cadangan_url) }}">
                            </div>
                            <div class="menu__isi">
                                <h3 class="menu__nama">{{ $menu->nama_menu }}</h3>
                                @if ($menu->deskripsi)
                                    <p class="menu__ket">{{ $menu->deskripsi }}</p>
                                @endif
                                <div class="menu__bawah">
                                    <span class="harga">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                    <button type="button" class="btn-tambah" onclick="addToCart(@js($menu->id_menu))" aria-label="Tambah {{ $menu->nama_menu }}">
                                        <x-k-ikon nama="tambah" stroke-width="2.8" />
                                    </button>
                                    <span class="stepper">
                                        <button type="button" onclick="removeFromCart(@js($menu->id_menu))" aria-label="Kurangi {{ $menu->nama_menu }}"><x-k-ikon nama="kurang" stroke-width="2.8" /></button>
                                        <span class="qty" id="qty-{{ $menu->id_menu }}" aria-live="polite">0</span>
                                        <button type="button" onclick="addToCart(@js($menu->id_menu))" aria-label="Tambah {{ $menu->nama_menu }}"><x-k-ikon nama="tambah" stroke-width="2.8" /></button>
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="k-kosong">
                <div class="k-kosong__ikon"><x-k-ikon nama="cangkir" /></div>
                <p class="k-kosong__judul">Menu belum tersedia</p>
                <p>Semua menu sedang habis. Silakan tanya kasir untuk pilihan lain.</p>
            </div>
        @endforelse
    </main>

    {{-- Bar keranjang --}}
    <div class="k-bar-bawah bar-tas" id="cart-bar">
        <div class="k-bar-bawah__isi">
            <button type="button" class="ringkas" onclick="toggleModal()" aria-label="Lihat isi keranjang">
                <span class="ringkas__ikon"><x-k-ikon nama="tas" /></span>
                <span><small id="bar-count">0 item</small><strong id="bar-total">Rp 0</strong></span>
            </button>
            <button type="button" class="k-btn k-btn--utama" onclick="goCheckout(this)">Lanjut</button>
        </div>
    </div>

    {{-- Lembar keranjang --}}
    <div class="k-tirai k-tirai--lembar" id="modal-overlay" onclick="closeModalOutside(event)">
        <div class="k-lembar" role="dialog" aria-modal="true" aria-labelledby="judul-tas">
            <div class="k-lembar__pegangan"></div>
            <div class="k-lembar__kepala">
                <h2 class="k-lembar__judul" id="judul-tas">Pesananmu</h2>
                <button type="button" class="k-ikon-btn" onclick="toggleModal()" aria-label="Tutup"><x-k-ikon nama="silang" /></button>
            </div>
            <div id="modal-items"></div>
            <div id="modal-footer">
                <div class="tas-total"><span>Total</span><strong id="modal-total">Rp 0</strong></div>
                <button type="button" class="k-btn k-btn--utama k-btn--penuh" onclick="goCheckout(this)">Lanjut ke pembayaran</button>
            </div>
        </div>
    </div>

    <div class="k-toast-wadah" id="toast" aria-live="assertive"></div>
</div>

{{-- Ikon untuk dipakai ulang oleh JavaScript --}}
<template id="ikon-kurang"><x-k-ikon nama="kurang" stroke-width="2.8" /></template>
<template id="ikon-tambah"><x-k-ikon nama="tambah" stroke-width="2.8" /></template>
<template id="ikon-galat"><x-k-ikon nama="peringatan" /></template>
<template id="ikon-tas"><x-k-ikon nama="tas" /></template>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let cart = @json($cart);
    const sibuk = new Set();
    const ikon = (nama) => document.getElementById('ikon-' + nama).innerHTML;

    function initCart() {
        Object.entries(cart).forEach(([id, item]) => setQty(id, item.qty));
        updateUI();
        fetchRekomendasi();
    }

    function esc(teks) {
        return String(teks ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

    function toast(pesan, jenis = 'galat') {
        const wadah = document.getElementById('toast');
        const el = document.createElement('div');
        el.className = 'k-toast k-toast--' + jenis;
        el.innerHTML = ikon('galat') + '<span>' + esc(pesan) + '</span>';
        wadah.appendChild(el);
        setTimeout(() => { el.classList.add('is-keluar'); setTimeout(() => el.remove(), 200); }, 3600);
    }

    function setQty(id, qty) {
        const el = document.getElementById('qty-' + id);
        if (el) el.textContent = qty;
        const kartu = document.getElementById('menu-' + id);
        if (kartu) kartu.dataset.qty = qty;
    }

    // Kirim perubahan keranjang ke server; pesan galat dibuat jelas untuk pelanggan
    async function kirimKeranjang(url, id) {
        let r;
        try {
            r = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ id_menu: id })
            });
        } catch (e) {
            throw new Error('Koneksi terputus. Periksa internet lalu coba lagi.');
        }
        let data = null;
        try { data = await r.json(); } catch (e) {}
        if (r.status === 419) throw new Error('Sesi sudah habis. Muat ulang halaman ini.');
        if (r.status === 429) throw new Error('Terlalu cepat. Tunggu sebentar lalu coba lagi.');
        if (r.status === 404) throw new Error('Menu ini baru saja habis. Pilih menu lain, ya.');
        if (!r.ok || !data || !data.success) throw new Error((data && data.message) || 'Keranjang gagal diperbarui. Coba lagi.');
        return data;
    }

    async function ubahKeranjang(url, id) {
        id = String(id);
        if (sibuk.has(id)) return;
        sibuk.add(id);
        const kartu = document.getElementById('menu-' + id);
        kartu?.classList.add('is-sibuk');
        try {
            const data = await kirimKeranjang(url, id);
            cart = data.cart;
            setQty(id, cart[id]?.qty || 0);
            updateUI();
            fetchRekomendasi();
        } catch (e) {
            toast(e.message);
        } finally {
            sibuk.delete(id);
            kartu?.classList.remove('is-sibuk');
        }
    }

    function addToCart(id) {
        ubahKeranjang('{{ route("order.addToCart") }}', id);
    }

    function removeFromCart(id) {
        if (!cart[id] || cart[id].qty <= 0) return;
        ubahKeranjang('{{ route("order.removeFromCart") }}', id);
    }

    // Rekomendasi dari pola pesanan (Apriori)
    function fetchRekomendasi() {
        const cartNames = Object.values(cart).map(i => i.nama_menu);
        const section = document.getElementById('rekomendasi-section');

        if (cartNames.length === 0) {
            section.style.display = 'none';
            return;
        }

        const params = cartNames.map(n => `items[]=${encodeURIComponent(n)}`).join('&');

        fetch(`{{ route('rekomendasi.menu') }}?${params}`, { headers: { 'Accept': 'application/json' } })
            .then(r => r.ok ? r.json() : [])
            .then(data => {
                const list = document.getElementById('rekomendasi-list');
                if (!Array.isArray(data) || data.length === 0) {
                    section.style.display = 'none';
                    return;
                }
                section.style.display = 'block';
                list.innerHTML = data.map(item => `
                    <div class="rekom-kartu">
                        ${item.gambar ? `<img src="${esc(item.gambar)}" alt="" loading="lazy">` : ''}
                        <b>${esc(item.nama_menu)}</b>
                        <span>${rupiah(item.harga)}</span>
                        <button type="button" class="k-btn k-btn--kedua k-btn--kecil"
                            data-id="${esc(item.id_menu)}" onclick="addToCart(this.dataset.id)">
                            ${ikon('tambah')} Tambah
                        </button>
                    </div>
                `).join('');
            })
            .catch(() => { section.style.display = 'none'; });
    }

    function updateUI() {
        const items = Object.values(cart);
        const count = items.reduce((s, i) => s + i.qty, 0);
        const total = items.reduce((s, i) => s + (i.harga * i.qty), 0);

        const badge = document.getElementById('cart-count');
        badge.textContent = count;
        badge.dataset.nol = count > 0 ? '0' : '1';

        const bar = document.getElementById('cart-bar');
        if (count > 0) {
            bar.classList.add('visible');
            document.getElementById('bar-count').textContent = count + ' item';
            document.getElementById('bar-total').textContent = rupiah(total);
        } else {
            bar.classList.remove('visible');
        }

        document.getElementById('modal-total').textContent = rupiah(total);
        document.getElementById('modal-footer').hidden = items.length === 0;

        const container = document.getElementById('modal-items');
        if (items.length === 0) {
            container.innerHTML = `
                <div class="k-kosong">
                    <div class="k-kosong__ikon">${ikon('tas')}</div>
                    <p class="k-kosong__judul">Keranjang masih kosong</p>
                    <p>Ketuk tombol + pada menu untuk menambah pesanan.</p>
                </div>`;
        } else {
            container.innerHTML = items.map(item => `
                <div class="tas-item">
                    <div style="flex:1;min-width:0">
                        <p class="tas-item__nama">${esc(item.nama_menu)}</p>
                        <p class="tas-item__harga">${rupiah(item.harga)}</p>
                    </div>
                    <span class="stepper">
                        <button type="button" data-id="${esc(item.id_menu)}" onclick="removeFromCart(this.dataset.id)" aria-label="Kurangi ${esc(item.nama_menu)}">${ikon('kurang')}</button>
                        <span class="qty">${item.qty}</span>
                        <button type="button" data-id="${esc(item.id_menu)}" onclick="addToCart(this.dataset.id)" aria-label="Tambah ${esc(item.nama_menu)}">${ikon('tambah')}</button>
                    </span>
                    <span class="tas-item__sub">${rupiah(item.harga * item.qty)}</span>
                </div>
            `).join('');
        }
    }

    function filterKategori(slug, btn) {
        document.querySelectorAll('.kategori .k-chip').forEach(b => {
            b.classList.remove('is-aktif');
            b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-aktif');
        btn.setAttribute('aria-pressed', 'true');
        document.querySelectorAll('.kategori-section').forEach(sec => {
            sec.style.display = (slug === 'semua' || sec.dataset.kategori === slug) ? '' : 'none';
        });
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function toggleModal() {
        updateUI();
        document.getElementById('modal-overlay').classList.toggle('is-buka');
    }

    function closeModalOutside(e) {
        if (e.target === document.getElementById('modal-overlay')) {
            document.getElementById('modal-overlay').classList.remove('is-buka');
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') document.getElementById('modal-overlay').classList.remove('is-buka');
    });

    function goCheckout(btn) {
        if (Object.keys(cart).length === 0) {
            toast('Keranjang masih kosong. Pilih menu dulu, ya.');
            return;
        }
        if (btn) { btn.classList.add('is-loading'); btn.textContent = 'Membuka...'; }
        window.location.href = '{{ route("order.checkout") }}';
    }

    // Garis bawah header muncul saat halaman digulir
    const atas = document.getElementById('atas');
    window.addEventListener('scroll', () => atas.classList.toggle('is-gulir', window.scrollY > 4), { passive: true });

    // Kembali dari halaman berikutnya (bfcache): pulihkan tombol
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('.k-btn.is-loading').forEach(b => {
            b.classList.remove('is-loading');
            b.textContent = b.closest('.k-lembar') ? 'Lanjut ke pembayaran' : 'Lanjut';
        });
    });

    initCart();
</script>
</body>
</html>
