<?php

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

class BooleanHtmlGenerator implements HtmlGenerator
{
    public function generate(Setting $setting): string
    {
        return "<input type='checkbox' name='{$setting->key}' value='1' ".($setting->value ? 'checked' : '')." class='switch'>";
    }
}
