<?php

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

    protected function extractCommonVariables(Setting $setting): array
    {
        return [
            'type' => $this->type,
            'isLtr' => $setting->payload->is_ltr ?? false,
            'name' => $setting->key,
            'value' => $setting->value,
        ];
    }

    protected function renderView(string $view, array $variables): string
    {
        return WebResponse::viewRender($view, $variables);
    }
    protected function isOptionSelected(Setting $setting, string $optionValue, bool $isMultiple = false): string
    {
        $valueArray = $setting->value ? json_decode($setting->value, true) : [];

        if ($isMultiple && $setting->value) {
            return in_array($optionValue, $valueArray, true) ? 'selected' : '';
        }

        return $optionValue === $setting->value ? 'selected' : '';
    }
    abstract public function generate(Setting $setting): string;
}
