<?php

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;

class Subtitle extends BaseShortcode
{
    public string $name = 'subtitle';

    public function toHml()
    {
        $attributes = $this->attributes();
        $content = $this->parseContent();

        return WebResponse::viewRender(
            'modules.core.shortcode.subtitle',
            compact('attributes', 'content')
        );
    }
}
