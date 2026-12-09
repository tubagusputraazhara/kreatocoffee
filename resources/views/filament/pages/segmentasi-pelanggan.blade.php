<x-filament-panels::page>

    {{-- Load Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @php
        $counts = collect($pelanggan)->countBy('label');
        $segmen = [
            ['label' => 'Pelanggan Setia',     'kelas' => 'setia',     'arti' => 'Sering & baru-baru ini belanja'],
            ['label' => 'Pelanggan Potensial', 'kelas' => 'potensial', 'arti' => 'Bisa diajak lebih sering datang'],
            ['label' => 'Pelanggan Jarang',    'kelas' => 'jarang',    'arti' => 'Sudah lama tidak belanja'],
        ];
    @endphp

    {{-- Ringkasan per segmen --}}
    <div class="kr-ringkas">
        @foreach ($segmen as $s)
            <div class="kr-kartu">
                <p class="kr-kartu__label"><span class="kr-titik kr-titik--{{ $s['kelas'] }}" aria-hidden="true"></span>{{ $s['label'] }}</p>
                <p class="kr-kartu__angka">{{ $counts[$s['label']] ?? 0 }} <span>pelanggan</span></p>
                <p class="kr-kartu__arti">{{ $s['arti'] }}</p>
            </div>
        @endforeach
    </div>

    @if (empty($pelanggan))
        <div class="kr-kosong">
            <span class="kr-kosong__ikon" aria-hidden="true">
                <x-filament::icon icon="heroicon-o-user-group" class="h-6 w-6" />
            </span>
            <h2 class="kr-kosong__judul">Data belum cukup untuk dikelompokkan</h2>
            <p class="kr-kosong__isi">
                Segmentasi butuh minimal 3 pelanggan berbeda dengan pesanan <strong>lunas</strong>.
                Halaman ini akan terisi otomatis setelah ada lebih banyak transaksi.
            </p>
        </div>
    @else

        {{-- Sebaran pelanggan --}}
        <x-filament::section
            heading="Sebaran pelanggan"
            description="Setiap titik adalah satu pelanggan: makin ke kiri makin baru belanja, makin ke atas makin besar total belanjanya.">
            <div style="height: 420px; position: relative;">
                <canvas id="scatterChart"></canvas>
            </div>
        </x-filament::section>

        {{-- Tabel detail --}}
        <x-filament::section heading="Detail pelanggan per segmen">
            <div class="kr-tabel-bungkus">
                <table class="kr-tabel">
                    <thead>
                        <tr>
                            <th>Nama pemesan</th>
                            <th class="kr-tengah">Terakhir belanja</th>
                            <th class="kr-tengah">Jumlah pesanan</th>
                            <th class="kr-kanan">Total belanja</th>
                            <th class="kr-tengah">Segmen</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach (collect($pelanggan)->sortBy('label') as $p)
                            <tr>
                                <td class="kr-tebal">{{ $p['nama'] }}</td>
                                <td class="kr-tengah">{{ $p['recency'] }} hari lalu</td>
                                <td class="kr-tengah">{{ $p['frequency'] }}x</td>
                                <td class="kr-kanan">Rp {{ number_format($p['monetary'], 0, ',', '.') }}</td>
                                <td class="kr-tengah">
                                    <x-filament::badge :color="$p['color']" class="inline-flex">
                                        {{ $p['label'] }}
                                    </x-filament::badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>

        {{-- Chart Script --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const canvas = document.getElementById('scatterChart');

                if (!canvas) {
                    console.error('Canvas scatterChart tidak ditemukan');
                    return;
                }

                const ctx = canvas.getContext('2d');

                const datasets = @json($chartData);

                new Chart(ctx, {
                    type: 'scatter',

                    data: {
                        datasets: datasets
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                position: 'bottom'
                            },

                            tooltip: {
                                callbacks: {
                                    label: function(context) {

                                        const p = context.raw;

                                        return (
                                            p.nama +
                                            ' | ' +
                                            context.dataset.label +
                                            ' | ' +
                                            p.x +
                                            ' hari lalu' +
                                            ' | ' +
                                            p.frequency +
                                            'x pesan' +
                                            ' | Rp ' +
                                            p.y.toLocaleString('id-ID')
                                        );
                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Terakhir belanja (hari lalu)'
                                },

                                ticks: {
                                    stepSize: 1
                                }
                            },

                            y: {
                                title: {
                                    display: true,
                                    text: 'Total belanja'
                                },

                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>

    @endif

</x-filament-panels::page>
