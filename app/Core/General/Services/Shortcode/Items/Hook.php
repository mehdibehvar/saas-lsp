<?php

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Setting;
use App\Modules\CMS\Entities\Hook as HookEntity;

class Hook extends BaseShortcode
{
    public string $name = 'hook';

    public function toHml()
    {
        $attributes = $this->attributes();

        $type = $attributes['type'];
        $hook = HookEntity::query()->find($attributes['id']);
        $hookUrl = Setting::query()->where('key', 'hook_url_variabled')->first()->value;
        $label = $hook->slug;

        $link = match ($type){
            'button' => str_replace('{{slug}}', $hook->slug, $hookUrl),
            'form' => str_replace('{{slug}}', $hook->slug, $hookUrl)  . '/download',
        };

        return match ($type) {
            'button' => WebResponse::viewRender('modules.core.shortcode.button', compact('label', 'link')),
            'form' => WebResponse::viewRender('modules.core.shortcode.form', compact('hook', 'link'))
        };
    }
}
