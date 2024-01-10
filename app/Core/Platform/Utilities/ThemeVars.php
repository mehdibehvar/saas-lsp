<?php

namespace App\Core\Platform\Utilities;

class ThemeVars
{
    public static function render(array $variables): string
    {
        $rendered = '<style>:root {';
        foreach ($variables as $attribute => $value) {
            if (str_contains($value, '--')) {
                $value = "var({$value})";
            }
            $attribute = str_replace('_', '-', $attribute);
            $rendered .= "--{$attribute}:{$value};";
        }
        $rendered .= '}</style>';

        return $rendered;
    }
}
