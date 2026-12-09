<?php

namespace App\Filament\Resources\PelangganResource\Widgets;

use App\Models\Pelanggan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PelangganStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pelanggan', Pelanggan::count())
                ->description('Semua pelanggan terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('gray'),

            Stat::make(
                'Pelanggan Baru',
                Pelanggan::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count()
            )
                ->description('Bulan ini')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('success'),

            Stat::make(
                'Pelanggan Minggu Ini',
                Pelanggan::whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek(),
                ])->count()
            )
                ->description('Data pelanggan minggu ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('gray'),

            Stat::make(
                'Pelanggan Hari Ini',
                Pelanggan::whereDate('created_at', now()->toDateString())->count()
            )
                ->description('Data pelanggan hari ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('gray'),
        ];
    }
}