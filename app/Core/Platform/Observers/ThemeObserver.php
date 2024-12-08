<?php

namespace App\Core\Platform\Observers;

use App\Core\Platform\Entities\Theme;
use Illuminate\Support\Facades\Cache;

class ThemeObserver
{
    public function updating(Theme $theme): void
    {
        if (!$theme->isDirty('is_active')) return;

        $currentActiveState = $theme->getOriginal('is_active');
        if ($currentActiveState) {
            $theme->setAttribute('is_active', false);
        } else {
            Theme::where('id', '!=', $theme->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }
    }

    public function updated(Theme $theme): void
    {
        if ($theme->wasChanged('is_active')) {
            Cache::forget('is-show-theme-changer');
            Cache::forget('current-theme');
        }
    }
}
