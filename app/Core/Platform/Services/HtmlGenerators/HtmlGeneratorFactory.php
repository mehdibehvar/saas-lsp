<?php

namespace App\Core\Platform\Services\HtmlGenerators;
use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Enums\SettingType;

class HtmlGeneratorFactory
{
    public function create(SettingType $type): HtmlGenerator
    {
        return match ($type) {
            SettingType::Text,
            SettingType::Number,
            SettingType::Email => new InputHtmlGenerator($type->value),

            SettingType::CheckBox => new CheckboxHtmlGenerator(),

            SettingType::TextArea,
            SettingType::Json => new TextareaHtmlGenerator(),

            SettingType::Select => new SelectHtmlGenerator(),

            SettingType::Radio => new RadioHtmlGenerator(),

            SettingType::File => new FileHtmlGenerator(),

            SettingType::Color => new ColorHtmlGenerator(),

            SettingType::Boolean => new BooleanHtmlGenerator(),

            default => throw new \Exception("Unsupported input type: {$type->value}"),
        };
    }
}
