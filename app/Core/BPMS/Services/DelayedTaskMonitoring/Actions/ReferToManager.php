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

namespace App\Core\BPMS\Services\DelayedTaskMonitoring\Actions;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DelayedTaskMonitoring\Contracts\DelayedAction;
use App\Core\BPMS\Services\ReferTaskToManager;

class ReferToManager implements DelayedAction
{
    public function __construct(
        private readonly ReferTaskToManager $referTaskToManager,
    ) {
    }

    public function execute(Task $task): void
    {
        $this->referTaskToManager->refer(
            $task,
            trans(
                'bpms::followup-messages.task_delayed_refer_to_manager',
                [
                    'hour' => round($task->state->max_delayed / 3600, 1),
                ]
            ),
        );
    }
}
