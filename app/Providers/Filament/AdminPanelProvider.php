<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\FinanceDashboard;
use App\Filament\Pages\Settings;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Tables\View\TablesRenderHook;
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
            ->topbar(false)
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->favicon(asset('images/favicon-v5.svg'))
            ->brandName('Konveksi Comos')
            ->login()
            ->colors([
                'primary' => '#155dfc',
                'danger' => Color::Rose,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'info' => Color::Blue,
            ])
            ->globalSearch(false)
            ->resourceEditPageRedirect('index')
            ->renderHook(TablesRenderHook::CONTENT_BEFORE, fn () => view('filament.tables.scroll-hint'))
            ->navigationGroups([
                NavigationGroup::make()->label('Operasional')->icon('heroicon-o-clipboard-document-list'),
                NavigationGroup::make()->label('Produk')->icon('heroicon-o-cube'),
                NavigationGroup::make()->label('Keuangan')->icon('heroicon-o-banknotes'),
                NavigationGroup::make()->label('Konten')->icon('heroicon-o-photo'),
            ])
            ->font('Poppins')
            ->collapsibleNavigationGroups()
            ->breadcrumbs(hasNavigationHierarchy: true)
            ->sidebarWidth('18rem')
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->userMenuItems([
                Action::make('settings')
                    ->label('Pengaturan WhatsApp')
                    ->url(fn (): string => Settings::getUrl())
                    ->icon('heroicon-o-cog-6-tooth')
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
            ])
            ->pages([
                Dashboard::class,
                FinanceDashboard::class,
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
