<?php

namespace App\Filament\Pages;

use App\Http\Controllers\QrMejaController;
use Filament\Actions\Action;
use Filament\Pages\Page;

/**
 * Satu QR untuk semua meja. Admin mencetaknya lalu menaruh di setiap meja.
 */
class QrMeja extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-qr-code';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'QR Order Meja';
    protected static ?string $title = 'QR Order Meja';
    protected static ?int $navigationSort = 3;
    protected static ?string $slug = 'qr-meja';

    protected static string $view = 'filament.pages.qr-meja';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak kartu meja')
                ->icon('heroicon-o-printer')
                ->url(route('qr-meja.cetak'), shouldOpenInNewTab: true),
            Action::make('unduh')
                ->label('Unduh SVG')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->url(route('qr-meja.unduh')),
        ];
    }

    protected function getViewData(): array
    {
        return [
            'svg'    => QrMejaController::svg(280),
            'alamat' => QrMejaController::alamatOrder(),
        ];
    }
}
