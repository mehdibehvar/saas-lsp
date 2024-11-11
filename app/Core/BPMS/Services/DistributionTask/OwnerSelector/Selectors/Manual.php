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

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\Contracts\BaseOwnerSelector;
use App\Core\BPMS\Services\DistributionTask\Contracts\OwnerSelectorStrategy;
use App\Core\User\Entities\User;

class Manual extends BaseOwnerSelector implements OwnerSelectorStrategy
{
    public function select(Task $task, array $ownerCandidates = []): User
    {
        throw new \RuntimeException(
            trans('bpms::dispatcher.owner_not_found')
        );
    }
}
