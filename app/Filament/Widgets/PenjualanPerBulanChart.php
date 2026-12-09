<?php

namespace App\Filament\Widgets;

use App\Models\Pemesanan;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class PenjualanPerBulanChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected static ?string $heading = 'Penjualan Per Bulan';

    protected static ?string $description = 'Total pesanan lunas setiap bulan';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '280px';

    public ?string $filter = null;

    protected function getFilters(): ?array
    {
        $tahunIni = Carbon::now()->year;

        return collect(range($tahunIni, $tahunIni - 4))
            ->mapWithKeys(fn ($y) => [(string) $y => (string) $y])
            ->all();
    }

    protected function getData(): array
    {
        $tahun = (int) ($this->filter ?? Carbon::now()->year);

        // 1 query (bukan 12 query per bulan)
        $perBulan = Pemesanan::query()
            ->where('status', 'lunas')
            ->whereYear('created_at', $tahun)
            ->selectRaw('MONTH(created_at) as bulan, SUM(total_harga) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $data = collect(range(1, 12))->map(fn ($b) => (float) ($perBulan[$b] ?? 0))->all();

        return [
            'datasets' => [[
                'label'           => 'Total Penjualan',
                'data'            => $data,
                'borderColor'     => '#C8412E',
                'backgroundColor' => 'rgba(200,65,46,0.10)',
                'pointBackgroundColor' => '#C8412E',
                'pointRadius'     => 3,
                'borderWidth'     => 2.5,
                'fill'            => true,
                'tension'         => 0.35,
            ]],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): RawJs
    {
        // Sumbu & tooltip dalam format rupiah (mis. "Rp 200 rb", "Rp 192.000")
        return RawJs::make(<<<'JS'
            {
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (c) => ' Rp ' + Number(c.parsed.y).toLocaleString('id-ID') } },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            maxTicksLimit: 6,
                            callback: (v) => v >= 1000000 ? 'Rp ' + (v / 1000000).toLocaleString('id-ID') + ' jt'
                                : v >= 1000 ? 'Rp ' + (v / 1000).toLocaleString('id-ID') + ' rb'
                                : 'Rp ' + v,
                        },
                    },
                    x: { grid: { display: false } },
                },
            }
        JS);
    }
}
