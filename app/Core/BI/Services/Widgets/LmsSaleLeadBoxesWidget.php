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

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Card;
use App\Core\BI\Services\Types\Structure;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class LmsSaleLeadBoxesWidget extends BaseWidget
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('card', 'card');
    }

    public function card(): Card
    {
        $todayDuration = [verta()->startDay()->toCarbon(), verta()->endDay()->toCarbon()];
        $yesterdayDuration = [verta()->subDay()->startDay()->toCarbon(), verta()->subDay()->endDay()->toCarbon()];
        $currentMonthDuration = [verta()->startMonth()->toCarbon(), verta()->endMonth()->toCarbon()];
        $currentYearDuration = [verta()->startYear()->toCarbon(), verta()->endYear()->toCarbon()];

        $taskCountToday = $this->getTaskCount(...$todayDuration);
        $taskCountYesterday = $this->getTaskCount(...$yesterdayDuration);
        $taskCountCurrentMonth = $this->getTaskCount(...$currentMonthDuration);
        $taskCountCurrentYear = $this->getTaskCount(...$currentYearDuration);

        $followupTaskCountToday = $this->getFollowupTaskCount(...$todayDuration);
        $followupTaskCountYesterday = $this->getFollowupTaskCount(...$yesterdayDuration);
        $followupTaskCountCurrentMonth = $this->getFollowupTaskCount(...$currentMonthDuration);
        $followupTaskCountCurrentYear = $this->getFollowupTaskCount(...$currentYearDuration);

        $successTaskCountToday = $this->getSuccessTaskCount(...$todayDuration);
        $successTaskCountYesterday = $this->getSuccessTaskCount(...$yesterdayDuration);
        $successTaskCountCurrentMonth = $this->getSuccessTaskCount(...$currentMonthDuration);
        $successTaskCountCurrentYear = $this->getSuccessTaskCount(...$currentYearDuration);

        return (new Card())
            ->addCard(
                'امروز، '.nice_date(now(), 'l %d %B'),
                [
                    "$taskCountToday تسک",
                    "$followupTaskCountToday پیگیری",
                    "$successTaskCountToday موفق",
                ],
                ColorEnum::Primary,
                'si-chart-line'
            )
            ->addCard(
                'دیروز، '.nice_date(now()->subDay(), 'l %d %B'),
                [
                    "$taskCountYesterday تسک",
                    "$followupTaskCountYesterday پیگیری",
                    "$successTaskCountYesterday موفق",
                ],
                ColorEnum::Warning,
                'si-chart-line',

            )
            ->addCard(
                'ماه جاری، '.nice_date(now(), '%B'),
                [
                    "$taskCountCurrentMonth تسک",
                    "$followupTaskCountCurrentMonth پیگیری",
                    "$successTaskCountCurrentMonth موفق",
                ],
                ColorEnum::Success,
                'si-chart-line'
            )
            ->addCard(
                'سال جاری، '.nice_date(now(), 'Y'),
                [
                    "$taskCountCurrentYear تسک",
                    "$followupTaskCountCurrentYear پیگیری",
                    "$successTaskCountCurrentYear موفق",
                ],
                ColorEnum::Danger,
                'si-chart-line'
            );
    }

    private function getTaskCount(Carbon $startDate, Carbon $endDate): int
    {
        return Task::query()
            ->whereHas('workflow', fn ($query) => $query
                ->where('type', WorkflowType::SALES)
            )
            ->whereBetween('finalized_at', [$startDate, $endDate])
            ->count();
    }

    private function getFollowupTaskCount(Carbon $startDate, Carbon $endDate): int
    {
        return Followup::query()
            ->whereHas('task', fn ($query) => $query
                ->whereHas('workflow', fn ($query) => $query
                    ->where('type', WorkflowType::SALES)
                )
            )
            ->where('type', FollowupType::Followup)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
    }

    private function getSuccessTaskCount(Carbon $startDate, Carbon $endDate): int
    {
        return Task::query()
            ->whereHas('workflow', fn ($query) => $query
                ->where('type', WorkflowType::SALES)
            )
            ->whereHas('state', function (Builder $query) {
                $query->where('position', '=', StatePosition::FinalSuccess);
            })
            ->whereBetween('finalized_at', [$startDate, $endDate])
            ->count();
    }
}
