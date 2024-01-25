<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\General\Services\Shortcode\Items;

use App\Core\General\Contracts\BaseShortcode;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\UrlParser;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\Entities\Hook as HookEntity;

class Hook extends BaseShortcode
{
    public string $name = 'hook';

    private string $subClass = 'ls-client-hook-';

    public function toHml()
    {
        $attributes = $this->attributes();

        $type = $attributes['type'];

        /** @var HookEntity $hook * */
        $hook    = HookEntity::query()->find($attributes['id']);
        $hookUrl = setting('hook_url_variabled');
        if (!$hook || !$type || !$hookUrl) {
            return '';
        }

        $hookUrl = UrlParser::parse($hook, $hookUrl);

        return match ($type) {
            'button' => $this->button($hook, $hookUrl),
            'form'   => $this->form($hook, $hookUrl),
            'inline' => $this->inline($hook, $hookUrl),
        };
    }

    private function form(HookEntity $hook, string $hookUrl): ?string
    {
        $clientUrl         = setting('client_url');
        $user              = UserService::user();
        $showLoginForm     = null !== $user ? false : $hook->fields['conditions']['required_login'];
        $downloadHookUrl   = sprintf('%s/download', $hookUrl);
        $subClass          = $this->subClass;
        $activeInputsCount = collect($hook->fields['inputs'])->where('active', true)->count();

        return WebResponse::viewRender(
            'modules.core.shortcode.hook.hook',
            compact('hook', 'downloadHookUrl', 'clientUrl', 'showLoginForm', 'subClass', 'activeInputsCount')
        );
    }

    private function inline(HookEntity $hook, string $hookUrl): ?string
    {
        $subClass = $this->subClass;

        return WebResponse::viewRender(
            'modules.core.shortcode.hook.hook-inline',
            compact('hook', 'subClass', 'hookUrl')
        );
    }

    private function button(HookEntity $hook, string $hookUrl): ?string
    {
        $subClass = $this->subClass;
        $link     = $hookUrl;
        $labelFa  = $hook->title_fa;

        return WebResponse::viewRender('modules.core.shortcode.button',
            compact('labelFa', 'link', 'subClass')
        );
    }
}
