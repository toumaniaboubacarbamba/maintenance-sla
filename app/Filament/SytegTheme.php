<?php

namespace App\Filament;

use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;

class SytegTheme
{
    public static function apply(Panel $panel): Panel
    {
        return $panel
            ->brandName('SYTEG Maintenance')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('2.75rem')
            ->favicon(asset('images/logo-syteg.png'))
            ->colors(['primary' => Color::hex('#f58f25')])
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => new HtmlString(<<<'CSS'
                <style>
                    .fi-sidebar { background: #083908 !important; }
                    .fi-sidebar-item-btn .fi-sidebar-item-label,
                    .fi-sidebar-item-btn .fi-icon { color: #fff !important; }
                    .fi-sidebar-item-btn:hover,
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn { background: rgb(255 255 255 / .12) !important; }
                    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                    .fi-sidebar-item.fi-active .fi-icon { color: #f58f25 !important; }
                    .fi-topbar { border-bottom: 3px solid #f58f25; }
                </style>
                CSS));
    }
}
