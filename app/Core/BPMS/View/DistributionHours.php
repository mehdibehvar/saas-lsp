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

namespace App\Core\BPMS\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\View\Component;

class DistributionHours extends Component
{
    public function __construct(
        public array $distributionPlan,
    ) {
    }

    public function render()
    {
        $days = $this->getDays();

        return WebResponse::view(
            'modules.bpms.workflow.partials.distribution-plan.hours',
            compact('days')
        );
    }

    private function getDays(): array
    {
        $weekDays = [
            'saturday'  => 'شنبه',
            'sunday'    => 'یکشنبه',
            'monday'    => 'دوشنبه',
            'tuesday'   => 'سه شنبه',
            'wednesday' => 'چهارشنبه',
            'thursday'  => 'پنج شنبه',
            'friday'    => 'جمعه',
        ];

        $days = [];

        foreach ($weekDays as $enName => $faName) {
            $days[] = $this->getDayDetails($enName, $faName);
        }

        return $days;
    }

    private function getDayDetails(string $enName, string $faName): array
    {
        $defaultEndTime   = 'thursday' === $enName ? 14 : 17;
        $defaultStartTime = 9;

        $dayPlan = $this->distributionPlan['hours'][$enName] ?? [];

        return [
            'fa'     => $faName,
            'en'     => $enName,
            'start'  => $dayPlan['start'] ?? $defaultStartTime,
            'end'    => $dayPlan['end']     ?? ('friday' === $enName ? '' : $defaultEndTime),
            'status' => $this->getDayStatus($dayPlan, $enName),
        ];
    }

    private function getDayStatus(array $dayPlan, string $enName): int
    {
        $isFriday = 'friday' === $enName;
        $status   = (int) ($dayPlan['status'] ?? 0);

        if ($isFriday) {
            return !empty($dayPlan) && 1 === $status ? 1 : 0;
        }

        return empty($dayPlan) || 1 === $status ? 1 : 0;
    }
}
