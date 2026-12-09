<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Pesan dari meja · Kreato Coffee</title>
    @include('partials.kreato.head')
    <style>
        .sambut { padding: 28px 0 22px; }
        .sambut h1 { font-size: 30px; font-weight: 800; line-height: 1.15; letter-spacing: -.015em; margin-top: 26px; }
        .sambut p { color: var(--k-kopi); font-size: 16.5px; margin-top: 6px; max-width: 34ch; }

        .langkah { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .langkah h2 { font-size: 18px; font-weight: 800; }
        .langkah span { font-size: 14px; color: var(--k-abu); font-weight: 600; }

        .grid-meja { display: grid; grid-template-columns: repeat(auto-fill, minmax(62px, 1fr)); gap: 10px; border: 0; }
        .meja { position: relative; }
        .meja input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .meja span {
            display: grid; place-items: center; aspect-ratio: 1; min-height: 56px;
            border-radius: 16px; background: var(--k-busa); border: 1.5px solid var(--k-garis-tegas);
            font-size: 21px; font-weight: 800; font-variant-numeric: tabular-nums;
            transition: background-color var(--k-cepat) ease, border-color var(--k-cepat) ease, color var(--k-cepat) ease, transform 120ms ease;
        }
        .meja input:hover + span { border-color: var(--k-kopi); }
        .meja input:checked + span { background: var(--k-ceri); border-color: var(--k-ceri); color: #fff; transform: scale(1.04); }
        .meja input:focus-visible + span { outline: 3px solid var(--k-karamel); outline-offset: 2px; }

        .pemisah { height: 1px; background: var(--k-garis); margin: 24px 0 20px; }

        details.opsi { border: 1px solid var(--k-garis); border-radius: var(--k-r); margin-bottom: 20px; }
        details.opsi summary {
            list-style: none; cursor: pointer; padding: 14px 16px; display: flex; align-items: center; gap: 10px;
            font-weight: 800; font-size: 15px;
        }
        details.opsi summary::-webkit-details-marker { display: none; }
        details.opsi summary svg { width: 20px; height: 20px; color: var(--k-kopi); }
        details.opsi summary .panah { margin-left: auto; transition: transform var(--k-cepat) ease; }
        details.opsi[open] summary .panah { transform: rotate(90deg); }
        details.opsi summary small { display: block; font-weight: 600; color: var(--k-abu); font-size: 13.5px; }
        details.opsi .isi { padding: 0 16px 4px; }

        .tutup { text-align: center; padding: 12px 4px 4px; }
        .tutup .k-kosong__ikon { background: var(--k-karamel-muda); color: var(--k-karamel-teks); }

        /* Tablet tegak: kolom tunggal di tengah supaya formulir tidak terlalu lebar */
        @media (min-width: 600px) and (max-width: 899px) {
            .tata { max-width: 560px; margin: 0 auto; }
        }
        @media (min-width: 900px) {
            .tata { display: grid; grid-template-columns: 1fr 480px; gap: 56px; align-items: center; min-height: calc(100dvh - 80px); }
            .sambut h1 { font-size: 44px; }
            .sambut p { font-size: 18px; }
        }
    </style>
</head>
<body>
<div class="k-hal">
    <main class="k-kolom k-kolom--lebar" style="flex:1">
        <div class="tata">
            <header class="sambut">
                @include('partials.kreato.merek')
                <h1>Pesan langsung dari mejamu</h1>
                <p>Pilih nomor meja, pilih menu, lalu bayar online atau di kasir. Pesanan kami antar ke meja.</p>
            </header>

            <section class="k-kartu k-kartu--bayang" aria-labelledby="judul-meja">
                @if ($pesanTutup)
                    <div class="tutup" role="status">
                        <div class="k-kosong__ikon"><x-k-ikon nama="jam" /></div>
                        <p class="k-kosong__judul" id="judul-meja">Pemesanan dari meja sedang tutup</p>
                        <p style="color:var(--k-abu)">{{ $pesanTutup }}</p>
                    </div>
                @else
                    <form action="{{ route('order.storeInfo') }}" method="POST" id="form-meja" novalidate>
                        @csrf

                        {{-- Satu QR untuk semua meja: pelanggan memilih nomornya sendiri --}}
                        <fieldset style="border:0">
                            <legend class="langkah"><h2 id="judul-meja">Kamu duduk di meja berapa?</h2></legend>
                            <p class="k-bantuan" style="margin:-6px 0 14px">Nomornya tertempel di mejamu.</p>
                            {{-- Wajib dipilih dicek oleh JS (galat-meja) & server; tanpa atribut required supaya
                                 pembaca layar tidak mengumumkan "tidak valid" sebelum pelanggan memilih --}}
                            <div class="grid-meja" role="radiogroup" aria-labelledby="judul-meja" aria-required="true"
                                 aria-describedby="galat-meja">
                                @foreach ($daftarMeja as $meja)
                                    <label class="meja">
                                        <input type="radio" name="no_meja" value="{{ $meja }}"
                                            @checked(old('no_meja', $mejaTerpilih) === $meja)
                                            @error('no_meja') aria-invalid="true" @enderror>
                                        <span aria-hidden="true">{{ trim(str_replace('Meja', '', $meja)) }}</span>
                                        <span class="sr-only">{{ $meja }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="k-galat" id="galat-meja" @if (! $errors->has('no_meja')) hidden @endif>
                                <x-k-ikon nama="peringatan" />
                                <span>{{ $errors->first('no_meja') ?: 'Ketuk nomor meja tempat kamu duduk.' }}</span>
                            </p>
                        </fieldset>

                        <div class="pemisah"></div>

                        {{-- Nama wajib: dipakai kasir & barista memanggil, supaya pesanan tidak tertukar.
                             Dicek oleh JS (galat-nama) & server, sama seperti pilihan meja. --}}
                        <div class="k-field">
                            <label class="k-label" for="nama_pemesan">Nama kamu</label>
                            <input class="k-input" type="text" id="nama_pemesan" name="nama_pemesan" maxlength="100"
                                placeholder="Contoh: Rani" value="{{ old('nama_pemesan') }}"
                                autocomplete="given-name" aria-required="true" aria-describedby="bantuan-nama galat-nama"
                                @error('nama_pemesan') aria-invalid="true" @enderror>
                            <p class="k-bantuan" id="bantuan-nama">Kami panggil nama ini saat pesanan diantar, supaya tidak tertukar.</p>
                            <p class="k-galat" id="galat-nama" @if (! $errors->has('nama_pemesan')) hidden @endif>
                                <x-k-ikon nama="peringatan" />
                                <span>{{ $errors->first('nama_pemesan') ?: 'Tulis namamu supaya pesananmu tidak tertukar.' }}</span>
                            </p>
                        </div>

                        <details class="opsi" @if ($errors->hasAny(['no_wa', 'email']) || old('no_wa') || old('email')) open @endif>
                            {{-- Nomor & email hanya disimpan di data pesanan (dilihat kasir/admin), tidak mengirim struk otomatis.
                                 Struk diunduh / dibagikan pelanggan sendiri di halaman akhir pesanan. --}}
                            <summary>
                                <x-k-ikon nama="surat" />
                                <span>Nomor WhatsApp atau email<small>Opsional, untuk dihubungi kalau ada kendala pesanan</small></span>
                                <x-k-ikon nama="lanjut" class="panah" />
                            </summary>
                            <div class="isi">
                                <div class="k-field">
                                    <label class="k-label" for="no_wa">Nomor WhatsApp</label>
                                    <input class="k-input" type="tel" id="no_wa" name="no_wa" inputmode="tel"
                                        placeholder="Contoh: 08123456789" value="{{ old('no_wa') }}" autocomplete="tel"
                                        @error('no_wa') aria-invalid="true" @enderror>
                                    @error('no_wa')
                                        <p class="k-galat"><x-k-ikon nama="peringatan" /><span>{{ $message }}</span></p>
                                    @enderror
                                </div>
                                <div class="k-field">
                                    <label class="k-label" for="email">Email</label>
                                    <input class="k-input" type="email" id="email" name="email"
                                        placeholder="Contoh: nama@email.com" value="{{ old('email') }}" autocomplete="email"
                                        @error('email') aria-invalid="true" @enderror>
                                    @error('email')
                                        <p class="k-galat"><x-k-ikon nama="peringatan" /><span>{{ $message }}</span></p>
                                    @enderror
                                </div>
                            </div>
                        </details>

                        <button type="submit" class="k-btn k-btn--utama k-btn--penuh" id="btn-lanjut">
                            Lihat menu
                        </button>
                    </form>
                @endif
            </section>
        </div>
    </main>

    <footer class="k-kaki">© {{ date('Y') }} Kreato Coffee</footer>
</div>

<script>
    (function () {
        const form = document.getElementById('form-meja');
        if (!form) return;

        const galat = document.getElementById('galat-meja');
        form.querySelectorAll('input[name="no_meja"]').forEach((r) =>
            r.addEventListener('change', () => { galat.hidden = true; })
        );

        const nama = document.getElementById('nama_pemesan');
        const galatNama = document.getElementById('galat-nama');
        nama.addEventListener('input', () => {
            if (nama.value.trim().length >= 2) { galatNama.hidden = true; nama.removeAttribute('aria-invalid'); }
        });

        form.addEventListener('submit', function (e) {
            // Meja & nama wajib: pesan tampil di dekat isiannya, bukan popup browser
            const mejaKosong = !form.querySelector('input[name="no_meja"]:checked');
            const isiNama = nama.value.trim();
            const namaSalah = isiNama.length < 2;

            galat.hidden = !mejaKosong;
            galatNama.hidden = !namaSalah;
            if (namaSalah) {
                galatNama.querySelector('span').textContent = isiNama.length === 0
                    ? 'Tulis namamu supaya pesananmu tidak tertukar.'
                    : 'Nama minimal 2 huruf.';
                nama.setAttribute('aria-invalid', 'true');
            }

            if (mejaKosong || namaSalah) {
                e.preventDefault();
                const pertama = mejaKosong ? galat : galatNama;
                pertama.scrollIntoView({ behavior: 'smooth', block: 'center' });
                (mejaKosong ? form.querySelector('input[name="no_meja"]') : nama).focus({ preventScroll: true });
                return;
            }
            const btn = document.getElementById('btn-lanjut');
            btn.classList.add('is-loading');
            btn.textContent = 'Membuka menu...';
        });
    })();
</script>
</body>
</html>
