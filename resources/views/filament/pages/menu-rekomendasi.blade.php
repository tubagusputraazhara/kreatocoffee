<x-filament-panels::page>

    @if(empty($rules))
        <div class="kr-kosong">
            <span class="kr-kosong__ikon" aria-hidden="true">
                <x-filament::icon icon="heroicon-o-light-bulb" class="h-6 w-6" />
            </span>
            <h2 class="kr-kosong__judul">Belum ada pasangan menu yang menonjol</h2>
            <p class="kr-kosong__isi">
                Rekomendasi muncul setelah cukup banyak pesanan berisi lebih dari satu menu.
                Coba buka lagi halaman ini setelah beberapa hari berjualan.
            </p>
        </div>
    @else
        <x-filament::section
            heading="Pasangan menu yang sering dipesan bersama"
            description="Dukungan = seberapa sering pasangan ini muncul di semua pesanan. Keyakinan = peluang menu kedua ikut dipesan bila menu pertama dipesan.">
            <div class="kr-tabel-bungkus">
                <table class="kr-tabel">
                    <thead>
                        <tr>
                            <th>Jika pelanggan pesan</th>
                            <th>Tawarkan juga</th>
                            <th class="kr-tengah">Dukungan (support)</th>
                            <th class="kr-tengah">Keyakinan (confidence)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rules as $rule)
                            <tr>
                                <td class="kr-tebal">{{ implode(', ', $rule['antecedent']) }}</td>
                                <td class="kr-tebal kr-aksen">{{ implode(', ', $rule['consequent']) }}</td>
                                <td class="kr-tengah">{{ round($rule['support'] * 100, 1) }}%</td>
                                <td class="kr-tengah">{{ round($rule['confidence'] * 100, 1) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    @endif

</x-filament-panels::page>
