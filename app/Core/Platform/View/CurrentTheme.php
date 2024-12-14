<?php

namespace App\Core\Platform\View;

use App\Core\Platform\Entities\Theme;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;

class CurrentTheme extends Component
{
    public function render()
    {
        $theme = Cache::remember('current-theme', 60 * 60 * 24 * 7, function (){
            return Theme::query()
                ->where('is_active', '=', true)
                ->first();
        });

        return $theme ? $theme->rendered_css : '';
    }
}
