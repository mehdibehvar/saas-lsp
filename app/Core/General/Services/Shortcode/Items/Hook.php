<?php

declare(strict_types=1);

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
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\CMS\Entities\Hook as HookEntity;

class Hook extends BaseShortcode
{
    public string $name = 'hook';
    private string $hookCookieName = 'from_hook';

    public function toHml()
    {
        $attributes = $this->attributes();

        $type = $attributes['type'];
        /** @var \App\Modules\CMS\Entities\Hook $hook * */
        $hook = HookEntity::query()->find($attributes['id']);
        $hookUrl = \setting('hook_url_variabled');
        $clientUrl = \setting('client_url');
        $label = $hook->slug;
        $labelFa = $hook->title_fa;
        if (!$hookUrl) {
            return '';
        }

        $url = UrlParser::parse($hook, $hookUrl);
        $user = UserService::user();
        $showLoginForm = !is_null($user) ? false : $hook->fields['conditions']['required_login'];
        $link = match ($type) {
            'button' => $url,
            'form' => $url . '/download',
        };

        return match ($type) {
            'button' => WebResponse::viewRender('modules.core.shortcode.button', compact('label', 'link', 'labelFa')),
            'form' => WebResponse::viewRender('modules.core.shortcode.form',
                compact(
                    'hook',
                    'link',
                    'clientUrl',
                    'showLoginForm'
                ))
        };
    }
}
