<?php

namespace App\Core\Platform\Mappers;

use App\Core\Platform\Entities\Theme;

class ThemeMapper
{
    public static function entityMap(
        Theme  $theme,
        int    $created_by,
        string $name_en,
        string $name_fa,
        array  $variables,
        bool   $is_active,
        int    $version,
        ?string $rendered_css = null
    ): Theme
    {
        $theme->created_by = $created_by;
        $theme->name_en = $name_en;
        $theme->name_fa = $name_fa;
        $theme->variables = $variables;
        $theme->rendered_css = $rendered_css;
        $theme->version = $version;
        $theme->is_active = $is_active;

        return $theme;
    }
}
