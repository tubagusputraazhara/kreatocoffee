{{--
    Logo Kreato Coffee (bintang tersenyum + nama). Gambar logonya di components/k-logo.
    Variabel opsional: $sub (teks kecil di bawah nama), $tautan (URL).
--}}
@php($tag = isset($tautan) ? 'a' : 'span')
<{{ $tag }} class="k-merek" @isset($tautan) href="{{ $tautan }}" @endisset>
    <span class="k-merek__ikon" aria-hidden="true"><x-k-logo /></span>
    <span class="k-merek__nama">Kreato Coffee @isset($sub)<span class="k-merek__sub">{{ $sub }}</span>@endisset</span>
</{{ $tag }}>
