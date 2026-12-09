<?php

namespace App\Providers;

use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Di hosting dengan HTTPS (sering di belakang proxy/Cloudflare) pastikan
        // semua URL, asset, dan redirect memakai https agar tidak "mixed content".
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // ->rupiah() untuk kolom, ringkasan & detail di panel admin: "Rp 18.000"
        // (tanpa ",00" seperti ->money('IDR')), sama dengan format di kasir & halaman order.
        $rupiah = function () {
            return $this->formatStateUsing(
                static fn ($state) => (blank($state) || ! is_numeric($state))
                    ? $state
                    : 'Rp ' . number_format((float) $state, 0, ',', '.')
            );
        };
        TextColumn::macro('rupiah', $rupiah);
        TextEntry::macro('rupiah', $rupiah);
        Summarizer::macro('rupiah', $rupiah);
    }
}
