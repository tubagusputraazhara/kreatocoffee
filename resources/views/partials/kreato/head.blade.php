{{-- Bagian <head> bersama: font, ikon tab, warna bar browser, dan gaya Kreato --}}
<meta name="theme-color" content="#FBF7F2">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('images/kreato-ikon-180.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/kreato.css') }}?v={{ @filemtime(public_path('css/kreato.css')) }}">
