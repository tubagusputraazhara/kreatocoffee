{{--
    Logo Kreato Coffee: bintang merah tersenyum — logo asli dari halaman login lama
    (CSS .kreato-star-logo, commit 920d448), diterjemahkan apa adanya ke SVG:
    tiga segitiga + dua mata + senyum, ukuran & posisi sama persis. Jangan diubah bentuknya.
    Satu sumber untuk semua tempat: header, panel admin, halaman masuk, kartu QR.
    Pakai: <x-k-logo class="..." /> — ukuran diatur lewat CSS (width/height).
    File favicon.svg & images/kreato-ikon-180.png memakai gambar yang sama.
--}}
<svg {{ $attributes->merge(['viewBox' => '0 0 100 100', 'xmlns' => 'http://www.w3.org/2000/svg', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
    <polygon points="61.13,37.76 2,37.75 81.37,93.33" fill="#A12B25"/>
    <polygon points="48.63,6.67 34.1,45.43 63.17,45.43" fill="#A12B25"/>
    <polygon points="38.87,37.56 18.63,93.13 98,37.55" fill="#A12B25"/>
    <circle cx="40.94" cy="52.27" r="1.94" fill="#FDFBF7"/>
    <circle cx="53.54" cy="52.27" r="1.94" fill="#FDFBF7"/>
    <path d="M42.4 59.06A4.84 4.84 0 0 0 52.09 59.06A4.84 3.39 0 0 1 42.4 59.06Z" fill="#FDFBF7"/>
</svg>
