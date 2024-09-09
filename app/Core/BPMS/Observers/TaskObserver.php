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

namespace App\Core\BPMS\Observers;

use App\Core\BPMS\Entities\Task;

class TaskObserver
{
    public function saving(Task $task): void
    {
        if ($task->state->position->isFinal()) {
            $task->finalized_at ??= now();
            return;
        }

        if (!empty($task->finalized_at)) {
            $task->finalized_at = null;
            return;
        }
    }

    public function deleted(Task $task): void
    {
        $task->coupons()->delete();
        $task->followups()->delete();
        $task->source()->delete();
    }
}
