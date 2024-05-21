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

namespace App\Core\General\Services\CustomSelect;

use App\Core\General\Services\CustomSelect\Contracts\BaseSelector;
use App\Core\General\Services\CustomSelect\Selectors\HlmsCourseSelector;
use App\Core\General\Services\CustomSelect\Selectors\HookSelector;
use App\Core\General\Services\CustomSelect\Selectors\LmsProductSelector;
use App\Core\General\Services\CustomSelect\Selectors\PositionSelector;
use App\Core\General\Services\CustomSelect\Selectors\RoleSelector;
use App\Core\General\Services\CustomSelect\Selectors\ShopProductSelector;
use App\Core\General\Services\CustomSelect\Selectors\SurveyItemSelector;
use App\Core\General\Services\CustomSelect\Selectors\UserOfTheLastSevenDays;
use App\Core\General\Services\CustomSelect\Selectors\UserOfTheLastThirtyDays;

enum EnumSelectors: string
{
    case LmsProduct  = 'lms_products';
    case HlmsCourse  = 'hlms_courses';
    case ShopProduct = 'shop_products';
    case SurveyItem  = 'survey_items';
    case Role        = 'user_roles';
    case Position    = 'hr_positions';
    case Hook        = 'cms_hooks';
    case UserOfTheLastSevenDays         = 'users_of_the_last_seven_days';
    case UserOfTheLastThirtyDays        = 'users_of_the_last_thirty_days';

    public function getSelector(): BaseSelector
    {
        return match ($this) {
            self::LmsProduct  => new LmsProductSelector(),
            self::HlmsCourse  => new HlmsCourseSelector(),
            self::ShopProduct => new ShopProductSelector(),
            self::SurveyItem  => new SurveyItemSelector(),
            self::Role        => new RoleSelector(),
            self::Position    => new PositionSelector(),
            self::Hook        => new HookSelector(),
            self::UserOfTheLastSevenDays => new UserOfTheLastSevenDays(),
            self::UserOfTheLastThirtyDays => new UserOfTheLastThirtyDays(),
        };
    }
}
