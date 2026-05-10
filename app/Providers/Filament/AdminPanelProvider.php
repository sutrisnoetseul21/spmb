<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use Filament\Navigation\NavigationGroup;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('adminspmb')
            ->userMenuItems([
                \Filament\Navigation\MenuItem::make()
                    ->label('Beranda Utama')
                    ->url('/')
                    ->icon('heroicon-o-home'),
                \Filament\Navigation\MenuItem::make()
                    ->label('Dashboard Panitia')
                    ->url('/dashboard-panitia')
                    ->icon('heroicon-o-squares-2x2'),
            ])
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->brandLogo(fn () => new \Illuminate\Support\HtmlString('
                <div class="flex items-center gap-3">
                    ' . (get_setting('site_logo') ? '<img src="' . asset('storage/' . get_setting('site_logo')) . '" alt="Logo" class="fi-logo h-10">' : '') . '
                    <div class="flex flex-col">
                        <span class="text-xl font-bold leading-tight tracking-tight text-gray-950 dark:text-white">
                            ' . (auth()->check() && auth()->user()->school_info_id ? (\App\Models\SchoolInfo::find(auth()->user()->school_info_id)?->nama_sekolah ?? get_setting('site_name', 'PPDB Admin')) : get_setting('site_name', 'PPDB Admin')) . '
                        </span>
                    </div>
                </div>
            '))
            ->font('Plus Jakarta Sans', url: 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap')
            ->colors([
                'primary' => get_setting('primary_color') ? \Filament\Support\Colors\Color::hex(get_setting('primary_color')) : Color::Blue,
            ])
            ->renderHook(
                'panels::head.done',
                fn (): string => '<link rel="stylesheet" href="' . asset('resources/css/filament-custom.css') . '">',
            )
            ->renderHook(
                'panels::body.start',
                fn (): string => config('services.cloudflare.site_key') 
                    ? '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>' 
                    : '',
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\WelcomeBanner::class,
                Widgets\AccountWidget::class,
            ])
            ->navigationGroups([
                NavigationGroup::make()
                     ->label('Data Master'),
                NavigationGroup::make()
                     ->label('Manajemen Pendaftaran'),
                NavigationGroup::make()
                     ->label('Laporan'),
                NavigationGroup::make()
                     ->label('Pengaturan PPDB'),
                NavigationGroup::make()
                     ->label('Manajemen Pengguna'),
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
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
