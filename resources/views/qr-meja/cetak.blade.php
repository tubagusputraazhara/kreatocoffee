<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Order Meja | Kreato Coffee</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        @page { size: A5 portrait; margin: 0; }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', system-ui, sans-serif;
            background: #F3EBE2;
            color: #2B1D15;
            display: grid;
            place-items: center;
            min-height: 100vh;
            padding: 24px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .kartu {
            width: 148mm;
            min-height: 210mm;
            background: #2B1D15;
            color: #FBF7F2;
            border-radius: 18px;
            padding: 16mm 14mm 12mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .merek { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 19px; position: relative; z-index: 1; }
        /* Kartu gelap: logo bintang diberi alas krem supaya tetap jelas */
        .merek-ikon { width: 46px; height: 46px; flex-shrink: 0; padding: 5px; border-radius: 50%; background: #FDFBF7; }
        .merek-ikon svg { width: 100%; height: 100%; display: block; }

        h1 {
            margin-top: 10mm;
            font-size: 34px;
            line-height: 1.05;
            letter-spacing: -1px;
            font-weight: 900;
            position: relative; z-index: 1;
        }

        .sub { margin-top: 8px; color: #D3C4B9; font-size: 15px; font-weight: 600; position: relative; z-index: 1; }

        .bingkai-qr {
            margin-top: 9mm;
            background: #fff;
            border-radius: 16px;
            padding: 7mm;
            width: 92mm;
            aspect-ratio: 1;
            display: grid;
            place-items: center;
            box-shadow: 0 0 0 5px #C8412E;
            position: relative; z-index: 1;
        }

        .bingkai-qr svg { width: 100%; height: auto; display: block; }

        ol {
            list-style: none;
            margin-top: 9mm;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            width: 100%;
            counter-reset: langkah;
            position: relative; z-index: 1;
        }

        ol li {
            counter-increment: langkah;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.35;
        }

        ol li::before {
            content: counter(langkah);
            display: grid;
            place-items: center;
            width: 28px; height: 28px;
            margin: 0 auto 6px;
            border-radius: 999px;
            background: #E3A14A;
            color: #2B1D15;
            font-weight: 900;
        }

        .alamat { margin-top: auto; padding-top: 8mm; font-size: 11px; color: #A8968A; word-break: break-all; position: relative; z-index: 1; }

        .alat {
            position: fixed; top: 16px; right: 16px;
            display: flex; gap: 8px;
        }

        .alat button, .alat a {
            font: inherit; font-size: 13px; font-weight: 700;
            border: 0; border-radius: 10px; padding: 10px 16px;
            background: #C8412E; color: #fff; cursor: pointer; text-decoration: none;
            min-height: 44px; display: inline-flex; align-items: center;
        }
        .alat button:hover { background: #9E2F1E; }
        .alat button:focus-visible, .alat a:focus-visible { outline: 3px solid #E3A14A; outline-offset: 2px; }

        .alat a { background: #fff; color: #2B1D15; border: 1px solid #D9CBBE; }

        @media print {
            body { background: none; padding: 0; min-height: 0; }
            .kartu { border-radius: 0; }
            .alat { display: none; }
        }
    </style>
</head>
<body>
    <div class="alat">
        <a href="{{ route('qr-meja.unduh') }}">Unduh SVG</a>
        <button type="button" onclick="window.print()">Cetak</button>
    </div>

    <main class="kartu">
        <div class="merek">
            <span class="merek-ikon" aria-hidden="true"><x-k-logo /></span>
            Kreato Coffee
        </div>

        <h1>Pesan langsung<br>dari mejamu</h1>
        <p class="sub">Tidak perlu antre di kasir.</p>

        <div class="bingkai-qr">{!! $svg !!}</div>

        <ol>
            <li>Scan QR dengan kamera HP</li>
            <li>Pilih nomor meja tempat kamu duduk</li>
            <li>Pilih menu, lalu bayar</li>
        </ol>

        <p class="alamat">{{ $alamat }}</p>
    </main>
</body>
</html>
