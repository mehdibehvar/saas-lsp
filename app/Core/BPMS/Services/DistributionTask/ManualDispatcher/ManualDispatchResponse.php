<?php

declare(strict_types=1);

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

namespace App\Core\BPMS\Services\DistributionTask\ManualDispatcher;

use Illuminate\Contracts\Support\Arrayable;

class ManualDispatchResponse implements Arrayable
{
    public int $algorithmDistributedCount = 0;

    public array $algorithmOwners = [];

    public int $callConflictDistributedCount = 0;

    public array $callConflictOwners = [];

    public function toArray(): array
    {
        return [
            'algorithmDistributedCount' => $this->algorithmDistributedCount,
            'algorithmOwners' => $this->algorithmOwners,
            'callConflictDistributedCount' => $this->callConflictDistributedCount,
            'callConflictOwners' => $this->callConflictOwners,
        ];
    }
}
