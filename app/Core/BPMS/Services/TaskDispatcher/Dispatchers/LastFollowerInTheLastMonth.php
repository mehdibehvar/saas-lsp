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

namespace App\Core\BPMS\Services\TaskDispatcher\Dispatchers;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Services\TaskDispatcher\Contracts\Dispatcher;

class LastFollowerInTheLastMonth extends Dispatcher
{
    public function dispatch(): bool
    {
        $lastFollower = $this->findLastFollower(
            new DateRange(now()->subMonth()->startOfDay(), now()->endOfDay())
        );
        if (null === $lastFollower) {
            return false;
        }

        return $this->referToFollower(
            $lastFollower,
            $this->diagnosisOfTheNextFollowUpDate(
                $this->dateRangeSelector->availableDateRange(),
                $lastFollower->id
            )
        );
    }
}
