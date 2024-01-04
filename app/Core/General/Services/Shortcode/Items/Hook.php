<?php

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\CMS\Entities\Hook as HookEntity;

class Hook extends BaseShortcode
{
    public string $name = 'hook';

    public function toHml()
    {
        $attributes = $this->attributes();

        $url = $this->parseContent();
        $type = $attributes['type'];
        $hook = HookEntity::query()->find($attributes['id']);

        return match ($type) {
            'button' => WebResponse::viewRender('modules.core.shortcode.button', compact('url', 'content', 'hook')),
            'form' => WebResponse::viewRender('modules.core.shortcode.form', compact('url', 'content', 'hook'))
        };
    }
}
