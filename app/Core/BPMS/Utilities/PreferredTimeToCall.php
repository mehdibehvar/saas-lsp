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

namespace App\Core\BPMS\Utilities;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\Notify\Utilities\WorkflowDistributionPlan;

class PreferredTimeToCall
{
    public static function getMessage(Task $task): string
    {
        $preferredTimeToCall = self::getTime($task);
        if (empty($preferredTimeToCall)) {
            return $preferredTimeToCall;
        }
        $preferredTimeToCall = str_replace('-', ' الی ', $preferredTimeToCall);

        return trans('bpms::dispatcher.preferred_time_to_call', [
            'time' => $preferredTimeToCall,
        ]);
    }

    public static function getTime(Task $task): string
    {
        if (empty($task->payload->timeToCall)) {
            return '';
        }

        if (self::isTimeToCallOutOfRange($task->workflow, $task->payload->timeToCall)) {
            return '';
        }

        return $task->payload->timeToCall;
    }

    public static function isTimeToCallOutOfRange(Workflow $workflow, string $timeToCall): bool
    {
        if (!WorkflowDistributionPlan::isValid($workflow)) {
            return false;
        }

        list($start, $end) = explode('-', $timeToCall);

        foreach ($workflow->distribution_plan['hours'] as $day) {
            if (self::isTimeWithinRange($day, $start, $end)) {
                return false;
            }
        }

        return true;
    }

    private static function isTimeWithinRange(array $day, string $start, string $end): bool
    {
        return isset($day['status'])
            && 1 === $day['status']
            && $start <= $day['end']
            && $end >= $day['start'];
    }
}
