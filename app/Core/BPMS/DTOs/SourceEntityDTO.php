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

use Illuminate\Contracts\Support\Arrayable;

class SourceEntityDTO implements Arrayable
{
    public function __construct(
        public int $taskId,
        public string $entityType,
        public int $entityId,
    ) {
    }

    public function toArray(): array
    {
        return [
            'task_id'     => $this->taskId,
            'entity_type' => $this->entityType,
            'entity_id'   => $this->entityId,
        ];
    }
}
