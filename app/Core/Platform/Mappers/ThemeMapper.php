<?php

namespace App\Core\Platform\Mappers;

use App\Core\Platform\DTOs\ThemeDTO;
use App\Core\Platform\Entities\Theme;

class ThemeMapper
{
    public static function entityMap(
        Theme    $theme,
        ThemeDTO $themeDTO
    ): Theme
    {
        $theme->created_by = $themeDTO->created_by;
        $theme->name_en = $themeDTO->name_en;
        $theme->name_fa = $themeDTO->name_fa;
        $theme->variables = $themeDTO->variables;
        $theme->rendered_css = $themeDTO->rendered_css;
        $theme->version = $themeDTO->version;

        return $theme;
    }
}
