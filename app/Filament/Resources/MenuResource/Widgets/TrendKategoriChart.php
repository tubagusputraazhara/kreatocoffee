<?php

namespace App\Filament\Resources\MenuResource\Widgets;

use App\Models\MarketTrend;
use Filament\Widgets\ChartWidget;

class TrendKategoriChart extends ChartWidget
{
    protected int|string|array $columnSpan = 1;

    protected static ?string $maxHeight = '260px';

    // Urutan prediksi (1 = paling laris): dari ceri tua ke karamel muda, senada dengan palet Kreato
    private const WARNA = ['#9E2F1E', '#C8412E', '#E57A63', '#E3A14A', '#F1C480', '#D9CBBE'];

    // Disembunyikan sampai ada hasil analisis AI, supaya tidak tampil kartu grafik kosong.
    // Petunjuk untuk menjalankan analisis ada di subjudul halaman Menu.
    public static function canView(): bool
    {
        return MarketTrend::exists();
    }

    public function getHeading(): string
    {
        return 'Prediksi Kategori Terlaris ' . now()->year;
    }

    public function getDescription(): ?string
    {
        $latest = MarketTrend::latest()->first();

        return $latest
            ? 'Analisis AI terakhir: ' . $latest->created_at->translatedFormat('d M Y H:i')
            : 'Belum ada analisis. Tekan "Perbarui analisis AI".';
    }

    protected function getData(): array
    {
        $latest = MarketTrend::latest()->first();

        $labels = collect(preg_split('/\s*,\s*/', (string) $latest?->kategori_terlaris, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn ($item) => ucwords(strtolower(trim($item))))
            ->take(count(self::WARNA))
            ->values();

        // Bobot menurun sesuai urutan prediksi AI (posisi 1 = paling laris)
        $jumlah = $labels->count();
        $data   = $labels->keys()->map(fn ($i) => $jumlah - $i)->all();

        return [
            'datasets' => [[
                'data'            => $data,
                'backgroundColor' => array_slice(self::WARNA, 0, $jumlah),
                'borderWidth'     => 0,
            ]],
            'labels' => $labels->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'cutout'  => '65%',
            'plugins' => [
                'legend'  => ['position' => 'bottom', 'labels' => ['padding' => 16]],
                'tooltip' => ['enabled' => false],
            ],
            'scales' => [
                'x' => ['display' => false],
                'y' => ['display' => false],
            ],
        ];
    }
}
