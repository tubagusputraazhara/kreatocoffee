<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            // Tidak memakai ->login() bawaan Filament: semua staf masuk lewat SATU pintu /login
            // (AuthController). Tamu yang membuka /admin otomatis diarahkan ke route('login').
            ->profile(isSimple: false)
            ->brandName('Kreato Coffee')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.svg'))
            ->font('Nunito')
            // Palet "ceri kopi" (sama dengan halaman pelanggan, kasir & login).
            // Ditulis per-shade supaya teks di atas warna tetap lolos kontras WCAG AA.
            ->colors([
                // Merah ceri Kreato: #C8412E di shade 600 (tombol utama)
                'primary' => [
                    50 => '253, 243, 240', 100 => '253, 236, 231', 200 => '249, 211, 201', 300 => '242, 174, 158',
                    400 => '229, 122, 99', 500 => '214, 86, 64', 600 => '200, 65, 46', 700 => '158, 47, 30',
                    800 => '126, 38, 24', 900 => '101, 31, 21', 950 => '58, 16, 10',
                ],
                'danger' => [
                    50 => '253, 243, 240', 100 => '253, 236, 231', 200 => '249, 211, 201', 300 => '242, 174, 158',
                    400 => '229, 122, 99', 500 => '200, 65, 46', 600 => '158, 47, 30', 700 => '126, 38, 24',
                    800 => '101, 31, 21', 900 => '80, 25, 17', 950 => '46, 12, 7',
                ],
                // Abu hangat: busa susu sampai espresso
                'gray' => [
                    50 => '251, 247, 242', 100 => '243, 235, 226', 200 => '233, 223, 213', 300 => '217, 203, 190',
                    400 => '168, 150, 138', 500 => '118, 102, 92', 600 => '94, 80, 71', 700 => '74, 61, 53',
                    800 => '58, 42, 33', 900 => '43, 29, 21', 950 => '28, 19, 13',
                ],
                // Hijau matcha: lunas / berhasil
                'success' => [
                    50 => '244, 248, 241', 100 => '234, 242, 227', 200 => '212, 229, 201', 300 => '178, 207, 163',
                    400 => '129, 170, 113', 500 => '97, 145, 83', 600 => '79, 125, 67', 700 => '63, 107, 52',
                    800 => '51, 85, 43', 900 => '42, 70, 36', 950 => '22, 38, 19',
                ],
                // Karamel: menunggu / perlu perhatian
                'warning' => [
                    50 => '254, 248, 238', 100 => '252, 239, 217', 200 => '248, 222, 178', 300 => '241, 196, 128',
                    400 => '227, 161, 74', 500 => '196, 128, 40', 600 => '138, 84, 16', 700 => '112, 68, 13',
                    800 => '92, 56, 12', 900 => '74, 45, 10', 950 => '46, 27, 5',
                ],
                // Cokelat kopi: info netral
                'info' => [
                    50 => '249, 245, 242', 100 => '243, 235, 226', 200 => '230, 216, 204', 300 => '207, 186, 169',
                    400 => '168, 138, 117', 500 => '133, 101, 82', 600 => '107, 76, 59', 700 => '86, 61, 47',
                    800 => '69, 49, 38', 900 => '55, 39, 30', 950 => '34, 23, 17',
                ],
            ])
            ->maxContentWidth(MaxWidth::Full)
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17rem')
            ->databaseNotifications()
            ->databaseNotificationsPolling('60s')
            ->navigationGroups([
                NavigationGroup::make('Transaksi')->icon('heroicon-o-banknotes'),
                NavigationGroup::make('Master Data')->icon('heroicon-o-circle-stack'),
                NavigationGroup::make('Laporan')->icon('heroicon-o-document-chart-bar'),
                NavigationGroup::make('Analisis')->icon('heroicon-o-sparkles'),
                NavigationGroup::make('Pengaturan')->icon('heroicon-o-adjustments-horizontal'),
            ])
            ->userMenuItems([
                MenuItem::make()
                    ->label('Buka Kasir (POS)')
                    ->url(fn () => route('kasir.index'))
                    ->icon('heroicon-o-calculator'),
                MenuItem::make()
                    ->label('Halaman Order Pelanggan')
                    ->url(fn () => route('order.index'))
                    ->icon('heroicon-o-device-phone-mobile'),
                // Logout bawaan Filament diarahkan ke route logout aplikasi (kembali ke /login)
                'logout' => MenuItem::make()
                    ->label('Keluar')
                    ->url(fn () => route('logout')),
            ])
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                // Pakai komponen tombol Filament: kelas Tailwind bebas (mis. md:inline-flex)
                // tidak ikut ter-compile di CSS bawaan Filament sehingga tidak tampil.
                fn () => Blade::render(
                    '<x-filament::button tag="a" :href="route(\'kasir.index\')" icon="heroicon-m-calculator" size="sm">Kasir</x-filament::button>'
                )
            )
            // Gaya tambahan panel admin (angka rapi, kartu, tabel) — lihat public/css/kreato-admin.css
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => new HtmlString(
                    '<meta name="theme-color" content="#C8412E">'
                    . '<link rel="stylesheet" href="' . e(asset('css/kreato-admin.css')) . '?v=' . @filemtime(public_path('css/kreato-admin.css')) . '">'
                    // Di HP/tablet (< 1024px) sidebar menutupi konten. Filament mengingat status "terbuka"
                    // (bawaan: terbuka), jadi tutup dulu sebelum Alpine membacanya agar halaman langsung terlihat.
                    // Pilihan di layar lebar disimpan terpisah lalu dikembalikan saat layar lebar lagi.
                    . '<script>try{var s=localStorage,k="kreatoSidebarDesktop";'
                    . 'if(matchMedia("(max-width: 1023px)").matches){if(s.getItem(k)===null){s.setItem(k,s.getItem("isOpen")||"true")}s.setItem("isOpen","false")}'
                    . 'else if(s.getItem(k)!==null){s.setItem("isOpen",s.getItem(k));s.removeItem(k)}}catch(e){}</script>'
                )
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->pages([
                Dashboard::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
