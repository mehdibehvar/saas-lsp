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

namespace App\Core\BPMS\Services\OwnerOrdination\DTOs;

use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Contracts\Support\Arrayable;

class DedicatedOwnersEntityDTO implements Arrayable
{
    public function __construct(
        public readonly User $actor,
        public readonly int $workflowId,
        public readonly array $ownerIds,
        public readonly BaseModelContract $entity,
    ) {
    }

    public function toArray(): array
    {
        return [
            'user'       => $this->actor,
            'workflowId' => $this->workflowId,
            'ownerIds'   => $this->ownerIds,
            'entity'     => $this->entity,
        ];
    }
}
