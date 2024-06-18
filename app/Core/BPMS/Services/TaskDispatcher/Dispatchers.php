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

namespace App\Core\BPMS\Services\TaskDispatcher;

use App\Core\BPMS\Services\TaskDispatcher\Dispatchers\LastFollowerInTheLastMonth;
use App\Core\BPMS\Services\TaskDispatcher\Dispatchers\LastFollowerInTheLastWeek;
use App\Core\BPMS\Services\TaskDispatcher\Dispatchers\ManualDispatcher;
use App\Core\BPMS\Services\TaskDispatcher\Dispatchers\MostIdleEmployee;
use App\Core\BPMS\Services\TaskDispatcher\Dispatchers\RandomDispatcher;

enum Dispatchers: string
{
    case LastFollowerInTheLastMonth = 'last_follower_in_the_last_month';
    case LastFollowerInTheLastWeek  = 'last_follower_in_the_last_week';
    case MostIdleEmployee           = 'most_idle_employee';
    case Manual                     = 'manual';
    case Random                     = 'random';

    public function isDefault(): bool
    {
        return self::MostIdleEmployee === $this;
    }

    public function isSelectedFor(string $planName, ?array $distributionPlan): bool
    {
        if (null === $distributionPlan) {
            return false;
        }

        return (!isset($distributionPlan[$planName]) && $this->isDefault())
            || isset($distributionPlan[$planName]) && $distributionPlan[$planName] === $this->value;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::LastFollowerInTheLastMonth => 'آخرین فرد پیگیری کننده در یک ماه اخیر',
            self::LastFollowerInTheLastWeek  => 'آخرین فرد پیگیری کننده در یک هفته اخیر',
            self::MostIdleEmployee           => 'خلوت ترین فرد',
            self::Manual                     => 'ارسال مستقیم به مسئول توزیع',
            self::Random                     => 'توزیع رندم',
        };
    }

    public function getClass(): string
    {
        return match ($this) {
            self::LastFollowerInTheLastMonth => LastFollowerInTheLastMonth::class,
            self::LastFollowerInTheLastWeek  => LastFollowerInTheLastWeek::class,
            self::MostIdleEmployee           => MostIdleEmployee::class,
            self::Manual                     => ManualDispatcher::class,
            self::Random                     => RandomDispatcher::class,
        };
    }
}
