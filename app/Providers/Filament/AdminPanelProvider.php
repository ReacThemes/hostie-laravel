<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\LatestMessages;
use App\Filament\Widgets\QuickLinks;
use App\Filament\Widgets\SiteStats;
use App\Support\DemoMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandName('Hostie')
            ->profile()
            ->colors([
                'primary' => Color::hex('#f59e0b'),
                'gray' => Color::Slate,
            ])
            ->font('Inter')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17rem')
            ->maxContentWidth(Width::Full)
            ->spa()
            ->navigationGroups([
                NavigationGroup::make('Menus')->icon('heroicon-o-bars-3-bottom-left'),
                NavigationGroup::make('Content')->icon('heroicon-o-pencil-square'),
                NavigationGroup::make('Home Pages')->icon('heroicon-o-home')->collapsed(),
                NavigationGroup::make('Blog')->icon('heroicon-o-newspaper'),
                NavigationGroup::make('Inbox')->icon('heroicon-o-inbox'),
                NavigationGroup::make('Pages')->icon('heroicon-o-document-duplicate')->collapsed(),
                NavigationGroup::make('Hosting Pages')->icon('heroicon-o-server-stack')->collapsed(),
                NavigationGroup::make('Domain Pages')->icon('heroicon-o-globe-alt')->collapsed(),
                NavigationGroup::make('Other Layouts')->icon('heroicon-o-squares-2x2')->collapsed(),
                NavigationGroup::make('Team')->icon('heroicon-o-users'),
            ])
            ->renderHook(PanelsRenderHook::HEAD_END, fn (): string => view('filament.admin-theme')->render())
            ->renderHook(PanelsRenderHook::BODY_START, fn (): string => DemoMode::active()
                ? '<div style="background:#fef3c7;color:#78350f;text-align:center;padding:8px 12px;font-size:14px;font-weight:500">Demo mode: look around freely. This account is read-only, so changes are not saved.</div>'
                : '')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                SiteStats::class,
                QuickLinks::class,
                LatestMessages::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
