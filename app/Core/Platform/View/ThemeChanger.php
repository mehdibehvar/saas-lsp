<?php

namespace App\Core\Platform\View;

use App\Core\Platform\Entities\Theme;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;

class ThemeChanger extends Component
{
    public function render()
    {
        $isShowThemeChanger = Cache::remember('is-show-theme-changer', 60 * 60 * 24 * 7, function () {
            return Theme::query()
                ->where('is_active', '=', true)
                ->count() > 1;
        });

        return $isShowThemeChanger ? "<i class='btn-circle theme-switcher si-moon-r'></i>" : '';
    }
}
