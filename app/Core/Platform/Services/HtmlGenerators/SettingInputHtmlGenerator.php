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

use App\Core\Platform\Entities\Setting;

class SettingInputHtmlGenerator
{
    private HtmlGeneratorFactory $factory;

    public function __construct(HtmlGeneratorFactory $factory)
    {
        $this->factory = $factory;
    }

    /**
     * @throws \Exception
     */
    public function generate(Setting $setting)
    {
        $generator = $this->factory->create($setting->type);

        return $generator->generate($setting);
    }
}
