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

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\User\Entities\User;
use Carbon\Carbon;

class BulkDispatchDTO
{
    public function __construct(
        public Workflow $workflow,
        public array $taskIds,
        public array $owners,
        public User $dispatcher,
        public OwnerSelectorMap $ownerSelector,
        public DatetimeSelectorMap $datetimeSelector,
        public ?Carbon $nextFollowupDate = null,
        public bool $pinned = false,
        public bool $dispatchAll = false,
        public bool $ignoreFixCallConflict = false,
    ) {
    }
}
