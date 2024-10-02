<?php

declare(strict_types=1);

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
