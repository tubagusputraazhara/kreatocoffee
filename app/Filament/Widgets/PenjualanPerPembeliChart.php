<?php

namespace App\Filament\Widgets;

use App\Models\Pemesanan;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class PenjualanPerPembeliChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected static ?string $heading = 'Top 8 Pelanggan';

    protected static ?string $description = 'Berdasarkan total belanja (pesanan lunas)';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $penjualan = Pemesanan::query()
            ->where('status', 'lunas')
            ->selectRaw('nama_pemesan, SUM(total_harga) as total')
            ->groupBy('nama_pemesan')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        // Peringkat dibaca dari atas ke bawah: batang mendatar satu warna lebih mudah dibandingkan
        // daripada potongan donat berwarna-warni.
        return [
            'datasets' => [[
                'label'           => 'Total belanja',
                'data'            => $penjualan->pluck('total')->map(fn ($t) => (float) $t)->all(),
                'backgroundColor' => '#C8412E',
                'hoverBackgroundColor' => '#9E2F1E',
                'borderRadius'    => 6,
                'borderWidth'     => 0,
                'maxBarThickness' => 26,
            ]],
            'labels' => $penjualan->pluck('nama_pemesan')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
            {
                indexAxis: 'y',
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (c) => ' Rp ' + Number(c.parsed.x).toLocaleString('id-ID') } },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            maxTicksLimit: 5,
                            maxRotation: 0,
                            callback: (v) => v >= 1000000 ? 'Rp ' + (v / 1000000).toLocaleString('id-ID') + ' jt'
                                : v >= 1000 ? 'Rp ' + (v / 1000).toLocaleString('id-ID') + ' rb'
                                : 'Rp ' + v,
                        },
                    },
                    y: { grid: { display: false } },
                },
            }
        JS);
    }
}
