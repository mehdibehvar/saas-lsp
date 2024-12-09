<?php

namespace App\Core\Platform\Observers;

use App\Core\Platform\Entities\Theme;
use Illuminate\Support\Facades\Cache;

class ThemeObserver
{
    public function updating(Theme $theme): void
    {
        if (!$theme->isDirty('is_active') || !$theme->is_active) return;

        Theme::where('id', '!=', $theme->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);
    }

    public function saved(): void
    {
        Cache::forget('is-show-theme-changer');
        Cache::forget('current-theme');
    }

    public function deleting(Theme $theme): void
    {
        $theme->is_active = false;
        $theme->save();
    }
}
