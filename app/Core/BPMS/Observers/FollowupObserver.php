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

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Events\FollowupCreated;

class FollowupObserver
{
    public function created(Followup $followup): void
    {
        $task                         = $followup->task;
        $task->state_id               = $followup->current_state_id        ?? $task->state_id;
        $task->current_state_position = $followup->currentState?->position ?? $task->current_state_position;
        $task->followup_count         = $task->followups()->count();
        if ($followup->success_probability) {
            $task->current_success_probability = $followup->success_probability;
        }
        if ($followup->next_followup_date) {
            $task->last_followup_date = now();
            $task->next_followup_date = $followup->next_followup_date;
        }
        $task->save();

        event(new FollowupCreated($followup, $task, $followup->creator));
    }
}
