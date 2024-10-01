<?php

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

class ColorHtmlGenerator implements HtmlGenerator
{
    public function generate(Setting $setting): string
    {
        return "<div class='input-group ltr'>
                <input type='color' class='min-w-fit color' autocomplete='off' style='max-width: 60px;height:46px' value='{$setting->value}'>
                <input type='text' name='{$setting->key}' class='base-color' value='{$setting->value}'>
                </div>";
    }
}
