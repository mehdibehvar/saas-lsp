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

namespace App\Core\BPMS\Services\TaskSearch\Handlers;

use App\Core\BPMS\Enums\TaskDateRange;
use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;
use Illuminate\Database\Eloquent\Builder;

class DateRangeFilter implements SearchHandler
{
    public function query(Builder $query, mixed $param): Builder
    {
        if (!$param instanceof TaskDateRange) {
            throw new \InvalidArgumentException('The entered filter is not valid.');
        }

        return match ($param) {
            TaskDateRange::ALL   => $query,
            TaskDateRange::TODAY => $query
                ->whereDate('next_followup_date', '>', now()->startOfDay()),
            TaskDateRange::YESTERDAY_AND_TODAY => $query
                ->whereBetween('next_followup_date', [verta()->subDay()->startDay()->toCarbon(), verta()->endDay()->toCarbon()]),
            TaskDateRange::YESTERDAY_AND_TODAY_AND_TOMORROW => $query
                ->whereBetween('next_followup_date', [verta()->subDay()->startDay()->toCarbon(), verta()->addDay()->endDay()->toCarbon()]),
            TaskDateRange::LAST_SEVEN_DAYS => $query
                ->whereBetween('next_followup_date', [verta()->subDays(7)->startDay()->toCarbon(), verta()->endDay()->toCarbon()]),
            TaskDateRange::DELAYED => $query
                ->whereNotNull('next_followup_date')
                ->where('next_followup_date', '<', now()),
        };
    }
}
