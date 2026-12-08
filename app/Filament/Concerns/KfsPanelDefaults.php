<?php

namespace App\Filament\Concerns;

use Filament\Panel;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Shared "Diwani (ديواني)" panel defaults.
 *
 * Every system panel (Archive, Meetings, Portal) applies this trait so the
 * three systems stay visually identical: Egyptian green as the primary
 * colour, gold as the accent, calm warm surfaces and Arabic RTL typography.
 */
trait KfsPanelDefaults
{
    protected function applyKfsDefaults(Panel $panel, string $systemName, string $systemTagline = 'محافظة كفر الشيخ'): Panel
    {
        return $panel
            ->brandName(config('app.name', 'ديواني') . ' — ' . $systemName)
            ->brandLogo(fn () => new \Illuminate\Support\HtmlString(
                view('filament.brand-logo', ['systemName' => $systemName])->render()
            ))
            ->brandLogoHeight('2.75rem')
            ->favicon(asset('favicon/favicon.ico').'?v=2')
            ->font('IBM Plex Sans Arabic')
            ->colors([
                'primary' => [
                    50 => '#eef4f1',
                    100 => '#dce9e4',
                    200 => '#b9d4cc',
                    300 => '#86b5a8',
                    400 => '#4f9483',
                    500 => '#2e7a68',
                    600 => '#216455',
                    700 => '#185447',
                    800 => '#123f35',
                    900 => '#0e332b',
                    950 => '#0a2924',
                ],
                'warning' => [
                    50 => '#f8f3e7',
                    100 => '#efe4cb',
                    200 => '#e3d2a6',
                    300 => '#d1b574',
                    400 => '#c6a563',
                    500 => '#b8954f',
                    600 => '#9c7c3f',
                    700 => '#8a6e36',
                    800 => '#6B511B',
                    900 => '#5A441B',
                    950 => '#34260B',
                ],
                'danger' => [
                    50 => '#f8eded',
                    100 => '#f1d9d9',
                    200 => '#EDB4AC',
                    300 => '#DF887B',
                    400 => '#CC5D4D',
                    500 => '#9b2c2c',
                    600 => '#862525',
                    700 => '#782820',
                    800 => '#5E211B',
                    900 => '#4C1D18',
                    950 => '#2A0F0D',
                ],
                'gray' => \Filament\Support\Colors\Color::Stone,
            ])
            ->maxContentWidth(MaxWidth::Full)
            ->sidebarCollapsibleOnDesktop()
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
            // NOTE: do NOT mark the list above as persistent. Livewire requests
            // (/livewire/update) already run the `web` group; re-running
            // EncryptCookies/StartSession on top of it double-encrypts the
            // session cookie, so the next request loses the session (419 + logout).
            ->authMiddleware([
                Authenticate::class,
            ], isPersistent: true)
            ->globalSearch(true)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->databaseTransactions()
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): View => view('portal.partials.panel-head', ['systemTagline' => $systemTagline]),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn (): View => view('portal.partials.sidebar-footer'),
            )
            ->renderHook(
                PanelsRenderHook::FOOTER,
                fn (): View => view('portal.partials.panel-footer'),
            );
    }
}
