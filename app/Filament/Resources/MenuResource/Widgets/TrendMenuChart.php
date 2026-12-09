<?php

namespace App\Filament\Resources\MenuResource\Widgets;

use App\Models\MarketTrend;
use Filament\Widgets\ChartWidget;

class TrendMenuChart extends ChartWidget
{
    protected static ?string $heading = 'Top Menu / Rasa yang Sedang Tren';

    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '260px';

    // Peringkat tren: satu warna ceri yang makin muda untuk urutan berikutnya
    private const WARNA = ['#C8412E', '#D65640', '#E57A63', '#F2AE9E', '#F9D3C9'];

    // Disembunyikan sampai ada hasil analisis AI, supaya tidak tampil kartu grafik kosong.
    // Petunjuk untuk menjalankan analisis ada di subjudul halaman Menu.
    public static function canView(): bool
    {
        return MarketTrend::exists();
    }

    public function getDescription(): ?string
    {
        $latest = MarketTrend::latest()->first();

        return $latest?->nama_tren ?? 'Belum ada analisis. Tekan "Perbarui analisis AI".';
    }

    protected function getData(): array
    {
        $latest = MarketTrend::latest()->first();

        $labels = collect(preg_split('/\s*,\s*/', (string) $latest?->menu_populer, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($item) => ucwords(strtolower(trim($item))))
            ->take(count(self::WARNA))
            ->values();

        // Skor peringkat (100, 90, 80, ...) sesuai urutan dari AI
        $data = $labels->keys()->map(fn ($i) => 100 - ($i * 10))->all();

        return [
            'datasets' => [[
                'label'           => 'Skor tren',
                'data'            => $data,
                'backgroundColor' => array_slice(self::WARNA, 0, $labels->count()),
                'borderRadius'    => 8,
            ]],
            'labels' => $labels->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins'   => ['legend' => ['display' => false]],
            'scales'    => [
                'x' => ['grid' => ['display' => false], 'max' => 100, 'ticks' => ['display' => false]],
                'y' => ['grid' => ['display' => false]],
            ],
        ];
    }
}
