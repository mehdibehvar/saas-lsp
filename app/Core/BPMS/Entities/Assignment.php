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

namespace App\Core\BPMS\Entities;

use App\Core\BPMS\Enums\AssignmentType;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int            $id
 * @property int            $workflow_id
 * @property int            $state_id
 * @property int            $user_id
 * @property int            $position_id
 * @property AssignmentType $type
 */
class Assignment extends Pivot
{
    public const TABLE = 'bpms_workflow_state_assignments';
}
