<?php

namespace App\Core\BPMS\Utilities;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Exceptions\InvalidOwnerException;
use App\Core\BPMS\Services\User;

class OwnerValidator
{
    public static function isValid(Workflow $workflow, User|int $owner): bool
    {
        if (self::isValidOwnerForWorkflow($workflow, $owner)) {
            return true;
        }

        return false;
    }

    /**
     * @throws InvalidOwnerException
     */
    public static function validateOrFail(Workflow $workflow, User|int $owner): void
    {
        if (self::isValidOwnerForWorkflow($workflow, $owner)) {
            return;
        }

        throw InvalidOwnerException::invalidSelectedOwner();
    }

    private function isValidOwnerForWorkflow(Workflow $workflow, User|int $owner): bool
    {
        $ownerId = is_int($owner) ? $owner : $owner->id;

        return in_array(
            $ownerId,
            $workflow->ownerCandidates->pluck('id')->toArray()
        );
    }
}
