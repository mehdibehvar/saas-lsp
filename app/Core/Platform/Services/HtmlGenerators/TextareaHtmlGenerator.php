<?php

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

class TextareaHtmlGenerator implements HtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $isLtr = $setting->payload->is_ltr ?? false;
        $class = ($isLtr ? 'ltr' : 'rtl');

        return "<textarea name='{$setting->key}' class='{$class}'>{$setting->value}</textarea>";
    }
}
