<?php

namespace App\Providers\Filament;

use App\Cms\Blueprints;
use App\Cms\PageBlueprint;
use App\Cms\SiteIcon;
use App\Notifications\AdminSignInCode;
use Filament\Auth\MultiFactor\Email\EmailAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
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
            ->login()
            // "Forgot password?" link on the sign-in page: emails a reset link to the admin's address (uses the site's mail settings)
            ->passwordReset()
            // Profile page (account menu, top right): name, email, password, and turning the emailed sign-in code on or off
            ->profile()
            // Optional emailed sign-in code: once a staff member turns it on, each sign-in also asks for a 6-digit code
            // sent to their email. AdminSignInCode sends it straight away (the hosting runs no queue worker).
            ->multiFactorAuthentication([
                EmailAuthentication::make()->codeNotification(AdminSignInCode::class),
            ])
            ->brandName('Aventra')
            ->brandLogo(asset('images/aventra-logo.png'))
            ->brandLogoHeight('2.75rem')
            ->favicon(fn (): string => SiteIcon::current()->url(32))
            // Bell icon at the top: a notice for each new website enquiry (sent by EnquiryController), checked every 30 seconds
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            // Travel photo behind the sign-in card (only affects the sign-in and password reset pages)
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn (): View => view('filament.sign-in-background'))
            // Gold "TEST SITE" strip on test copies (APP_ENV=staging), so the test admin is never mistaken for the live one
            ->renderHook(PanelsRenderHook::BODY_START, fn (): View => view('partials.test-site-banner'))
            ->renderHook(PanelsRenderHook::SIDEBAR_FOOTER, fn (): View => view('filament.sidebar-sign-out'))
            ->colors([
                'primary' => Color::hex('#168f98'),
            ])
            // One folding sidebar group per website page (see App\Filament\Pages\EditSection), in the same order as the site
            ->navigationGroups(collect(Blueprints::all())
                ->map(fn (PageBlueprint $blueprint) => NavigationGroup::make($blueprint->name())->collapsed())
                ->values()
                ->all())
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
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
