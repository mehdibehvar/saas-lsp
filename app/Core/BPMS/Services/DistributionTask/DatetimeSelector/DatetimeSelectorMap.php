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

namespace App\Core\BPMS\Services\DistributionTask\DatetimeSelector;

use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\Selectors\AfterOneDay;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\Selectors\AfterOneHour;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\Selectors\InTheMoment;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\Selectors\MostIdle;

enum DatetimeSelectorMap: string
{
    case InTheMoment  = 'in_the_moment';
    case AfterOneHour = 'after_one_hour';
    case AfterOnDay   = 'after_one_day';
    case MostIdle     = 'most_idle';

    public static function default(): self
    {
        return self::InTheMoment;
    }

    public function isDefault(): bool
    {
        return self::default() === $this;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::InTheMoment  => 'در لحظه',
            self::AfterOneHour => 'یک ساعت پس از ایجاد تسک',
            self::AfterOnDay   => '۲۴ ساعت پس از ایجاد تسک',
            self::MostIdle     => 'خلوت ترین زمان امروز',
        };
    }

    public function getSelectorClass(): string
    {
        return match ($this) {
            self::InTheMoment  => InTheMoment::class,
            self::AfterOneHour => AfterOneHour::class,
            self::AfterOnDay   => AfterOneDay::class,
            self::MostIdle     => MostIdle::class,
        };
    }

    public function isSelectedFor(?array $distributionPlan): bool
    {
        if (empty($distributionPlan)) {
            return false;
        }

        return (!isset($distributionPlan['datetime_selector']) && $this->isDefault())
            || isset($distributionPlan['datetime_selector']) && $distributionPlan['datetime_selector'] === $this->value;
    }
}
