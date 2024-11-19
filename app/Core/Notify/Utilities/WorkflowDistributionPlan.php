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

namespace App\Core\Notify\Utilities;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;

class WorkflowDistributionPlan
{
    public static function isValid(Workflow $workflow): bool
    {
        $plan = $workflow->distribution_plan ?? [];

        if (!self::existsRequires($plan)) {
            return false;
        }

        if (self::isManual($plan)) {
            return true;
        }

        return isset($plan['datetime_selector'], $plan['hours'])
            && !$workflow->ownerCandidates->isEmpty();
    }

    public static function existsRequires(array $plan): bool
    {
        return !empty($plan) && isset($plan['owner_selector']);
    }

    public static function isManual(array|Workflow $plan): bool
    {
        $plan = \is_array($plan) ? $plan : ($plan->distribution_plan ?? []);

        return isset($plan['owner_selector'])
            && $plan['owner_selector'] === OwnerSelectorMap::Manual->value;
    }
}
