<?php

namespace App\Core\Platform\View;

use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Enums\ThemeMode;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\Component;

class ThemeChanger extends Component
{
    public function render()
    {
        $isShowThemeChanger = Cache::remember('is-show-theme-changer', 60 * 60 * 24 * 7, function () {
            return Theme::query()
                ->where('is_current', '=', true)
                ->count() > 1;
        });
        $class = Cookie::get('themeMode', ThemeMode::Light->value) == ThemeMode::Light->value ? 'si-moon-r' : 'si-sun-r';

        return $isShowThemeChanger ? "<i class='btn-circle theme-switcher $class'></i>" : '';
    }
}
