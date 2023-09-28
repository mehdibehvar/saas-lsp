<?php

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;

class Title extends BaseShortcode
{
    public string $name = 'title';

    public function toHml()
    {
        $attributes = $this->attributes();
        $content = $this->parseContent();

        return WebResponse::viewRender(
            'modules.core.shortcode.title',
            compact('attributes', 'content')
        );
    }
}
