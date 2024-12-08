<?php

namespace App\Core\Platform\DTOs;

class ThemeDTO
{
    public function __construct(
        public int     $created_by,
        public string  $name_en,
        public string  $name_fa,
        public object  $variables,
        public bool    $is_active,
        public int     $version,
        public ?string $rendered_css = null
    )
    {
    }
}
