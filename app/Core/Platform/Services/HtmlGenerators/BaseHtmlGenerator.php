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

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

abstract class BaseHtmlGenerator implements HtmlGenerator
{
    protected ?string $type = null;

    public function __construct(?string $type = null)
    {
        $this->type = $type;
    }

    abstract public function generate(Setting $setting): string;

    protected function extractCommonVariables(Setting $setting): array
    {
        return [
            'type'  => $this->type,
            'isLtr' => $setting->payload->is_ltr ?? false,
            'name'  => $setting->key,
            'value' => $setting->value,
        ];
    }

    protected function renderView(string $view, array $variables): string
    {
        return WebResponse::viewRender($view, $variables);
    }
}
