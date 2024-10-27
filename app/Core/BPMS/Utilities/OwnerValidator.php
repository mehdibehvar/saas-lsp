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

namespace App\Core\BPMS\Utilities;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Exceptions\InvalidOwnerException;
use App\Core\User\Entities\User;

class OwnerValidator
{
    public static function isValid(Workflow $workflow, int|User $owner): bool
    {
        if (self::isValidOwnerForWorkflow($workflow, $owner)) {
            return true;
        }

        return false;
    }

    /**
     * @throws InvalidOwnerException
     */
    public static function validateOrFail(Workflow $workflow, int|User $owner): void
    {
        if (self::isValidOwnerForWorkflow($workflow, $owner)) {
            return;
        }

        throw InvalidOwnerException::invalidSelectedOwner();
    }

    private static function isValidOwnerForWorkflow(Workflow $workflow, int|User $owner): bool
    {
        $ownerId = \is_int($owner) ? $owner : $owner->id;

        return \in_array(
            $ownerId,
            $workflow->ownerCandidates->pluck('id')->toArray(),
            true
        );
    }
}
