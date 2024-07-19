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

use App\Core\BPMS\Services\TaskDispatcher\Contracts\Dispatcher;
use App\Core\User\Entities\User;
use Illuminate\Support\Arr;

class RandomDispatcher extends Dispatcher
{
    public function dispatch(): bool
    {
        /** @var User $employee */
        $employee = User::query()
            ->select(['id', 'display_name'])
            ->where('id', Arr::random($this->distributionPlan['owner_candidates']))
            ->first()
        ;
        if (!$employee) {
            return false;
        }

        return $this->referToFollower(
            $employee,
            $this->diagnosisOfTheNextFollowUpDate(
                $this->dateRangeSelector->availableDateRange(),
                $employee->id
            )
        );
    }
}
