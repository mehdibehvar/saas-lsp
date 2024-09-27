<?php

namespace App\Core\Platform\Transformers;

use App\Core\Platform\Services\SettingInputHtmlGenerator;
use App\Core\Platform\Services\SettingViewResolver;
use App\Transformers\BaseTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingTransformer extends BaseTransformer
{
    protected array $additionalFields = ['input','view'];
    private SettingInputHtmlGenerator $inputHtmlGenerator;
    private SettingViewResolver $viewResolver;
    public function __construct(
        SettingInputHtmlGenerator $inputHtmlGenerator,
        SettingViewResolver $viewResolver,
        Request $request
    )
    {
        parent::__construct($request);
        $this->inputHtmlGenerator = $inputHtmlGenerator;
        $this->viewResolver = $viewResolver;
    }

    protected function addInput($setting)
    {
        return $this->inputHtmlGenerator->generate($setting);
    }

    protected function addView($setting): ?string
    {
        return $this->viewResolver->build($setting);
    }

}
