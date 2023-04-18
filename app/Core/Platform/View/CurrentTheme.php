<?php

namespace App\Core\Platform\View;

use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Enums\ThemeMode;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\Component;

class CurrentTheme extends Component
{
    public function render()
    {
        $themeMode = Cookie::get('themeMode', ThemeMode::Light->value);
        $theme = Cache::remember('current-theme-'.$themeMode, 60 * 60 * 24 * 7, function () use ($themeMode) {
            $theme = Theme::query()
                ->where('is_current', '=', true)
                ->where('mode', '=', $themeMode)
                ->first();

            if (! $theme) {
                $theme = Theme::query()
                    ->where('is_current', '=', true)
                    ->first();
            }

            return $theme;
        });

        return $theme ? $theme->rendered_css : '';
    }
}
