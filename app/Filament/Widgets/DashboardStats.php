<?php

namespace App\Filament\Widgets;

use App\Models\BiayaOperasional;
use App\Models\Pemesanan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected static bool $isDiscovered = false;

    protected static ?string $pollingInterval = '60s';

    private function rupiah(float $nilai): string
    {
        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }

    protected function getStats(): array
    {
        $lunas = Pemesanan::where('status', 'lunas');

        $penjualanHariIni = (float) (clone $lunas)->whereDate('created_at', today())->sum('total_harga');
        $transaksiHariIni = (clone $lunas)->whereDate('created_at', today())->count();
        $totalPenjualan   = (float) (clone $lunas)->sum('total_harga');
        $totalBiaya       = (float) BiayaOperasional::sum('jumlah_biaya');
        $totalPembeli     = (clone $lunas)->distinct('nama_pemesan')->count('nama_pemesan');
        $menungguBayar    = Pemesanan::where('status', 'belum_lunas')->count();

        // Tren 7 hari terakhir untuk sparkline
        $tren = collect(range(6, 0))->map(fn ($i) => (float) Pemesanan::where('status', 'lunas')
            ->whereDate('created_at', today()->subDays($i))
            ->sum('total_harga'))->all();

        return [
            Stat::make('Penjualan Hari Ini', $this->rupiah($penjualanHariIni))
                ->description($transaksiHariIni . ' transaksi lunas')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->chart($tren)
                // Cokelat kopi = informasi netral (merah dipakai khusus untuk masalah)
                ->color('info'),

            Stat::make('Total Penjualan', $this->rupiah($totalPenjualan))
                ->description('Dari ' . $totalPembeli . ' pelanggan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('gray'),

            Stat::make('Laba Kotor', $this->rupiah($totalPenjualan - $totalBiaya))
                ->description('Penjualan − biaya operasional')
                ->descriptionIcon($totalPenjualan >= $totalBiaya ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($totalPenjualan >= $totalBiaya ? 'success' : 'danger'),

            Stat::make('Menunggu Pembayaran', $menungguBayar)
                ->description('Pesanan belum lunas')
                ->descriptionIcon('heroicon-m-clock')
                ->color($menungguBayar > 0 ? 'warning' : 'gray'),
        ];
    }
}
