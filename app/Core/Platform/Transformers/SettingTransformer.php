<?php

namespace App\Core\Platform\Transformers;

use App\Core\Platform\Services\SettingInputHtmlGenerator;
use App\Core\Platform\Services\SettingViewResolver;
use App\Transformers\BaseTransformer;

class SettingTransformer extends BaseTransformer
{
    protected array $additionalFields = ['input','view'];
//    private SettingInputHtmlGenerator $inputHtmlGenerator;
//    private SettingViewResolver $viewResolver;
    public function __construct(
        SettingInputHtmlGenerator $inputHtmlGenerator,
        SettingViewResolver $viewResolver
    )
    {
//        $this->inputHtmlGenerator = $inputHtmlGenerator;
//        $this->viewResolver = $viewResolver;
    }

    protected function addInput($setting)
    {
        return app(SettingInputHtmlGenerator::class)->generate($setting);
    }

    protected function addView($setting): ?string
    {
        return app(SettingViewResolver::class)->resolve($setting);
    }

}
