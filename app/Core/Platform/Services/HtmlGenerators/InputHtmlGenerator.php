<?php

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

class InputHtmlGenerator implements HtmlGenerator
{
    private string $type;

    public function __construct(string $type)
    {
        $this->type = $type;
    }
    public function generate(Setting $setting): string
    {
        $isLtr = $setting->payload->is_ltr ?? false;
        return "<input type='{$this->type}' name='{$setting->key}' value='{$setting->value}' class='".($isLtr ? 'ltr' : 'rtl')."'>";
    }
}
