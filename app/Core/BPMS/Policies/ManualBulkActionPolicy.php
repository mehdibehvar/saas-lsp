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

namespace App\Core\BPMS\Policies;

use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;

class ManualBulkActionPolicy extends Policy
{
    protected string $module = 'bpms';

    public function download(User $user, ManualBulkAction $manualBulkAction): bool
    {
        return $user->hasPosition(['platform_owner', 'sales_manager', 'bpms_manager']);
    }
}
