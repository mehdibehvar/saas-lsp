<?php

namespace App\Core\AutoAction\Policies;

use App\Core\AutoAction\Entities\AutoAction;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;

class AutoActionPolicy
{
    public function create(User $user): AccessResponse
    {
        if ($this->canUserManageAutoActions($user)) {
            return AccessResponse::allow();
        }

        if ($this->isEntityWorkflowAndUserManagerOfWorkflow($user)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny('شما به این بخش دسترسی ندارید.');
    }

    public function update(User $user, AutoAction $action): AccessResponse
    {
        if ($this->canUserManageAutoActions($user)) {
            return AccessResponse::allow();
        }

        if ($this->isEntityWorkflowAndUserManagerOfWorkflow($user, $action->entity)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny('شما به این بخش دسترسی ندارید.');
    }

    public function delete(User $user, AutoAction $action): AccessResponse
    {
        if ($this->canUserManageAutoActions($user)) {
            return AccessResponse::allow();
        }

        if ($this->isEntityWorkflowAndUserManagerOfWorkflow($user, $action->entity)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny('شما به این بخش دسترسی ندارید.');
    }

    private function canUserManageAutoActions($user): bool
    {
        return $user->hasPosition('platform_owner') ||
            $user->hasPosition('manager') ||
            $user->hasPosition('marketing_manager');
    }

    private function isEntityWorkflowState(Model $entity = null): bool
    {
        return (new WorkflowState)->getMorphClass() == ($entity?->getMorphClass() ?? request()->get('entity_type'));
    }

    private function isEntityWorkflowAndUserManagerOfWorkflow(User $user, Model $entity = null): bool
    {
        if (!$this->isEntityWorkflowState($entity)) {
            return false;
        }

        /* @var WorkflowState $state */
        $state = $entity ?? WorkflowState::query()->find(request()->get('entity_id'));

        return !is_null($state) && $user->id == $state->workflow?->workflow_manager;
    }
}
