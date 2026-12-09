{{-- Ikon garis sederhana (24x24). Pakai: <x-k-ikon nama="cangkir" /> --}}
@props(['nama'])
<svg {{ $attributes->merge(['viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '2.2', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
@switch($nama)
    @case('cangkir')
        <path d="M4.5 10.5h12.5v4.5a5 5 0 0 1-5 5H9.5a5 5 0 0 1-5-5z"/><path d="M17 11.5h1.25a2.75 2.75 0 0 1 0 5.5H17"/><path d="M8.5 3.5c-.6.8-.6 1.7 0 2.5M12.5 3.5c-.6.8-.6 1.7 0 2.5"/>
        @break
    @case('gelas')
        <path d="M6.5 4h11l-1.6 15.2a1 1 0 0 1-1 .8H9.1a1 1 0 0 1-1-.8z"/><path d="M7.2 9h9.6"/><path d="M14 4l1.5-2"/>
        @break
    @case('roti')
        <path d="M3.5 14.5c0-4.7 3.8-8 8.5-8s8.5 3.3 8.5 8"/><path d="M2.5 14.5h19v2.5a1.5 1.5 0 0 1-1.5 1.5H4a1.5 1.5 0 0 1-1.5-1.5z"/><path d="M9 7.2 10.5 11M15 7.2 13.5 11"/>
        @break
    @case('tambah')
        <path d="M12 5v14M5 12h14"/>
        @break
    @case('kurang')
        <path d="M5 12h14"/>
        @break
    @case('kembali')
        <path d="M15 18l-6-6 6-6"/>
        @break
    @case('lanjut')
        <path d="M9 18l6-6-6-6"/>
        @break
    @case('cek')
        <path d="M20 6 9 17l-5-5"/>
        @break
    @case('cek-bulat')
        <circle cx="12" cy="12" r="9"/><path d="m8.2 12.2 2.6 2.6 5-5.6"/>
        @break
    @case('jam')
        <circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3 2"/>
        @break
    @case('silang')
        <path d="M18 6 6 18M6 6l12 12"/>
        @break
    @case('peringatan')
        <circle cx="12" cy="12" r="9"/><path d="M12 7.8v5M12 16.2v.01"/>
        @break
    @case('tas')
        <path d="M5 8h14l-1 12H6z"/><path d="M9 10V7a3 3 0 0 1 6 0v3"/>
        @break
    @case('meja')
        <path d="M3 9h18"/><path d="M5 9v10M19 9v10"/><path d="M8 13h8"/>
        @break
    @case('struk')
        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>
        @break
    @case('pensil')
        <path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/>
        @break
    @case('uang')
        <rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 9.5v.01M18 14.5v.01"/>
        @break
    @case('qr')
        <rect x="3.5" y="3.5" width="7" height="7" rx="1.2"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.2"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.2"/><path d="M14 14h2.5v2.5M20.5 14v.01M14 20.5h2.5M20.5 17.5v3h-1.5"/>
        @break
    @case('kartu')
        <rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6.5 15h4"/>
        @break
    @case('orang')
        <circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c.8-3.6 3.8-6 7.5-6s6.7 2.4 7.5 6"/>
        @break
    @case('keluar')
        <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5M5 12h11"/>
        @break
    @case('muat-ulang')
        <path d="M20 11a8 8 0 0 0-14.3-4.9L4 8"/><path d="M4 4v4h4"/><path d="M4 13a8 8 0 0 0 14.3 4.9L20 16"/><path d="M20 20v-4h-4"/>
        @break
    @case('cari')
        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
        @break
    @case('hapus')
        <path d="M4 7h16M9 7V4.5h6V7M6.5 7l1 13h9l1-13"/>
        @break
    @case('sinyal-putus')
        <path d="M2 8.8a15 15 0 0 1 4.2-2.6M9.3 5.2A15 15 0 0 1 22 8.8"/><path d="M5 12.5a10 10 0 0 1 3.4-2M13.5 10.1A10 10 0 0 1 19 12.5"/><path d="M8.5 16a5 5 0 0 1 7 0"/><path d="M12 20h.01"/><path d="M3 3l18 18"/>
        @break
    @case('gembok')
        <rect x="4.5" y="10.5" width="15" height="10" rx="2"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/>
        @break
    @case('mata')
        <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>
        @break
    @case('mata-tutup')
        <path d="M10.6 5.6A9.6 9.6 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a17 17 0 0 1-2.6 3.4M6.6 6.6C3.9 8.3 2.5 12 2.5 12S6 18.5 12 18.5a9.4 9.4 0 0 0 5.3-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="M3 3l18 18"/>
        @break
    @case('antar')
        <path d="M5 12h14M13 6l6 6-6 6"/>
        @break
    @case('api')
        <path d="M12 21c3.9 0 7-2.8 7-6.6 0-3.2-2-5.3-3.6-7-.3 1.8-1.2 3-2.4 3.5C13.4 7.6 11.7 5 9.5 3c.3 2.6-1 4.8-2.6 6.6C5.7 11 5 12.6 5 14.4 5 18.2 8.1 21 12 21z"/>
        @break
    @case('bintang')
        <path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.9z"/>
        @break
    @case('perisai')
        <path d="M12 3l7 3v5c0 4.5-3 8.3-7 9.5-4-1.2-7-5-7-9.5V6z"/><path d="M9 12l2 2 4-4"/>
        @break
    @case('surat')
        <rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>
        @break
    @case('unduh')
        <path d="M12 4v11"/><path d="M7.5 10.5 12 15l4.5-4.5"/><path d="M4.5 19.5h15"/>
        @break
    @case('bagikan')
        <path d="M12 15V3.5"/><path d="M8 7.5l4-4 4 4"/><path d="M8.5 10.5H6.5a1.5 1.5 0 0 0-1.5 1.5v7a1.5 1.5 0 0 0 1.5 1.5h11a1.5 1.5 0 0 0 1.5-1.5v-7a1.5 1.5 0 0 0-1.5-1.5h-2"/>
        @break
    @case('chat')
        {{-- Balon obrolan (dipakai untuk tombol WhatsApp) --}}
        <path d="M4.2 19.8l1.1-3.6A8 8 0 1 1 8 18.9z"/><path d="M9.2 9.3c.3 1.9 1.6 3.4 3.6 4.4l1.1-1 1.7.8-.4 1.4c-3.4-.3-6.2-2.9-6.6-6.3l1.4-.5.8 1.7z" stroke-width="1.5"/>
        @break
    @case('salin')
        <rect x="8.5" y="8.5" width="11" height="11" rx="2"/><path d="M15.5 8.5V6a1.5 1.5 0 0 0-1.5-1.5H6A1.5 1.5 0 0 0 4.5 6v8A1.5 1.5 0 0 0 6 15.5h2.5"/>
        @break
    @default
        <circle cx="12" cy="12" r="9"/>
@endswitch
</svg>
