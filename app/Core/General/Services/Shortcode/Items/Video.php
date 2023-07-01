<?php

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;

class Video extends BaseShortcode
{
    public string $name = 'video';

    public function toHml()
    {
        $attributes = $this->attributes();
        $urls = $this->parseContent();
        $url = $urls[0];

        return WebResponse::viewRender(
            'modules.core.shortcode.video',
            compact('attributes', 'url')
        );
    }
}
