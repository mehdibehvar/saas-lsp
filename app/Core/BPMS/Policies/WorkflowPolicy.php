<?php

namespace App\Core\BPMS\Policies;

use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class WorkflowPolicy extends Policy
{
    protected string $module = 'crm';

    protected function isOwner(User $user, Model $entity): bool
    {
        return $entity->workflow_manager == $user->id;
    }
}
