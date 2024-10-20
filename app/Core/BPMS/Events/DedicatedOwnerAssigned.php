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

namespace App\Core\BPMS\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;

class DedicatedOwnerAssigned extends BaseBusinessEvent
{
    public function __construct(
        public readonly User $actor,
        public readonly int $workflowId,
        public readonly BaseModelContract $entity,
        public readonly array $ownerIds,
    ) {
    }

    public static function toPersian(): string
    {
        return 'تعریف پیگیری کننده های اختصاصی برای ورکفلو';
    }

    public static function entityVarName(): string
    {
        return 'actor';
    }
}
