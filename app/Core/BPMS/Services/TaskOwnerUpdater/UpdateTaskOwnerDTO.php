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

namespace App\Core\BPMS\Services\TaskOwnerUpdater;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\User\Entities\User;
use Carbon\Carbon;

class UpdateTaskOwnerDTO
{
    public function __construct(
        public readonly Task $task,
        public readonly User $owner,
        public readonly string $description,
        public readonly ?Carbon $nextFollowupDate = null,
        public readonly FollowupType $followupType = FollowupType::Dispatch,
        public readonly ?User $updater = null,
        public bool $pinned = false,
    ) {
    }
}
