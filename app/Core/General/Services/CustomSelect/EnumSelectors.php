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

namespace App\Core\General\Services\CustomSelect;

use App\Core\General\Services\CustomSelect\Contracts\Selector;
use App\Core\General\Services\CustomSelect\Selectors\HlmsCourseSelector;
use App\Core\General\Services\CustomSelect\Selectors\HookSelector;
use App\Core\General\Services\CustomSelect\Selectors\LmsProductSelector;
use App\Core\General\Services\CustomSelect\Selectors\PositionSelector;
use App\Core\General\Services\CustomSelect\Selectors\RoleSelector;
use App\Core\General\Services\CustomSelect\Selectors\ShopProductSelector;
use App\Core\General\Services\CustomSelect\Selectors\SurveyItemSelector;

enum EnumSelectors: string
{
    case LmsProduct  = 'lms_products';
    case HlmsCourse  = 'hlms_courses';
    case ShopProduct = 'shop_products';
    case SurveyItem  = 'survey_items';
    case Role        = 'user_roles';
    case Position    = 'hr_positions';
    case Hook        = 'cms_hooks';

    public function getSelector(
        string $prefix,
        string $keySeparator,
        string $valueSeparator
    ): Selector {
        return match ($this) {
            self::LmsProduct  => new LmsProductSelector($prefix, $keySeparator, $valueSeparator),
            self::HlmsCourse  => new HlmsCourseSelector($prefix, $keySeparator, $valueSeparator),
            self::ShopProduct => new ShopProductSelector($prefix, $keySeparator, $valueSeparator),
            self::SurveyItem  => new SurveyItemSelector($prefix, $keySeparator, $valueSeparator),
            self::Role        => new RoleSelector($prefix, $keySeparator, $valueSeparator),
            self::Position    => new PositionSelector($prefix, $keySeparator, $valueSeparator),
            self::Hook        => new HookSelector($prefix, $keySeparator, $valueSeparator),
        };
    }
}
