<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir · Kreato Coffee</title>
    @include('partials.kreato.head')
    @if (config('services.midtrans.client_key'))
        <script src="{{ config('services.midtrans.snap_url') }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @endif
    <style>
        :root {
            /* Panel tiket (gelap espresso) */
            --t-latar: #2B1D15;
            --t-latar-2: #3A2A21;
            --t-garis: #4D3A2F;
            --t-teks: #F6EEE7;
            --t-redup: #C2B1A5;
            --t-samar: #94806F;
        }

        html, body { height: 100%; }
        body { font-size: 15px; line-height: 1.45; }
        .angka { font-variant-numeric: tabular-nums; }

        /* ============ LAYOUT ============ */
        .pos { display: grid; grid-template-columns: minmax(0, 1fr) 390px; height: 100vh; height: 100dvh; }
        .ruang-menu { display: flex; flex-direction: column; min-width: 0; overflow: hidden; }

        /* ============ TOP BAR ============ */
        .topbar {
            display: flex; align-items: center; gap: 16px;
            padding: 12px 24px; min-height: 72px;
            background: var(--k-putih); border-bottom: 1px solid var(--k-garis);
        }
        .merek-kasir { display: flex; align-items: center; gap: 10px; flex-shrink: 0; min-width: 0; }
        .merek-kasir b { font-size: 16.5px; font-weight: 800; display: block; line-height: 1.15; white-space: nowrap; }
        .merek-kasir small { display: block; font-size: 13px; font-weight: 600; color: var(--k-abu); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px; }

        .mode { display: inline-flex; flex-shrink: 0; padding: 4px; border-radius: 14px; background: var(--k-krem); }
        .mode button {
            display: inline-flex; align-items: center; gap: 8px; border: 0; background: none;
            min-height: 40px; padding: 8px 14px; border-radius: 11px;
            font-size: 14.5px; font-weight: 800; color: var(--k-kopi); white-space: nowrap;
            transition: background-color var(--k-cepat) ease, color var(--k-cepat) ease;
        }
        .mode button[aria-pressed="true"] { background: var(--k-putih); color: var(--k-espresso); box-shadow: 0 1px 3px rgba(43, 29, 21, .14); }
        .lencana {
            min-width: 22px; height: 22px; padding: 0 7px; border-radius: 99px;
            background: var(--k-ceri); color: #fff; font-size: 12.5px; font-weight: 800;
            display: inline-flex; align-items: center; justify-content: center;
        }

        .cari { flex: 1; min-width: 140px; max-width: 420px; position: relative; }
        .cari input {
            width: 100%; min-height: 44px; padding: 10px 14px 10px 42px;
            border: 1.5px solid var(--k-garis); border-radius: 13px; background: var(--k-busa);
            transition: border-color var(--k-cepat) ease, background-color var(--k-cepat) ease;
        }
        .cari input:focus { outline: none; border-color: var(--k-ceri); background: var(--k-putih); }
        .cari svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--k-abu); }
        .cari kbd {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            font-family: inherit; font-size: 12px; color: var(--k-abu);
            border: 1px solid var(--k-garis); border-radius: 6px; padding: 1px 7px; background: var(--k-putih);
        }

        .ringkasan { margin-left: auto; display: flex; gap: 22px; align-items: center; }
        .ringkasan div { text-align: right; }
        .ringkasan small { display: block; font-size: 12.5px; font-weight: 600; color: var(--k-abu); white-space: nowrap; }
        .ringkasan strong { font-size: 16px; font-weight: 800; white-space: nowrap; }

        .akun { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .tombol-garis {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            min-height: 44px; min-width: 44px; padding: 8px 14px;
            border: 1px solid var(--k-garis-tegas); border-radius: 12px; background: var(--k-putih);
            font-size: 14.5px; font-weight: 800; text-decoration: none; color: var(--k-espresso);
            transition: background-color var(--k-cepat) ease;
        }
        .tombol-garis:hover { background: var(--k-krem); }
        .tombol-garis svg { width: 18px; height: 18px; flex-shrink: 0; }

        .putus {
            display: flex; align-items: center; gap: 10px; padding: 10px 24px;
            background: var(--k-karamel-muda); color: var(--k-karamel-teks); font-size: 14.5px; font-weight: 700;
            border-bottom: 1px solid #F1DDB8;
        }
        .putus svg { width: 20px; height: 20px; flex-shrink: 0; }

        /* ============ KATEGORI ============ */
        .kategori { display: flex; gap: 8px; padding: 16px 24px 6px; overflow-x: auto; scrollbar-width: none; flex-shrink: 0; }
        .kategori::-webkit-scrollbar { display: none; }
        .chip .jml { font-weight: 700; opacity: .6; margin-left: 6px; }

        /* ============ GRID MENU ============ */
        .daftar-menu { flex: 1; overflow-y: auto; padding: 12px 24px 40px; }
        .grid-menu { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 14px; }

        .tile {
            position: relative; display: flex; flex-direction: column; text-align: left;
            background: var(--k-putih); border: 1.5px solid var(--k-garis); border-radius: 16px;
            overflow: hidden; padding: 0;
            transition: border-color var(--k-cepat) ease, transform 100ms ease, box-shadow var(--k-cepat) ease;
        }
        .tile:hover { border-color: var(--k-garis-tegas); box-shadow: var(--k-bayangan); }
        .tile:active { transform: scale(.98); }
        .tile.ada { border-color: var(--k-ceri); box-shadow: 0 0 0 1.5px var(--k-ceri); }
        .tile-gambar { aspect-ratio: 4 / 3; width: 100%; background: var(--k-krem); display: grid; place-items: center; overflow: hidden; color: var(--k-kopi); }
        .tile-gambar img { width: 100%; height: 100%; object-fit: cover; }
        .tile-isi { padding: 10px 12px 12px; display: flex; flex-direction: column; gap: 4px; flex: 1; }
        .tile-nama { font-weight: 800; font-size: 15px; line-height: 1.3; }
        .tile-harga { color: var(--k-ceri-tua); font-weight: 800; margin-top: auto; }
        .tile-qty {
            position: absolute; top: 8px; right: 8px; min-width: 32px; height: 32px; padding: 0 9px;
            border-radius: 99px; background: var(--k-ceri); color: #fff; font-weight: 800; font-size: 14px;
            display: none; align-items: center; justify-content: center; box-shadow: 0 0 0 3px var(--k-putih);
        }
        .tile.ada .tile-qty { display: flex; }

        .kosong-menu { text-align: center; color: var(--k-abu); padding: 60px 20px; }
        .kosong-menu b { display: block; color: var(--k-espresso); font-size: 17px; font-weight: 800; margin-bottom: 4px; }

        /* ============ TIKET PESANAN ============ */
        .tiket { background: var(--t-latar); color: var(--t-teks); display: flex; flex-direction: column; min-height: 0; position: relative; overflow-y: auto; scrollbar-width: thin; scrollbar-color: rgba(246, 238, 231, .25) transparent; }
        .tiket::before {
            content: ''; position: absolute; left: -8px; top: 0; bottom: 0; width: 8px;
            background: radial-gradient(circle at 0 8px, var(--k-busa) 5px, transparent 5.5px) 0 0 / 8px 16px repeat-y;
        }
        .tiket-kepala { padding: 18px 22px 16px; border-bottom: 1px dashed var(--t-garis); }
        .tiket-judul { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 14px; }
        .tiket-judul h2 { font-size: 20px; font-weight: 800; }
        .tiket-judul span { font-size: 14px; font-weight: 700; color: var(--t-redup); }

        .bidang { display: grid; gap: 10px; }
        .bidang-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .masukan label { display: block; font-size: 13.5px; font-weight: 700; color: var(--t-redup); margin-bottom: 5px; }
        .masukan input, .masukan select {
            width: 100%; min-height: 44px; padding: 10px 12px;
            background: var(--t-latar-2); border: 1.5px solid var(--t-garis); border-radius: 11px;
            color: var(--t-teks); outline: none; transition: border-color var(--k-cepat) ease;
        }
        .masukan select { -webkit-appearance: none; appearance: none; background-image: linear-gradient(45deg, transparent 50%, var(--t-redup) 50%), linear-gradient(135deg, var(--t-redup) 50%, transparent 50%); background-position: calc(100% - 17px) 50%, calc(100% - 12px) 50%; background-size: 5px 5px; background-repeat: no-repeat; padding-right: 30px; }
        .masukan input::placeholder { color: var(--t-samar); }
        .masukan input:focus, .masukan select:focus { border-color: var(--k-karamel); }
        .masukan select:disabled { opacity: .35; }
        .masukan.salah input, .masukan.salah select { border-color: #F5A08F; }

        .segmen {
            display: grid; grid-auto-flow: column; grid-auto-columns: 1fr; gap: 4px;
            background: var(--t-latar-2); border: 1.5px solid var(--t-garis); border-radius: 12px; padding: 4px;
        }
        .segmen button {
            border: 0; background: transparent; color: var(--t-redup); min-height: 38px; padding: 7px 6px;
            border-radius: 9px; font-size: 14.5px; font-weight: 800;
            transition: background-color var(--k-cepat) ease, color var(--k-cepat) ease;
        }
        .segmen button[aria-pressed="true"] { background: var(--t-teks); color: var(--t-latar); }

        .tiket-item {
            flex: 1; overflow-y: auto; padding: 4px 22px; min-height: 120px;
            scrollbar-width: thin; scrollbar-color: rgba(246, 238, 231, .25) transparent;
        }
        .baris-item { display: grid; grid-template-columns: 1fr auto; gap: 4px 12px; padding: 12px 0; border-bottom: 1px solid #3A2A21; }
        .baris-item:last-child { border-bottom: 0; }
        .baris-nama { font-weight: 800; }
        .baris-sub { font-weight: 800; text-align: right; }
        .baris-harga { font-size: 13.5px; color: var(--t-redup); }
        .qty { display: inline-flex; align-items: center; gap: 2px; justify-self: end; background: var(--t-latar-2); border-radius: 12px; padding: 3px; }
        .qty button {
            width: 34px; height: 34px; border-radius: 9px; border: 0; background: transparent; color: var(--t-teks);
            display: grid; place-items: center;
        }
        .qty button svg { width: 16px; height: 16px; }
        .qty button:hover { background: var(--t-garis); }
        .qty span { min-width: 24px; text-align: center; font-weight: 800; font-size: 15px; }

        .tiket-kosong { height: 100%; min-height: 160px; display: grid; place-content: center; text-align: center; color: var(--t-samar); gap: 10px; padding: 20px 0; }
        .tiket-kosong svg { width: 44px; height: 44px; margin: 0 auto; opacity: .7; }
        .tiket-kosong b { display: block; color: var(--t-redup); font-size: 15.5px; }

        .tiket-kaki { padding: 16px 22px 20px; border-top: 1px dashed var(--t-garis); display: grid; gap: 12px; }
        .total { display: flex; justify-content: space-between; align-items: baseline; }
        .total span { color: var(--t-redup); font-weight: 700; }
        .total strong { font-size: 30px; font-weight: 800; letter-spacing: -.01em; }

        .tunai { display: none; gap: 8px; }
        .tunai.tampil { display: grid; }
        .cepat { display: flex; gap: 6px; flex-wrap: wrap; }
        .cepat button {
            flex: 1 0 auto; min-height: 38px; padding: 6px 7px; border-radius: 10px; white-space: nowrap;
            border: 1.5px solid var(--t-garis); background: transparent; color: var(--t-teks);
            font-size: 14px; font-weight: 800; transition: border-color var(--k-cepat) ease, background-color var(--k-cepat) ease;
        }
        .cepat button:hover { border-color: var(--k-karamel); background: var(--t-latar-2); }
        .kembalian { display: flex; justify-content: space-between; font-size: 15px; font-weight: 700; }
        .kembalian span { color: var(--t-redup); }
        .kembalian b { color: var(--k-karamel); font-weight: 800; }
        .kembalian.kurang b { color: #F5A08F; }

        .tombol-bayar {
            width: 100%; min-height: 54px; padding: 14px; border: 0; border-radius: 14px;
            background: var(--k-ceri); color: #fff; font-size: 16.5px; font-weight: 800;
            transition: background-color var(--k-cepat) ease, transform 100ms ease;
        }
        .tombol-bayar:hover:not(:disabled) { background: var(--k-ceri-tua); }
        .tombol-bayar:active:not(:disabled) { transform: scale(.985); }
        .tombol-bayar:disabled { background: var(--t-latar-2); color: var(--t-samar); cursor: not-allowed; }
        .tombol-teks {
            justify-self: center; background: none; border: 0; min-height: 40px; padding: 6px 10px;
            color: var(--t-redup); font-size: 14px; font-weight: 700;
            text-decoration: underline; text-underline-offset: 3px;
        }

        /* ============ MODAL ============ */
        .modal { position: fixed; inset: 0; background: rgba(43, 29, 21, .5); display: none; align-items: center; justify-content: center; padding: 20px; z-index: 50; }
        .modal.buka { display: flex; animation: k-pudar 160ms ease; }
        .kartu-modal {
            background: var(--k-putih); border-radius: 22px; width: 100%; max-width: 400px; padding: 26px;
            text-align: center; box-shadow: var(--k-bayangan-naik); animation: k-muncul 180ms var(--k-ease);
        }
        .kartu-modal h3 { font-size: 21px; font-weight: 800; margin-bottom: 4px; }
        .kartu-modal p.ket { color: var(--k-abu); font-size: 14.5px; }
        .kotak-qr {
            margin: 18px auto; width: 236px; height: 236px; border: 1px solid var(--k-garis); border-radius: 16px;
            display: grid; place-items: center; overflow: hidden; color: var(--k-abu); background: var(--k-busa);
        }
        .kotak-qr img { width: 100%; height: 100%; object-fit: contain; background: #fff; }
        .nominal { font-size: 30px; font-weight: 800; }
        .status-bayar { display: inline-flex; align-items: center; gap: 8px; margin: 12px 0 18px; font-size: 14.5px; font-weight: 800; color: var(--k-karamel-teks); }
        .status-bayar .titik { width: 9px; height: 9px; border-radius: 50%; background: var(--k-karamel); animation: denyut 1.2s infinite; }
        .status-bayar.lunas { color: var(--k-matcha-teks); }
        .status-bayar.lunas .titik { background: var(--k-matcha); animation: none; }
        .status-bayar.gagal { color: var(--k-ceri-tua); }
        .status-bayar.gagal .titik { background: var(--k-ceri); animation: none; }
        @keyframes denyut { 50% { opacity: .3; } }
        .tombol-utama, .tombol-kedua { width: 100%; min-height: 48px; padding: 12px; border-radius: 13px; font-weight: 800; font-size: 15.5px; }
        .tombol-utama { background: var(--k-espresso); color: #fff; border: 0; }
        .tombol-utama:hover { background: #46322A; }
        .tombol-kedua { background: var(--k-putih); color: var(--k-espresso); border: 1px solid var(--k-garis-tegas); margin-top: 8px; }
        .tombol-kedua:hover { background: var(--k-krem); }
        .centang { width: 64px; height: 64px; border-radius: 20px; background: var(--k-matcha); color: #fff; display: grid; place-items: center; margin: 0 auto 14px; }
        .centang svg { width: 32px; height: 32px; }
        .rincian { text-align: left; margin: 18px 0; border-top: 1px dashed var(--k-garis-tegas); border-bottom: 1px dashed var(--k-garis-tegas); padding: 12px 0; display: grid; gap: 7px; font-size: 15px; }
        .rincian div { display: flex; justify-content: space-between; gap: 10px; }
        .rincian span { color: var(--k-abu); }
        .rincian b { font-weight: 800; }

        /* Dialog konfirmasi (pengganti confirm() bawaan browser) */
        .konfirmasi { text-align: left; }
        .konfirmasi .ikon-konfirmasi { width: 48px; height: 48px; border-radius: 15px; display: grid; place-items: center; margin-bottom: 14px; background: var(--k-krem); color: var(--k-kopi); }
        .konfirmasi .ikon-konfirmasi svg { width: 24px; height: 24px; }
        .konfirmasi.bahaya .ikon-konfirmasi { background: var(--k-ceri-muda); color: var(--k-ceri-tua); }
        .konfirmasi.uang .ikon-konfirmasi { background: var(--k-matcha-muda); color: var(--k-matcha-teks); }
        .konfirmasi p { color: var(--k-kopi); font-size: 15.5px; margin-top: 2px; }
        .konfirmasi .aksi-konfirmasi { display: flex; gap: 8px; margin-top: 20px; }
        .konfirmasi .aksi-konfirmasi .k-btn { flex: 1; }
        .k-btn--bahaya { background: var(--k-ceri-tua); color: #fff; }
        .k-btn--bahaya:hover { background: #7E2416; }

        /* ============ LOADING & TOAST ============ */
        .memuat { position: fixed; inset: 0; background: rgba(43, 29, 21, .35); display: none; place-items: center; z-index: 60; }
        .memuat.tampil { display: grid; }
        .memuat-kartu { background: var(--k-putih); border-radius: 18px; padding: 20px 24px; display: flex; align-items: center; gap: 14px; font-weight: 800; box-shadow: var(--k-bayangan-naik); }
        .toast {
            position: fixed; left: 50%; bottom: 24px; transform: translate(-50%, 140px);
            background: var(--k-espresso); color: #fff; padding: 13px 18px; border-radius: 14px;
            font-size: 15px; font-weight: 700; transition: transform .25s var(--k-ease); z-index: 70;
            max-width: calc(100vw - 32px); box-shadow: var(--k-bayangan-naik);
        }
        .toast.tampil { transform: translate(-50%, 0); }
        .toast.galat { background: var(--k-ceri-tua); }
        .toast.sukses { background: var(--k-matcha-teks); }

        /* ============ MODE: Menu / Pesanan aktif ============ */
        .pos.mode-pesanan .kategori,
        .pos.mode-pesanan .daftar-menu,
        .pos.mode-pesanan .cari { display: none; }

        /* ============ ANTREAN PESANAN ============ */
        .antrean { display: none; flex: 1; overflow-y: auto; padding: 18px 24px 40px; }
        .pos.mode-pesanan .antrean { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; align-content: start; }
        .kolom-antrean h3 {
            display: flex; align-items: center; gap: 8px;
            font-size: 15px; font-weight: 800; color: var(--k-espresso); margin: 0 2px 12px;
        }
        .kolom-antrean h3 .ikon-kolom { width: 30px; height: 30px; border-radius: 10px; display: grid; place-items: center; flex-shrink: 0; }
        .kolom-antrean h3 .ikon-kolom svg { width: 17px; height: 17px; }
        .kolom-antrean[data-kolom="bayar"] .ikon-kolom { background: var(--k-karamel-muda); color: var(--k-karamel-teks); }
        .kolom-antrean[data-kolom="dibuat"] .ikon-kolom { background: var(--k-krem); color: var(--k-kopi); }
        .kolom-antrean[data-kolom="diantar"] .ikon-kolom { background: var(--k-matcha-muda); color: var(--k-matcha-teks); }
        .kolom-antrean h3 .jml { margin-left: auto; min-width: 28px; height: 26px; padding: 0 8px; border-radius: 99px; background: var(--k-putih); border: 1px solid var(--k-garis); display: grid; place-items: center; font-size: 13.5px; }

        .kartu-pesanan { background: var(--k-putih); border: 1px solid var(--k-garis); border-radius: 18px; padding: 16px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(43, 29, 21, .04); }
        .kartu-pesanan.baru { border-color: var(--k-karamel); box-shadow: 0 0 0 3px rgba(227, 161, 74, .35); }
        .kp-atas { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
        .kp-meja { font-size: 19px; font-weight: 800; line-height: 1.2; }
        .kp-jam { font-size: 13.5px; font-weight: 700; color: var(--k-abu); white-space: nowrap; padding-top: 3px; }
        .kp-nama { font-size: 14.5px; color: var(--k-abu); margin-top: 2px; }
        .kp-label { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 10px; }
        .kp-item { list-style: none; margin: 12px 0; padding: 12px 0; border-top: 1px dashed var(--k-garis-tegas); border-bottom: 1px dashed var(--k-garis-tegas); display: grid; gap: 5px; }
        .kp-item li { display: flex; gap: 8px; font-weight: 700; font-size: 15px; }
        .kp-item li b { min-width: 28px; color: var(--k-ceri-tua); font-weight: 800; }
        .kp-catatan { margin-bottom: 12px; padding: 8px 11px; border-radius: 11px; background: var(--k-karamel-muda); color: var(--k-karamel-teks); font-size: 14px; font-weight: 700; }
        .kp-bawah { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
        .kp-total { font-weight: 800; font-size: 18px; }
        .kp-aksi { display: flex; gap: 6px; flex-wrap: wrap; justify-content: flex-end; margin-left: auto; }
        .kp-aksi .k-btn { min-height: 44px; padding: 9px 14px; font-size: 14.5px; border-radius: 12px; }

        .antrean-kosong { padding: 22px 16px; border: 1.5px dashed var(--k-garis-tegas); border-radius: 18px; color: var(--k-abu); font-size: 14.5px; text-align: center; }
        .kerangka { background: var(--k-putih); border: 1px solid var(--k-garis); border-radius: 18px; padding: 16px; margin-bottom: 12px; display: grid; gap: 10px; }
        .kerangka .k-skeleton { height: 14px; }

        /* ============ BAR BAWAH (tablet tegak & HP) ============ */
        .bar-tiket { display: none; }

        /* ============ STRUK (cetak) ============ */
        #struk { display: none; }
        @media print {
            body * { visibility: hidden; }
            #struk, #struk * { visibility: visible; }
            #struk { display: block; position: absolute; left: 0; top: 0; width: 58mm; font-size: 11px; color: #000; font-family: 'Nunito', sans-serif; }
            #struk h4 { text-align: center; font-size: 13px; }
            #struk .p { text-align: center; }
            #struk hr { border: 0; border-top: 1px dashed #000; margin: 6px 0; }
            #struk .r { display: flex; justify-content: space-between; }
        }

        /* ============ RESPONSIF ============ */
        /* Laptop (mis. 1366px): tombol akun cukup ikon (tetap ada title & aria-label) supaya
           tombol Keluar tidak terpotong, terutama untuk admin yang punya tombol Admin juga */
        @media (max-width: 1440px) {
            .topbar { gap: 12px; }
            .ringkasan { gap: 14px; }
            .akun .label { display: none; }
            .tombol-garis { padding: 8px 11px; }
        }
        @media (max-width: 1280px) {
            .ringkasan { display: none; }
        }
        @media (max-width: 1100px) {
            .pos { grid-template-columns: minmax(0, 1fr) 350px; }
            .topbar { padding: 12px 18px; gap: 12px; }
            .merek-kasir > div { display: none; }
            .cari kbd { display: none; }
            .kategori, .daftar-menu, .antrean { padding-left: 18px; padding-right: 18px; }
            .pos.mode-pesanan .antrean { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-menu { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
        }
        @media (max-width: 820px) {
            html, body { height: auto; }
            .pos { grid-template-columns: 1fr; height: auto; }
            .ruang-menu { overflow: visible; }
            .daftar-menu { overflow: visible; padding-bottom: 24px; }
            .topbar { flex-wrap: wrap; padding: 12px 16px; position: sticky; top: 0; z-index: 20; }
            .mode { order: 2; margin-left: auto; }
            .akun { order: 3; }
            .cari { order: 4; max-width: none; flex-basis: 100%; }
            .cari kbd { display: none; }
            .merek-kasir > div { display: block; }
            .kategori, .daftar-menu, .antrean { padding-left: 16px; padding-right: 16px; }
            .pos.mode-pesanan .antrean { grid-template-columns: 1fr; overflow: visible; }
            .grid-menu { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px; }
            .tiket::before { display: none; }
            .tiket { border-radius: 22px 22px 0 0; scroll-margin-top: 120px; }
            .putus { padding: 10px 16px; }

            .bar-tiket {
                position: fixed; left: 0; right: 0; bottom: 0; z-index: 30;
                padding: 10px 16px calc(10px + env(safe-area-inset-bottom));
                background: var(--t-latar); color: var(--t-teks);
                box-shadow: 0 -8px 24px rgba(43, 29, 21, .2);
                align-items: center; gap: 12px;
            }
            .bar-tiket.tampil { display: flex; }
            .bar-tiket div { flex: 1; min-width: 0; }
            .bar-tiket small { display: block; font-size: 13.5px; font-weight: 700; color: var(--t-redup); }
            .bar-tiket strong { display: block; font-size: 20px; font-weight: 800; line-height: 1.2; }
            .bar-tiket .k-btn { min-height: 50px; }
            body.ada-bar { padding-bottom: 84px; }
        }
        /* Layar pendek (tablet mendatar, laptop 768px): rapatkan tiket supaya daftar item tetap lega */
        @media (min-width: 821px) and (max-height: 860px) {
            .tiket-kepala { padding: 14px 20px 12px; }
            .tiket-judul { margin-bottom: 10px; }
            .bidang { gap: 8px; }
            .masukan label { margin-bottom: 3px; font-size: 13px; }
            .masukan input, .masukan select { min-height: 40px; padding: 8px 11px; }
            .segmen button { min-height: 34px; padding: 5px 6px; }
            .tiket-item { padding: 2px 20px; min-height: 96px; }
            .baris-item { padding: 9px 0; }
            .tiket-kaki { padding: 12px 20px 14px; gap: 9px; }
            .total strong { font-size: 26px; }
            .tombol-bayar { min-height: 50px; padding: 12px; }
            .tombol-teks { min-height: 32px; padding: 2px 10px; }
        }
        @media (max-width: 560px) {
            .topbar { position: static; }
            .akun { margin-left: auto; order: 2; }
            .mode { order: 3; margin-left: 0; flex-basis: 100%; }
            .mode button { flex: 1; justify-content: center; padding: 8px 10px; }
        }
    </style>
</head>
<body>

@php
    $semuaMenu = $menus->flatten();
@endphp

<div class="pos">

    {{-- ===================== RUANG MENU ===================== --}}
    <main class="ruang-menu">
        <header class="topbar">
            <div class="merek-kasir">
                <span class="k-merek__ikon" aria-hidden="true"><x-k-logo /></span>
                <div>
                    <b>Kreato Coffee</b>
                    <small>{{ auth()->user()->name }}, {{ auth()->user()->isAdmin() ? 'admin' : 'kasir' }}</small>
                </div>
            </div>

            <div class="mode" role="group" aria-label="Tampilan kasir">
                <button type="button" data-mode="menu" aria-pressed="true">Input pesanan</button>
                <button type="button" data-mode="pesanan" aria-pressed="false">
                    Pesanan aktif <span class="lencana angka" id="lencana-pesanan" hidden>0</span>
                </button>
            </div>

            <label class="cari">
                <x-k-ikon nama="cari" />
                <input type="search" id="cari" placeholder="Cari menu" autocomplete="off" aria-label="Cari menu">
                <kbd>/</kbd>
            </label>

            <div class="ringkasan" aria-live="polite">
                <div>
                    <small>Transaksi hari ini</small>
                    <strong class="angka" id="stat-transaksi">{{ $ringkasanHariIni['transaksi'] }}</strong>
                </div>
                <div>
                    <small>Omzet hari ini</small>
                    <strong class="angka" id="stat-omzet">Rp {{ number_format($ringkasanHariIni['omzet'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="akun">
                @if (auth()->user()->isAdmin())
                    <a href="{{ url('/admin') }}" class="tombol-garis" title="Buka panel admin" aria-label="Buka panel admin">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                        <span class="label">Admin</span>
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="tombol-garis" title="Keluar dari akun {{ auth()->user()->name }}" aria-label="Keluar">
                        <x-k-ikon nama="keluar" />
                        <span class="label">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <div class="putus" id="putus" role="status" hidden>
            <x-k-ikon nama="sinyal-putus" />
            <span>Koneksi ke server terputus. Mencoba lagi otomatis…</span>
        </div>

        <nav class="kategori" aria-label="Kategori menu">
            <button class="chip k-chip" aria-pressed="true" data-kategori="">Semua<span class="jml">{{ $semuaMenu->count() }}</span></button>
            @foreach ($menus as $kategori => $items)
                <button class="chip k-chip" aria-pressed="false" data-kategori="{{ $kategori }}">{{ $kategori }}<span class="jml">{{ $items->count() }}</span></button>
            @endforeach
        </nav>

        <section class="daftar-menu" aria-label="Daftar menu">
            @if ($semuaMenu->isEmpty())
                <div class="kosong-menu">
                    <div class="k-kosong__ikon"><x-k-ikon nama="cangkir" /></div>
                    <b>Belum ada menu yang tersedia</b>
                    Admin bisa menambah menu atau menyalakan sakelar Tersedia di panel admin.
                </div>
            @else
                <div class="grid-menu" id="grid-menu">
                    @foreach ($semuaMenu as $menu)
                        <button type="button" class="tile"
                                data-id="{{ $menu->id_menu }}"
                                data-nama="{{ $menu->nama_menu }}"
                                data-harga="{{ (int) round($menu->harga) }}"
                                data-kategori="{{ $menu->kategori }}"
                                data-cari="{{ strtolower($menu->nama_menu . ' ' . $menu->kategori) }}"
                                aria-label="Tambah {{ $menu->nama_menu }}, Rp {{ number_format($menu->harga, 0, ',', '.') }}">
                            <span class="tile-qty angka" aria-hidden="true">0</span>
                            <span class="tile-gambar">
                                {{-- Belum ada foto / file hilang: foto cadangan sesuai jenis menu --}}
                                <img src="{{ $menu->gambar_url }}" alt="" width="400" height="300" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src={{ Js::from($menu->gambar_cadangan_url) }}">
                            </span>
                            <span class="tile-isi">
                                <span class="tile-nama">{{ $menu->nama_menu }}</span>
                                <span class="tile-harga angka">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
                <div class="kosong-menu" id="tidak-ketemu" hidden>
                    <div class="k-kosong__ikon"><x-k-ikon nama="cari" /></div>
                    <b>Menu tidak ditemukan</b>
                    Coba kata kunci lain atau pilih kategori Semua.
                </div>
            @endif
        </section>

        {{-- Antrean pesanan aktif: dari kasir & dari meja pelanggan --}}
        <section class="antrean" id="antrean" aria-label="Pesanan aktif">
            <div class="kolom-antrean" data-kolom="bayar">
                <h3><span class="ikon-kolom"><x-k-ikon nama="jam" /></span>Menunggu pembayaran <span class="jml angka">0</span></h3>
                <div class="isi"></div>
            </div>
            <div class="kolom-antrean" data-kolom="dibuat">
                <h3><span class="ikon-kolom"><x-k-ikon nama="cangkir" /></span>Sedang dibuat <span class="jml angka">0</span></h3>
                <div class="isi"></div>
            </div>
            <div class="kolom-antrean" data-kolom="diantar">
                <h3><span class="ikon-kolom"><x-k-ikon nama="antar" /></span>Sudah diantar <span class="jml angka">0</span></h3>
                <div class="isi"></div>
            </div>
        </section>
    </main>

    {{-- ===================== TIKET PESANAN ===================== --}}
    <aside class="tiket" id="tiket" aria-label="Pesanan">
        <div class="tiket-kepala">
            <div class="tiket-judul">
                <h2>Pesanan</h2>
                <span class="angka" id="jumlah-item">0 item</span>
            </div>

            <div class="bidang">
                <div class="masukan" id="f-pelanggan">
                    <label for="pelanggan">Nama pelanggan</label>
                    <input id="pelanggan" list="daftar-pelanggan" placeholder="Ketik nama atau pilih member" autocomplete="off" maxlength="100">
                    <datalist id="daftar-pelanggan">
                        @foreach ($pelanggans as $p)
                            <option value="{{ $p->nama_pelanggan }}">{{ $p->id }} | {{ $p->no_hp }}</option>
                        @endforeach
                    </datalist>
                </div>

                <div class="segmen" role="group" aria-label="Jenis pesanan" id="jenis">
                    <button type="button" data-nilai="dine_in" aria-pressed="true">Makan di tempat</button>
                    <button type="button" data-nilai="take_away" aria-pressed="false">Bawa pulang</button>
                </div>

                <div class="bidang-2">
                    <div class="masukan" id="f-meja">
                        <label for="meja">Meja</label>
                        <select id="meja">
                            <option value="">Pilih</option>
                            @foreach ($daftarMeja as $meja)
                                <option value="{{ $meja }}">{{ $meja }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="masukan">
                        <label for="catatan">Catatan</label>
                        <input id="catatan" placeholder="Opsional" maxlength="200">
                    </div>
                </div>
            </div>
        </div>

        <div class="tiket-item" id="tiket-item" aria-live="polite"></div>

        <div class="tiket-kaki">
            <div class="total">
                <span>Total</span>
                <strong class="angka" id="total">Rp 0</strong>
            </div>

            {{-- Metode yang tampil diatur admin di Pengaturan Toko --}}
            <div class="segmen" role="group" aria-label="Metode pembayaran" id="metode">
                @foreach ($metodeAktif as $i => $metode)
                    <button type="button" data-nilai="{{ $metode }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}">
                        {{ ['cash' => 'Tunai', 'qris' => 'QRIS', 'debit' => 'Kartu'][$metode] }}
                    </button>
                @endforeach
            </div>

            <div class="tunai {{ $metodeAktif[0] === 'cash' ? 'tampil' : '' }}" id="panel-tunai">
                <div class="masukan">
                    <label for="uang">Uang diterima</label>
                    <input id="uang" inputmode="numeric" placeholder="Rp 0" autocomplete="off" class="angka">
                </div>
                <div class="cepat" id="uang-cepat"></div>
                <div class="kembalian" id="kembalian"><span>Kembalian</span><b class="angka">Rp 0</b></div>
            </div>

            <button type="button" class="tombol-bayar angka" id="tombol-bayar" disabled>Pilih menu dulu</button>
            <button type="button" class="tombol-teks" id="tombol-kosongkan" hidden>Kosongkan pesanan</button>
        </div>
    </aside>
</div>

{{-- Bar ringkas di tablet tegak & HP: total + loncat ke tiket --}}
<div class="bar-tiket" id="bar-tiket" aria-hidden="true">
    <div>
        <small id="bar-jumlah">0 item</small>
        <strong class="angka" id="bar-total">Rp 0</strong>
    </div>
    <button type="button" class="k-btn k-btn--utama" id="bar-lihat">Lihat pesanan</button>
</div>

{{-- Modal QRIS --}}
<div class="modal" id="modal-qris" role="dialog" aria-modal="true" aria-labelledby="judul-qris">
    <div class="kartu-modal">
        <h3 id="judul-qris">Scan QRIS untuk membayar</h3>
        <p class="ket angka" id="qris-kode">-</p>
        <div class="kotak-qr"><img id="qris-gambar" alt="Kode QRIS" hidden><span id="qris-memuat" style="display:grid;justify-items:center;gap:10px"><span class="k-spinner"></span>Memuat QR…</span></div>
        <div class="nominal angka" id="qris-total">Rp 0</div>
        <p class="ket">Bisa dibayar dengan GoPay, OVO, DANA, ShopeePay, atau m-banking.</p>
        <div class="status-bayar" id="qris-status"><span class="titik"></span><span>Menunggu pembayaran</span></div>
        <button type="button" class="tombol-kedua" id="qris-batal">Batalkan pembayaran</button>
    </div>
</div>

{{-- Modal sukses --}}
<div class="modal" id="modal-sukses" role="dialog" aria-modal="true" aria-labelledby="judul-sukses">
    <div class="kartu-modal">
        <div class="centang"><x-k-ikon nama="cek" stroke-width="3" /></div>
        <h3 id="judul-sukses">Pembayaran diterima</h3>
        <p class="ket angka" id="sukses-kode">-</p>
        <div class="rincian" id="sukses-rincian"></div>
        <button type="button" class="tombol-utama" id="tombol-pesanan-baru">Mulai pesanan baru</button>
        <button type="button" class="tombol-kedua" id="tombol-cetak">Cetak struk</button>
    </div>
</div>

{{-- Dialog konfirmasi --}}
<div class="modal" id="modal-konfirmasi" role="alertdialog" aria-modal="true" aria-labelledby="konfirmasi-judul" aria-describedby="konfirmasi-isi">
    <div class="kartu-modal konfirmasi" id="konfirmasi-kartu">
        <div class="ikon-konfirmasi" id="konfirmasi-ikon"></div>
        <h3 id="konfirmasi-judul">Yakin?</h3>
        <p id="konfirmasi-isi"></p>
        <div class="aksi-konfirmasi">
            <button type="button" class="k-btn k-btn--kedua" id="konfirmasi-tidak">Kembali</button>
            <button type="button" class="k-btn k-btn--gelap" id="konfirmasi-ya">Ya</button>
        </div>
    </div>
</div>

<template id="ikon-uang"><x-k-ikon nama="uang" /></template>
<template id="ikon-hapus"><x-k-ikon nama="hapus" /></template>
<template id="ikon-silang"><x-k-ikon nama="silang" /></template>
<template id="ikon-cangkir"><x-k-ikon nama="cangkir" stroke-width="1.8" /></template>
<template id="ikon-kurang"><x-k-ikon nama="kurang" stroke-width="2.8" /></template>
<template id="ikon-tambah"><x-k-ikon nama="tambah" stroke-width="2.8" /></template>
<template id="ikon-cek"><x-k-ikon nama="cek" stroke-width="2.6" /></template>
<template id="ikon-jam"><x-k-ikon nama="jam" /></template>
<template id="ikon-antar"><x-k-ikon nama="antar" /></template>

<div class="memuat" id="memuat" aria-hidden="true"><div class="memuat-kartu"><span class="k-spinner"></span>Memproses…</div></div>
<div class="toast" id="toast" role="status" aria-live="assertive"></div>
<div id="struk"></div>

<script>
(() => {
    const CSRF   = document.querySelector('meta[name="csrf-token"]').content;
    const RUTE   = {
        checkout: @json(route('kasir.checkout')),
        bayar:    @json(route('kasir.payment')),
        status:   @json(url('/kasir/check-status')),
        batal:    @json(url('/kasir/cancel')),
        pesanan:  @json(route('kasir.pesanan')),
        aksiPesanan: @json(url('/kasir/pesanan')),
    };
    const METODE_AKTIF = @json($metodeAktif);

    const $  = (s) => document.querySelector(s);
    const $$ = (s) => document.querySelectorAll(s);
    const ikon = (nama) => document.getElementById('ikon-' + nama).innerHTML;
    const rupiah = (n) => 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const state = {
        item: new Map(),   // id -> {id, nama, harga, qty}
        jenis: 'dine_in',
        metode: METODE_AKTIF[0],
        mode: 'menu',
        pesananDikenal: null, // Set id pesanan dari polling sebelumnya
        daftarPesanan: new Map(),
        kategori: '',
        cari: '',
        transaksiAktif: null,
        pollingQris: null,
        terakhir: null,
    };

    // ---------------- Dialog konfirmasi (pengganti confirm()) ----------------
    let jawabKonfirmasi = null;

    function konfirmasi({ judul, isi, ya = 'Ya', jenis = '' }) {
        $('#konfirmasi-judul').textContent = judul;
        $('#konfirmasi-isi').textContent = isi;
        $('#konfirmasi-ya').textContent = ya;
        $('#konfirmasi-ya').className = 'k-btn ' + ({ bahaya: 'k-btn--bahaya', uang: 'k-btn--lunas' }[jenis] || 'k-btn--gelap');
        $('#konfirmasi-kartu').className = 'kartu-modal konfirmasi ' + jenis;
        $('#konfirmasi-ikon').innerHTML = ikon({ bahaya: 'silang', uang: 'uang' }[jenis] || 'hapus');
        $('#modal-konfirmasi').classList.add('buka');
        $('#konfirmasi-ya').focus();
        return new Promise((resolve) => { jawabKonfirmasi = resolve; });
    }

    function tutupKonfirmasi(hasil) {
        $('#modal-konfirmasi').classList.remove('buka');
        if (jawabKonfirmasi) { jawabKonfirmasi(hasil); jawabKonfirmasi = null; }
    }

    $('#konfirmasi-ya').addEventListener('click', () => tutupKonfirmasi(true));
    $('#konfirmasi-tidak').addEventListener('click', () => tutupKonfirmasi(false));
    $('#modal-konfirmasi').addEventListener('click', (e) => { if (e.target.id === 'modal-konfirmasi') tutupKonfirmasi(false); });

    // ---------------- Menu ----------------
    const tiles = [...$$('.tile')];

    tiles.forEach((tile) => tile.addEventListener('click', () => {
        tambah(tile.dataset.id, tile.dataset.nama, parseInt(tile.dataset.harga, 10));
    }));

    function tambah(id, nama, harga) {
        const ada = state.item.get(id);
        if (ada) ada.qty++;
        else state.item.set(id, { id, nama, harga, qty: 1 });
        render();
    }

    function ubahQty(id, delta) {
        const it = state.item.get(id);
        if (!it) return;
        it.qty += delta;
        if (it.qty <= 0) state.item.delete(id);
        render();
    }

    function filterMenu() {
        let tampil = 0;
        tiles.forEach((t) => {
            const cocok = (!state.kategori || t.dataset.kategori === state.kategori)
                && (!state.cari || t.dataset.cari.includes(state.cari));
            t.hidden = !cocok;
            if (cocok) tampil++;
        });
        const kosong = $('#tidak-ketemu');
        if (kosong) kosong.hidden = tampil > 0;
    }

    $$('.chip').forEach((chip) => chip.addEventListener('click', () => {
        $$('.chip').forEach((c) => c.setAttribute('aria-pressed', 'false'));
        chip.setAttribute('aria-pressed', 'true');
        state.kategori = chip.dataset.kategori;
        filterMenu();
    }));

    $('#cari').addEventListener('input', (e) => {
        state.cari = e.target.value.trim().toLowerCase();
        filterMenu();
    });

    document.addEventListener('keydown', (e) => {
        const mengetik = ['INPUT', 'SELECT', 'TEXTAREA'].includes(document.activeElement.tagName);
        if (e.key === 'Escape' && $('#modal-konfirmasi').classList.contains('buka')) { tutupKonfirmasi(false); return; }
        if (e.key === '/' && !mengetik) { e.preventDefault(); $('#cari').focus(); }
        if (e.key === 'Escape' && $('#modal-sukses').classList.contains('buka')) pesananBaru();
    });

    // ---------------- Segmen (jenis & metode) ----------------
    function pasangSegmen(el, kunci, setelah) {
        el.querySelectorAll('button').forEach((b) => b.addEventListener('click', () => {
            el.querySelectorAll('button').forEach((x) => x.setAttribute('aria-pressed', 'false'));
            b.setAttribute('aria-pressed', 'true');
            state[kunci] = b.dataset.nilai;
            setelah && setelah();
        }));
    }

    pasangSegmen($('#jenis'), 'jenis', () => {
        const meja = $('#meja');
        meja.disabled = state.jenis === 'take_away';
        if (meja.disabled) meja.value = '';
        $('#f-meja').classList.remove('salah');
    });

    pasangSegmen($('#metode'), 'metode', () => {
        $('#panel-tunai').classList.toggle('tampil', state.metode === 'cash');
        render();
    });

    // ---------------- Tunai ----------------
    const total = () => [...state.item.values()].reduce((s, i) => s + i.harga * i.qty, 0);
    const uangDiterima = () => parseInt(($('#uang').value || '').replace(/\D/g, ''), 10) || 0;

    $('#uang').addEventListener('input', (e) => {
        const n = uangDiterima();
        e.target.value = n ? n.toLocaleString('id-ID') : '';
        hitungKembalian();
    });

    function hitungKembalian() {
        const diterima = uangDiterima();
        const sisa = diterima - total();
        const kurang = diterima > 0 && sisa < 0;
        const el = $('#kembalian');
        el.classList.toggle('kurang', kurang);
        el.querySelector('span').textContent = kurang ? 'Kurang' : 'Kembalian';
        el.querySelector('b').textContent = rupiah(kurang ? -sisa : (diterima ? sisa : 0));
        perbaruiTombol();
    }

    function tombolUangCepat() {
        const t = total();
        const wadah = $('#uang-cepat');
        if (!t) { wadah.innerHTML = ''; return; }
        const pilihan = [t];
        [10000, 20000, 50000, 100000].forEach((p) => {
            const bulat = Math.ceil(t / p) * p;
            if (bulat > t && !pilihan.includes(bulat)) pilihan.push(bulat);
        });
        wadah.innerHTML = pilihan.slice(0, 4).map((n, i) =>
            `<button type="button" data-n="${n}" class="angka">${i === 0 ? 'Uang pas' : rupiah(n).replace('Rp ', '')}</button>`
        ).join('');
        wadah.querySelectorAll('button').forEach((b) => b.addEventListener('click', () => {
            $('#uang').value = parseInt(b.dataset.n, 10).toLocaleString('id-ID');
            hitungKembalian();
        }));
    }

    // ---------------- Render tiket ----------------
    function render() {
        const wadah = $('#tiket-item');
        const items = [...state.item.values()];
        const jumlah = items.reduce((s, i) => s + i.qty, 0);

        $('#jumlah-item').textContent = jumlah + ' item';
        $('#total').textContent = rupiah(total());
        $('#tombol-kosongkan').hidden = items.length === 0;

        tiles.forEach((t) => {
            const it = state.item.get(t.dataset.id);
            t.classList.toggle('ada', !!it);
            t.querySelector('.tile-qty').textContent = it ? it.qty : 0;
        });

        if (!items.length) {
            wadah.innerHTML = `<div class="tiket-kosong">
                ${ikon('cangkir')}
                <div><b>Belum ada item</b>Ketuk menu untuk menambahkannya ke sini.</div></div>`;
        } else {
            wadah.innerHTML = items.map((i) => `
                <div class="baris-item">
                    <div class="baris-nama">${esc(i.nama)}</div>
                    <div class="baris-sub angka">${rupiah(i.harga * i.qty)}</div>
                    <div class="baris-harga angka">${rupiah(i.harga)} / item</div>
                    <div class="qty">
                        <button type="button" data-id="${esc(i.id)}" data-d="-1" aria-label="Kurangi ${esc(i.nama)}">${ikon('kurang')}</button>
                        <span class="angka">${i.qty}</span>
                        <button type="button" data-id="${esc(i.id)}" data-d="1" aria-label="Tambah ${esc(i.nama)}">${ikon('tambah')}</button>
                    </div>
                </div>`).join('');
            wadah.querySelectorAll('.qty button').forEach((b) =>
                b.addEventListener('click', () => ubahQty(b.dataset.id, parseInt(b.dataset.d, 10))));
        }

        // Bar ringkas di layar sempit
        $('#bar-jumlah').textContent = jumlah + ' item';
        $('#bar-total').textContent = rupiah(total());
        perbaruiBar();

        tombolUangCepat();
        hitungKembalian();
    }

    let tiketTerlihat = false;
    function perbaruiBar() {
        const tampil = state.item.size > 0 && state.mode === 'menu' && !tiketTerlihat;
        $('#bar-tiket').classList.toggle('tampil', tampil);
        document.body.classList.toggle('ada-bar', tampil);
    }

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entri) => {
            tiketTerlihat = entri[0].isIntersecting;
            perbaruiBar();
        }, { threshold: 0.15 }).observe($('#tiket'));
    }

    $('#bar-lihat').addEventListener('click', () => {
        $('#tiket').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    function perbaruiTombol() {
        const btn = $('#tombol-bayar');
        const t = total();
        if (!t) { btn.disabled = true; btn.textContent = 'Pilih menu dulu'; return; }
        btn.disabled = false;
        btn.textContent = {
            cash:  'Terima tunai ' + rupiah(t),
            qris:  'Tampilkan QRIS ' + rupiah(t),
            debit: 'Bayar dengan kartu ' + rupiah(t),
        }[state.metode];
    }

    $('#tombol-kosongkan').addEventListener('click', async () => {
        const yakin = await konfirmasi({
            judul: 'Kosongkan pesanan?',
            isi: 'Semua item di tiket ini akan dihapus. Data pelanggan tetap tersimpan.',
            ya: 'Kosongkan',
            jenis: 'bahaya',
        });
        if (yakin) { state.item.clear(); render(); }
    });

    // ---------------- Checkout ----------------
    function validasi() {
        let pesan = null;
        $('#f-pelanggan').classList.remove('salah');
        $('#f-meja').classList.remove('salah');

        if (!$('#pelanggan').value.trim()) {
            $('#f-pelanggan').classList.add('salah');
            $('#pelanggan').focus();
            pesan = 'Isi nama pelanggan terlebih dahulu.';
        } else if (state.jenis === 'dine_in' && !$('#meja').value) {
            $('#f-meja').classList.add('salah');
            $('#meja').focus();
            pesan = 'Pilih nomor meja untuk pesanan makan di tempat.';
        } else if (state.metode === 'cash' && uangDiterima() < total()) {
            $('#uang').focus();
            pesan = 'Uang diterima kurang dari total.';
        }
        if (pesan) toast(pesan, 'galat');
        return !pesan;
    }

    async function kirim(url, data = {}, method = 'POST') {
        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: method === 'GET' ? undefined : JSON.stringify(data),
        });

        if (res.status === 401) { location.reload(); throw new Error('Sesi berakhir, silakan login ulang.'); }
        if (res.status === 419) throw new Error('Halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.');

        const json = await res.json().catch(() => ({}));
        if (!res.ok || json.success === false) {
            const pertama = json.errors ? Object.values(json.errors)[0][0] : null;
            throw new Error(pertama || json.message || 'Terjadi kesalahan server.');
        }
        return json;
    }

    $('#tombol-bayar').addEventListener('click', async () => {
        if (!validasi()) return;

        const payload = {
            nama_pelanggan: $('#pelanggan').value.trim(),
            jenis_pemesanan: state.jenis,
            meja: state.jenis === 'dine_in' ? $('#meja').value : null,
            catatan: $('#catatan').value.trim(),
            metode: state.metode,
            uang_diterima: state.metode === 'cash' ? uangDiterima() : null,
            items: [...state.item.values()].map((i) => ({ id: i.id, qty: i.qty })),
        };

        if (state.metode === 'debit' && typeof window.snap === 'undefined') {
            return toast('Pembayaran kartu belum aktif: MIDTRANS_CLIENT_KEY belum diatur.', 'galat');
        }

        memuat(true);
        try {
            const data = await kirim(RUTE.checkout, payload);
            memuat(false);
            state.transaksiAktif = { ...data, payload, items: [...state.item.values()] };

            if (data.metode === 'cash') return sukses();
            if (data.metode === 'qris') return bukaQris(data);
            if (data.metode === 'debit') return bayarKartu(data);
        } catch (err) {
            memuat(false);
            toast(err.message, 'galat');
        }
    });

    // ---------------- QRIS ----------------
    function bukaQris(data) {
        $('#qris-kode').textContent = data.order_id;
        $('#qris-total').textContent = rupiah(data.total);
        setStatus('Menunggu pembayaran', '');
        const img = $('#qris-gambar');
        img.hidden = true; $('#qris-memuat').hidden = false;
        img.onload = () => { img.hidden = false; $('#qris-memuat').hidden = true; };
        img.src = data.qr_url;
        $('#modal-qris').classList.add('buka');
        mulaiPolling(data.order_id);
    }

    function setStatus(teks, kelas) {
        const el = $('#qris-status');
        el.className = 'status-bayar ' + kelas;
        el.lastElementChild.textContent = teks;
    }

    function mulaiPolling(orderId) {
        hentikanPolling();
        state.pollingQris = setInterval(async () => {
            try {
                const d = await kirim(`${RUTE.status}/${encodeURIComponent(orderId)}`, {}, 'GET');
                if (d.lunas) {
                    hentikanPolling();
                    setStatus('Pembayaran berhasil', 'lunas');
                    setTimeout(() => { $('#modal-qris').classList.remove('buka'); sukses(); }, 900);
                } else if (['deny', 'expire', 'cancel'].includes(d.transaction_status)) {
                    hentikanPolling();
                    setStatus('QRIS kedaluwarsa atau dibatalkan', 'gagal');
                    $('#qris-batal').textContent = 'Tutup';
                }
            } catch (_) { /* coba lagi di putaran berikutnya */ }
        }, 3500);
    }

    function hentikanPolling() {
        if (state.pollingQris) clearInterval(state.pollingQris);
        state.pollingQris = null;
    }

    $('#qris-batal').addEventListener('click', async () => {
        hentikanPolling();
        $('#modal-qris').classList.remove('buka');
        $('#qris-batal').textContent = 'Batalkan pembayaran';
        if (state.transaksiAktif?.order_id) {
            try { await kirim(`${RUTE.batal}/${encodeURIComponent(state.transaksiAktif.order_id)}`); } catch (_) {}
        }
        toast('Pembayaran QRIS dibatalkan. Pesanan masih bisa diubah.');
    });

    // ---------------- Kartu (Snap) ----------------
    function bayarKartu(data) {
        window.snap.pay(data.snap_token, {
            onSuccess: async (hasil) => {
                memuat(true);
                try {
                    const d = await kirim(RUTE.bayar, { order_id: hasil.order_id });
                    memuat(false);
                    d.lunas ? sukses() : toast('Pembayaran sedang diverifikasi. Cek status di menu Pemesanan.');
                } catch (e) { memuat(false); toast(e.message, 'galat'); }
            },
            onPending: () => toast('Pembayaran tertunda. Status akan diperbarui otomatis oleh Midtrans.'),
            onError: () => toast('Pembayaran kartu ditolak. Coba metode lain.', 'galat'),
            onClose: async () => {
                try { await kirim(`${RUTE.batal}/${encodeURIComponent(data.order_id)}`); } catch (_) {}
                toast('Pembayaran kartu dibatalkan.');
            },
        });
    }

    // ---------------- Sukses & struk ----------------
    function sukses() {
        const t = state.transaksiAktif;
        const kembalian = t.metode === 'cash' ? (t.kembalian || 0) : null;
        const label = { cash: 'Tunai', qris: 'QRIS', debit: 'Kartu' }[t.metode];

        $('#sukses-kode').textContent = t.order_id;
        $('#sukses-rincian').innerHTML = `
            <div><span>Pelanggan</span><b>${esc(t.payload.nama_pelanggan)}</b></div>
            <div><span>${t.payload.jenis_pemesanan === 'take_away' ? 'Jenis' : 'Meja'}</span><b>${t.payload.jenis_pemesanan === 'take_away' ? 'Bawa pulang' : esc(t.payload.meja)}</b></div>
            <div><span>Metode</span><b>${label}</b></div>
            <div><span>Total</span><b class="angka">${rupiah(t.total)}</b></div>
            ${kembalian !== null ? `<div><span>Kembalian</span><b class="angka">${rupiah(kembalian)}</b></div>` : ''}`;

        siapkanStruk(t, label, kembalian);

        const statTrx = $('#stat-transaksi');
        statTrx.textContent = (parseInt(statTrx.textContent, 10) || 0) + 1;
        const statOmzet = $('#stat-omzet');
        statOmzet.textContent = rupiah((parseInt(statOmzet.textContent.replace(/\D/g, ''), 10) || 0) + t.total);

        $('#modal-sukses').classList.add('buka');
        $('#tombol-pesanan-baru').focus();
        muatPesanan(); // pesanan baru langsung masuk antrean "Sedang dibuat"
    }

    function siapkanStruk(t, label, kembalian) {
        const waktu = new Date().toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
        $('#struk').innerHTML = `
            <h4>Kreato Coffee</h4>
            <div class="p">${waktu}</div><div class="p">${esc(t.order_id)}</div><hr>
            <div>Pelanggan: ${esc(t.payload.nama_pelanggan)}</div>
            <div>${t.payload.jenis_pemesanan === 'take_away' ? 'Bawa pulang' : esc(t.payload.meja)}</div><hr>
            ${t.items.map((i) => `<div>${esc(i.nama)}</div><div class="r"><span>${i.qty} x ${rupiah(i.harga)}</span><span>${rupiah(i.qty * i.harga)}</span></div>`).join('')}
            <hr><div class="r"><b>Total</b><b>${rupiah(t.total)}</b></div>
            <div class="r"><span>${label}</span><span>${t.metode === 'cash' ? rupiah(t.payload.uang_diterima) : rupiah(t.total)}</span></div>
            ${kembalian !== null ? `<div class="r"><span>Kembalian</span><span>${rupiah(kembalian)}</span></div>` : ''}
            <hr><div class="p">Terima kasih!</div>`;
    }

    $('#tombol-cetak').addEventListener('click', () => window.print());
    $('#tombol-pesanan-baru').addEventListener('click', pesananBaru);

    function pesananBaru() {
        $('#modal-sukses').classList.remove('buka');
        state.item.clear();
        state.transaksiAktif = null;
        $('#pelanggan').value = '';
        $('#meja').value = '';
        $('#catatan').value = '';
        $('#uang').value = '';
        render();
        $('#pelanggan').focus();
    }

    // ---------------- Antrean pesanan aktif ----------------
    $$('.mode button').forEach((b) => b.addEventListener('click', () => gantiMode(b.dataset.mode)));

    function gantiMode(mode) {
        state.mode = mode;
        $$('.mode button').forEach((x) => x.setAttribute('aria-pressed', String(x.dataset.mode === mode)));
        $('.pos').classList.toggle('mode-pesanan', mode === 'pesanan');
        perbaruiBar();
        if (mode === 'pesanan') muatPesanan();
    }

    // Kerangka (skeleton) sampai data antrean pertama kali termuat
    $$('.kolom-antrean .isi').forEach((el) => {
        el.innerHTML = `<div class="kerangka" aria-hidden="true">
            <div class="k-skeleton" style="width:45%;height:18px"></div>
            <div class="k-skeleton" style="width:70%"></div>
            <div class="k-skeleton" style="width:55%"></div>
            <div class="k-skeleton" style="width:100%;height:40px;border-radius:12px"></div></div>`;
    });

    async function muatPesanan() {
        try {
            const d = await kirim(RUTE.pesanan, {}, 'GET');
            renderAntrean(d.pesanan);
            $('#stat-transaksi').textContent = d.ringkasan.transaksi;
            $('#stat-omzet').textContent = rupiah(d.ringkasan.omzet);
            $('#putus').hidden = true;
        } catch (_) {
            // Koneksi putus: beri tahu kasir, coba lagi di putaran berikutnya
            $('#putus').hidden = false;
        }
    }

    function menitLalu(iso) {
        const m = Math.max(0, Math.round((Date.now() - new Date(iso)) / 60000));
        return m < 1 ? 'baru saja' : (m < 60 ? `${m} mnt` : `${Math.floor(m / 60)} jam`);
    }

    const KOSONG = {
        bayar: 'Tidak ada yang menunggu pembayaran.',
        dibuat: 'Belum ada pesanan yang perlu dibuat.',
        diantar: 'Belum ada pesanan yang diantar.',
    };

    function renderAntrean(daftar) {
        const sebelumnya = state.pesananDikenal;
        const baru = sebelumnya ? daftar.filter((p) => !sebelumnya.has(p.id)) : [];
        state.pesananDikenal = new Set(daftar.map((p) => p.id));
        state.daftarPesanan = new Map(daftar.map((p) => [String(p.id), p]));

        const kolom = { bayar: [], dibuat: [], diantar: [] };
        daftar.forEach((p) => {
            if (p.status === 'belum_lunas') kolom.bayar.push(p);
            else if (p.status_pesanan === 'diantarkan') kolom.diantar.push(p);
            else kolom.dibuat.push(p);
        });

        Object.entries(kolom).forEach(([k, isi]) => {
            const el = document.querySelector(`[data-kolom="${k}"]`);
            el.querySelector('.jml').textContent = isi.length;
            el.querySelector('.isi').innerHTML = isi.length
                ? isi.map((p) => kartuPesanan(p, baru.some((b) => b.id === p.id))).join('')
                : `<div class="antrean-kosong">${KOSONG[k]}</div>`;
        });

        const lencana = $('#lencana-pesanan');
        lencana.textContent = daftar.length;
        lencana.hidden = daftar.length === 0;

        // Beri tahu kasir jika ada pesanan baru dari meja pelanggan
        const dariMeja = baru.filter((p) => p.sumber === 'customer');
        if (dariMeja.length === 1) toast(`Pesanan baru dari ${dariMeja[0].meja || 'pelanggan'}: ${dariMeja[0].nama}`, 'sukses');
        else if (dariMeja.length > 1) toast(`${dariMeja.length} pesanan baru dari meja`, 'sukses');
    }

    function kartuPesanan(p, baru) {
        const metode = { cash: 'tunai', qris: 'QRIS' }[p.metode] || (p.metode ? 'online' : '');
        let aksi;
        if (p.status === 'belum_lunas') {
            aksi = `<button type="button" class="k-btn k-btn--kedua" data-aksi="batal" data-id="${p.id}">Batalkan</button>`
                + (METODE_AKTIF.includes('cash') ? `<button type="button" class="k-btn k-btn--utama" data-aksi="tunai" data-id="${p.id}">${ikon('uang')}Terima tunai</button>` : '');
        } else if (p.status_pesanan === 'diantarkan') {
            aksi = `<button type="button" class="k-btn k-btn--lunas" data-aksi="lanjut" data-id="${p.id}">${ikon('cek')}Selesai</button>`;
        } else {
            aksi = `<button type="button" class="k-btn k-btn--gelap" data-aksi="lanjut" data-id="${p.id}">${ikon('antar')}Sudah diantar</button>`;
        }

        const status = p.status === 'belum_lunas'
            ? `<span class="k-badge k-badge--tunggu">${ikon('jam')}Belum dibayar</span>`
            : `<span class="k-badge k-badge--lunas">${ikon('cek')}Lunas${metode ? ' ' + esc(metode) : ''}</span>`;

        return `<article class="kartu-pesanan${baru ? ' baru' : ''}">
            <div class="kp-atas">
                <span class="kp-meja">${p.meja ? esc(p.meja) : 'Bawa pulang'}</span>
                <span class="kp-jam angka" title="Dipesan ${menitLalu(p.dibuat)} lalu">${esc(p.jam || '')}</span>
            </div>
            <div class="kp-nama">${esc(p.nama)}, <span class="angka" title="${esc(p.kode)}">${esc(p.label || ('#' + p.kode.slice(-4)))}</span></div>
            <div class="kp-label">${status}${p.sumber === 'customer' ? '<span class="k-badge k-badge--netral">Dari meja</span>' : ''}</div>
            <ul class="kp-item">${p.items.map((i) => `<li><b class="angka">${i.qty}×</b><span>${esc(i.nama)}</span></li>`).join('')}</ul>
            ${p.catatan ? `<div class="kp-catatan">Catatan: ${esc(p.catatan)}</div>` : ''}
            <div class="kp-bawah">
                <div class="kp-total angka">${rupiah(p.total)}</div>
                <div class="kp-aksi">${aksi}</div>
            </div>
        </article>`;
    }

    $('#antrean').addEventListener('click', async (e) => {
        const tombol = e.target.closest('button[data-aksi]');
        if (!tombol) return;
        const { aksi, id } = tombol.dataset;
        const p = state.daftarPesanan.get(String(id));
        const siapa = p ? `${p.meja || 'Bawa pulang'}, ${p.nama}` : 'pesanan ini';

        if (aksi === 'tunai' && !(await konfirmasi({
            judul: 'Uang tunai sudah diterima?',
            isi: `Pastikan uang ${p ? rupiah(p.total) : ''} dari ${siapa} sudah kamu terima. Pesanan lalu masuk ke "Sedang dibuat".`,
            ya: 'Sudah diterima',
            jenis: 'uang',
        }))) return;
        if (aksi === 'batal' && !(await konfirmasi({
            judul: 'Batalkan pesanan ini?',
            isi: `Pesanan ${siapa} yang belum dibayar akan dibatalkan dan hilang dari antrean.`,
            ya: 'Batalkan pesanan',
            jenis: 'bahaya',
        }))) return;

        // Kunci semua tombol di kartu ini selama diproses, tampilkan loading di tombol yang ditekan
        const kartu = tombol.closest('.kartu-pesanan');
        kartu.querySelectorAll('button[data-aksi]').forEach((b) => b.disabled = true);
        tombol.classList.add('is-loading');
        try {
            await kirim(`${RUTE.aksiPesanan}/${encodeURIComponent(id)}/${aksi}`);
            toast({ lanjut: 'Status pesanan diperbarui.', tunai: 'Pembayaran tunai diterima.', batal: 'Pesanan dibatalkan.' }[aksi], aksi === 'batal' ? '' : 'sukses');
        } catch (err) {
            toast(err.message, 'galat');
        }
        muatPesanan();
    });

    // Polling ringan: badge & notifikasi pesanan baru tetap jalan walau sedang di tab Menu
    muatPesanan();
    setInterval(() => { if (!document.hidden) muatPesanan(); }, 10000);

    // ---------------- Helper ----------------
    function memuat(on) { $('#memuat').classList.toggle('tampil', on); }

    let timerToast;
    function toast(pesan, jenis = '') {
        const el = $('#toast');
        el.textContent = pesan;
        el.className = 'toast tampil ' + jenis;
        clearTimeout(timerToast);
        timerToast = setTimeout(() => el.classList.remove('tampil'), 3500);
    }

    render();
})();
</script>
</body>
</html>
