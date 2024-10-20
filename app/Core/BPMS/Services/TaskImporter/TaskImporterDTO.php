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

namespace App\Core\BPMS\Services\TaskImporter;

use App\Core\BPMS\Entities\Workflow;
use App\Core\User\Entities\User;

class TaskImporterDTO
{
    public function __construct(
        public readonly User $currentUser,
        public readonly Workflow $workflow,
        public readonly array $records,
        public readonly array $availableOwnerIds,
        public readonly int $dispatcherDuration,
        public readonly string $entityType,
        public readonly int $entityId,
        public readonly bool $pinned = false,
    ) {
    }
}
