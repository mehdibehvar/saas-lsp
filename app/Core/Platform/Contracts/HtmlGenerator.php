<?php

namespace App\Core\Platform\Contracts;

use App\Core\Platform\Entities\Setting;

interface HtmlGenerator
{
    public function generate(Setting $setting): string;
}
