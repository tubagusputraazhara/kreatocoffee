<x-filament-panels::page>
    <x-filament::section>
        <div class="kr-qr">
            <div class="kr-qr__gambar">
                {!! $svg !!}
            </div>

            <div class="kr-qr__isi">
                <h2 class="kr-qr__judul">Satu QR untuk semua meja</h2>
                <p class="kr-qr__teks">
                    Cetak QR ini dan taruh di setiap meja. Pelanggan scan, pilih nomor meja tempat
                    mereka duduk, lalu pesan. Pesanan langsung muncul di tab <b>Pesanan aktif</b> pada layar kasir.
                </p>

                <p class="kr-qr__label">Alamat di dalam QR</p>
                <p class="kr-qr__alamat">{{ $alamat }}</p>

                @if (str_contains($alamat, 'localhost') || str_contains($alamat, '127.0.0.1'))
                    <p class="kr-qr__peringatan">
                        <x-filament::icon icon="heroicon-m-exclamation-triangle" class="h-5 w-5" />
                        <span>
                            Alamat ini masih alamat lokal. Cetak ulang QR setelah aplikasi online di domain asli
                            agar bisa dibuka dari HP pelanggan.
                        </span>
                    </p>
                @endif
            </div>
        </div>
    </x-filament::section>
</x-filament-panels::page>
