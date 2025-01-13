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

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector;

use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\Balance;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\LastFollower;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\LeastLead;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\Manual;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\MostIdle;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\Random;

enum OwnerSelectorMap: string
{
    case Random       = 'random';
    case LastFollower = 'last_follower';
    case LeastLead    = 'least_lead';
    case MostIdle     = 'most_idle';
    case Manual       = 'manual';
    case Balance      = 'balance';

    public static function default(): self
    {
        return self::LastFollower;
    }

    public static function forDistributionPlan(): array
    {
        return [
            self::Random,
            self::LastFollower,
            self::LeastLead,
            self::MostIdle,
            self::Manual,
        ];
    }

    public static function forManualDispatcher(): array
    {
        return [
            self::Random,
            self::LastFollower,
            self::LeastLead,
            self::MostIdle,
            self::Balance,
        ];
    }

    public function isDefault(): bool
    {
        return self::default() === $this;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::Random       => 'توزیع رندم',
            self::LastFollower => 'آخرین پیگیری کننده کاربر',
            self::LeastLead    => 'کمترین دارنده سرنخ',
            self::MostIdle     => 'خلوت ترین فرد',
            self::Manual       => 'ارسال مستقیم به مسئول توزیع',
            self::Balance      => 'توزیع برابر',
        };
    }

    public function getSelectorClass(): string
    {
        return match ($this) {
            self::Random       => Random::class,
            self::LastFollower => LastFollower::class,
            self::LeastLead    => LeastLead::class,
            self::MostIdle     => MostIdle::class,
            self::Manual       => Manual::class,
            self::Balance      => Balance::class,
        };
    }

    public function isSelectedFor(?array $distributionPlan): bool
    {
        if (empty($distributionPlan)) {
            return false;
        }

        return (!isset($distributionPlan['owner_selector']) && $this->isDefault())
            || isset($distributionPlan['owner_selector']) && $distributionPlan['owner_selector'] === $this->value;
    }
}
