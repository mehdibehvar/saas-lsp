<?php

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;

class Note extends BaseShortcode
{
    public string $name = 'note';

    public function toHml()
    {
        $content = $this->parseContent();

        return WebResponse::viewRender(
            'modules.core.shortcode.note',
            compact('content')
        );
    }
}
