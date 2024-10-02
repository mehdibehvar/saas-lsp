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

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Enums\SettingType;
use App\Core\Platform\Services\HtmlGenerators\Fields\BooleanHtmlGenerator;
use App\Core\Platform\Services\HtmlGenerators\Fields\CheckboxHtmlGenerator;
use App\Core\Platform\Services\HtmlGenerators\Fields\ColorHtmlGenerator;
use App\Core\Platform\Services\HtmlGenerators\Fields\FileEntityHtmlGenerator;
use App\Core\Platform\Services\HtmlGenerators\Fields\FileHtmlGenerator;
use App\Core\Platform\Services\HtmlGenerators\Fields\InputHtmlGenerator;
use App\Core\Platform\Services\HtmlGenerators\Fields\RadioHtmlGenerator;
use App\Core\Platform\Services\HtmlGenerators\Fields\SelectHtmlGenerator;
use App\Core\Platform\Services\HtmlGenerators\Fields\TextareaHtmlGenerator;

class HtmlGeneratorFactory
{
    /**
     * @throws \Exception
     */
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

            SettingType::Entity => new FileEntityHtmlGenerator(),

            SettingType::Color => new ColorHtmlGenerator(),

            SettingType::Boolean => new BooleanHtmlGenerator(),

            default => throw new \Exception("Unsupported input type: {$type->value}"),
        };
    }
}
