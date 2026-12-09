<!DOCTYPE html>
<html lang="id" class="tanpa-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kreato Coffee · Pesan atau masuk</title>
    <script>document.documentElement.classList.remove('tanpa-js');</script>
    @include('partials.kreato.head')
    <style>
        body { min-height: 100vh; min-height: 100dvh; display: flex; flex-direction: column; background: var(--k-busa); }

        .atas { padding: 20px 24px; }
        .atas .k-merek__sub { letter-spacing: .02em; }

        .isi { flex: 1; display: flex; justify-content: center; padding: 4px 20px 32px; }
        .kolom { width: 100%; max-width: 440px; }

        /* ---------- Kepala: logo bintang Kreato "berdiri" di atas pil, seperti maskot di referensi ---------- */
        .kepala { text-align: center; }
        .ilustrasi { display: flex; flex-direction: column; align-items: center; }
        .ilustrasi > svg { width: 104px; height: 104px; margin-bottom: -10px; position: relative; z-index: 0; }
        .pil-aman {
            position: relative; z-index: 1;
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 14px; border-radius: 99px; background: #fff;
            border: 1px solid var(--k-garis); box-shadow: var(--k-bayangan);
            font-size: 13px; font-weight: 800; color: var(--k-matcha-teks);
        }
        .pil-aman svg { width: 16px; height: 16px; }
        .kepala h1 { margin-top: 18px; font-size: clamp(32px, 7vw, 40px); font-weight: 900; letter-spacing: -.025em; line-height: 1.1; }
        .kepala p { margin: 10px auto 0; max-width: 34ch; color: var(--k-abu); font-size: 16px; line-height: 1.55; }

        /* ---------- Pilihan peran ---------- */
        .tab-peran {
            margin: 28px 0 24px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 4px;
            padding: 5px; background: #fff; border: 1px solid var(--k-garis); border-radius: 18px;
            box-shadow: var(--k-bayangan);
        }
        .tab-peran button {
            min-height: 44px; border: 0; border-radius: 13px; background: transparent;
            font: inherit; font-size: 15px; font-weight: 800; color: var(--k-kopi); cursor: pointer;
            transition: background var(--k-cepat) var(--k-ease), color var(--k-cepat) var(--k-ease);
        }
        .tab-peran button:hover { background: var(--k-krem); color: var(--k-espresso); }
        .tab-peran button[aria-selected="true"] { background: var(--k-espresso); color: #fff; }
        .tab-peran button:focus-visible { outline: 3px solid var(--k-karamel); outline-offset: 2px; }

        /* ---------- Panel pelanggan ---------- */
        .langkah-pesan { list-style: none; display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; counter-reset: langkah; }
        .langkah-pesan li {
            counter-increment: langkah;
            background: #fff; border: 1px solid var(--k-garis); border-radius: var(--k-r);
            padding: 14px 8px 12px; text-align: center; font-size: 14px; font-weight: 800; line-height: 1.3;
        }
        .langkah-pesan li svg { width: 26px; height: 26px; color: var(--k-ceri); display: block; margin: 0 auto 8px; }
        .langkah-pesan li span { display: block; margin-top: 2px; font-size: 12.5px; font-weight: 600; color: var(--k-abu); }
        .catatan-qr { margin: 16px auto 0; font-size: 14.5px; line-height: 1.5; color: var(--k-abu); text-align: center; text-wrap: balance; }
        .catatan-qr svg { display: inline-block; width: 18px; height: 18px; margin-right: 6px; vertical-align: -4px; color: var(--k-kopi); }

        /* ---------- Panel staf ---------- */
        .label-baris { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        .label-baris .k-label { margin-bottom: 8px; }
        .peran-otomatis { font-size: 13px; font-weight: 800; color: var(--k-matcha-teks); white-space: nowrap; }
        .field-ikon { position: relative; }
        .field-ikon > svg { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--k-abu); pointer-events: none; }
        .field-ikon .k-input { padding-left: 48px; }
        .sandi .k-input { padding-right: 56px; }
        .sandi button {
            position: absolute; right: 4px; top: 50%; transform: translateY(-50%);
            width: 44px; height: 44px; border: 0; background: none; border-radius: 10px;
            color: var(--k-abu); display: grid; place-items: center; cursor: pointer;
        }
        .sandi button:hover { background: var(--k-krem); color: var(--k-espresso); }
        .sandi button svg { width: 20px; height: 20px; }
        .ingat { display: flex; align-items: center; gap: 10px; font-size: 15px; color: var(--k-kopi); margin: 0 0 18px; min-height: 44px; cursor: pointer; }
        .ingat input { width: 20px; height: 20px; accent-color: var(--k-ceri); }
        .panel .k-alert { margin-bottom: 18px; }
        .catatan-staf { margin-top: 18px; text-align: center; font-size: 13.5px; color: var(--k-abu); line-height: 1.5; }

        .k-btn svg { width: 20px; height: 20px; }

        .kaki { padding: 0 20px 24px; text-align: center; font-size: 13px; color: var(--k-abu); }

        /* Tanpa JavaScript: tampilkan semua panel agar staf tetap bisa masuk */
        html.tanpa-js .tab-peran { display: none; }
        html.tanpa-js .panel[hidden] { display: block !important; margin-bottom: 32px; }

        @media (min-width: 640px) {
            .atas { padding: 28px 40px; }
            .isi { padding-top: 8px; }
            .ilustrasi > svg { width: 120px; height: 120px; }
        }
        @media (max-width: 359px) {
            .tab-peran button { font-size: 14px; }
            .langkah-pesan { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header class="atas">
        @include('partials.kreato.merek', ['sub' => 'Coffee & Eatery'])
    </header>

    <main class="isi">
        <div class="kolom">
            <div class="kepala">
                <div class="ilustrasi" aria-hidden="true">
                    <x-k-logo />
                    <span class="pil-aman"><x-k-ikon nama="perisai" />Akses aman</span>
                </div>
                <h1>Selamat datang</h1>
                <p>Pesan menu tanpa login, atau masuk sebagai staf untuk mengelola kasir dan laporan.</p>
            </div>

            @php
                // Ada galat login / isian lama → langsung buka panel staf
                $bukaStaf = $errors->any() || old('identitas');
            @endphp

            <div class="tab-peran" role="tablist" aria-label="Masuk sebagai">
                <button type="button" role="tab" id="tab-pelanggan" data-peran="pelanggan" aria-controls="panel-pelanggan"
                        aria-selected="{{ $bukaStaf ? 'false' : 'true' }}" tabindex="{{ $bukaStaf ? '-1' : '0' }}">Pelanggan</button>
                <button type="button" role="tab" id="tab-kasir" data-peran="kasir" aria-controls="panel-staf"
                        aria-selected="{{ $bukaStaf ? 'true' : 'false' }}" tabindex="{{ $bukaStaf ? '0' : '-1' }}">Kasir</button>
                <button type="button" role="tab" id="tab-admin" data-peran="admin" aria-controls="panel-staf"
                        aria-selected="false" tabindex="-1">Admin</button>
            </div>

            {{-- ===== Pelanggan: tanpa login, langsung pesan ===== --}}
            <section class="panel" id="panel-pelanggan" role="tabpanel" aria-labelledby="tab-pelanggan" @if ($bukaStaf) hidden @endif>
                <ol class="langkah-pesan">
                    <li><x-k-ikon nama="meja" />Pilih meja<span>nomor di meja</span></li>
                    <li><x-k-ikon nama="cangkir" />Pilih menu<span>kopi & camilan</span></li>
                    <li><x-k-ikon nama="uang" />Bayar<span>online / di kasir</span></li>
                </ol>
                <a class="k-btn k-btn--utama k-btn--penuh" href="{{ route('order.index') }}" id="tombol-pesan">
                    Pesan sekarang <x-k-ikon nama="lanjut" />
                </a>
                <p class="catatan-qr"><x-k-ikon nama="qr" />Sedang di kafe? Scan QR di meja, tidak perlu login.</p>
            </section>

            {{-- ===== Staf (kasir & admin): satu form, peran ditentukan dari akun ===== --}}
            <section class="panel" id="panel-staf" role="tabpanel" aria-labelledby="tab-kasir" @unless ($bukaStaf) hidden @endunless>
                <form action="{{ route('login.proses') }}" method="POST" id="form-masuk" novalidate>
                    @csrf

                    @if ($errors->any())
                        <div class="k-alert k-alert--galat" role="alert">
                            <x-k-ikon nama="peringatan" />
                            <p>{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <div class="k-field">
                        <label class="k-label" for="identitas">ID staf / email</label>
                        <div class="field-ikon">
                            <x-k-ikon nama="surat" />
                            <input class="k-input" type="text" name="identitas" id="identitas" value="{{ old('identitas') }}"
                                   placeholder="Contoh: KSR001" autocomplete="username"
                                   autocapitalize="none" spellcheck="false" required
                                   @error('identitas') aria-invalid="true" @enderror>
                        </div>
                        <p class="k-galat" id="galat-identitas" hidden><x-k-ikon nama="peringatan" /><span>Isi ID staf atau email.</span></p>
                    </div>

                    <div class="k-field">
                        <div class="label-baris">
                            <label class="k-label" for="password">Password</label>
                            <span class="peran-otomatis" title="Halaman tujuan (kasir atau admin) ditentukan dari akunmu">Peran otomatis</span>
                        </div>
                        <div class="field-ikon sandi">
                            <x-k-ikon nama="gembok" />
                            <input class="k-input" type="password" name="password" id="password" autocomplete="current-password" required
                                   @error('password') aria-invalid="true" @enderror>
                            <button type="button" id="lihat-sandi" aria-controls="password" aria-label="Tampilkan password" aria-pressed="false">
                                <span class="ikon-buka"><x-k-ikon nama="mata" /></span>
                                <span class="ikon-tutup" hidden><x-k-ikon nama="mata-tutup" /></span>
                            </button>
                        </div>
                        <p class="k-galat" id="galat-password" hidden><x-k-ikon nama="peringatan" /><span>Isi password.</span></p>
                    </div>

                    <label class="ingat">
                        <input type="checkbox" name="remember" value="1"> Tetap masuk di perangkat ini
                    </label>

                    <button type="submit" class="k-btn k-btn--utama k-btn--penuh" id="tombol-masuk">
                        <span class="teks">Masuk sekarang</span> <x-k-ikon nama="lanjut" />
                    </button>

                    <p class="catatan-staf">Akun dan peran ditentukan dari data yang dibuat admin.</p>
                </form>
            </section>
        </div>
    </main>

    <footer class="kaki">© {{ date('Y') }} Kreato Coffee</footer>

    <script>
        (function () {
            const KUNCI = 'kreatoTabMasuk';
            const tabs = Array.from(document.querySelectorAll('.tab-peran [role="tab"]'));
            const panelPelanggan = document.getElementById('panel-pelanggan');
            const panelStaf = document.getElementById('panel-staf');
            const identitas = document.getElementById('identitas');
            const contoh = { kasir: 'Contoh: KSR001', admin: 'Contoh: ADM001' };
            const bukaStaf = @json((bool) $bukaStaf);

            function pilih(peran, fokus) {
                tabs.forEach((t) => {
                    const aktif = t.dataset.peran === peran;
                    t.setAttribute('aria-selected', String(aktif));
                    t.tabIndex = aktif ? 0 : -1;
                    if (aktif && fokus) t.focus();
                });
                const staf = peran !== 'pelanggan';
                panelPelanggan.hidden = staf;
                panelStaf.hidden = !staf;
                if (staf) {
                    panelStaf.setAttribute('aria-labelledby', 'tab-' + peran);
                    identitas.placeholder = contoh[peran];
                }
                try { localStorage.setItem(KUNCI, peran); } catch (e) {}
            }

            tabs.forEach((t, i) => {
                t.addEventListener('click', () => {
                    pilih(t.dataset.peran);
                    if (t.dataset.peran !== 'pelanggan' && !identitas.value) identitas.focus();
                });
                // Panah kiri/kanan berpindah tab (pola tablist standar)
                t.addEventListener('keydown', (e) => {
                    const arah = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
                    if (!arah) return;
                    e.preventDefault();
                    pilih(tabs[(i + arah + tabs.length) % tabs.length].dataset.peran, true);
                });
            });

            // Perangkat kasir/admin langsung membuka tab terakhir yang dipakai.
            // Pelanggan yang baru pertama kali membuka halaman ini melihat tab Pelanggan.
            let terakhir = null;
            try { terakhir = localStorage.getItem(KUNCI); } catch (e) {}
            if (bukaStaf) {
                pilih(terakhir === 'admin' ? 'admin' : 'kasir');
            } else if (terakhir === 'kasir' || terakhir === 'admin') {
                pilih(terakhir);
            }

            // ----- Lihat / sembunyikan password -----
            const tombolLihat = document.getElementById('lihat-sandi');
            const sandi = document.getElementById('password');
            tombolLihat.addEventListener('click', () => {
                const tampil = sandi.type === 'password';
                sandi.type = tampil ? 'text' : 'password';
                tombolLihat.setAttribute('aria-pressed', String(tampil));
                tombolLihat.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
                tombolLihat.querySelector('.ikon-buka').hidden = tampil;
                tombolLihat.querySelector('.ikon-tutup').hidden = !tampil;
            });

            // ----- Cek kolom kosong di dekat kolomnya, lalu loading di tombol -----
            const tombolMasuk = document.getElementById('tombol-masuk');
            document.getElementById('form-masuk').addEventListener('submit', (e) => {
                let kosong = false;
                [['identitas', 'galat-identitas'], ['password', 'galat-password']].forEach(([id, galat]) => {
                    const el = document.getElementById(id);
                    const salah = !el.value.trim();
                    document.getElementById(galat).hidden = !salah;
                    el.setAttribute('aria-invalid', salah ? 'true' : 'false');
                    if (salah && !kosong) { el.focus(); kosong = true; }
                });
                if (kosong) { e.preventDefault(); return; }
                tombolMasuk.classList.add('is-loading');
                tombolMasuk.querySelector('.teks').textContent = 'Memeriksa akun...';
            });

            // Tombol "Pesan sekarang" juga diberi tanda loading
            document.getElementById('tombol-pesan').addEventListener('click', function () {
                this.classList.add('is-loading');
            });

            window.addEventListener('pageshow', (e) => {
                if (!e.persisted) return;
                tombolMasuk.classList.remove('is-loading');
                tombolMasuk.querySelector('.teks').textContent = 'Masuk sekarang';
                document.getElementById('tombol-pesan').classList.remove('is-loading');
            });
        })();
    </script>
</body>
</html>
