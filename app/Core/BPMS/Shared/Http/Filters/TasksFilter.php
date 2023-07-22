<?php

namespace App\Core\BPMS\Shared\Http\Filters;

use App\Core\BPMS\Shared\Entities\Task;
use App\Core\BPMS\Shared\Entities\Workflow\WorkflowState;
use App\Core\BPMS\Shared\Enums\FailureReason;
use App\Core\BPMS\Shared\Enums\WorkflowStatePositionStatusType;
use App\Core\General\Contracts\EntityFilter;
use App\Core\User\Entities\User;
use App\Modules\Shop\Entities\Product;

class TasksFilter extends EntityFilter
{
    private User $user;

    public function __construct()
    {
        $this->query = Task::query();
    }

    public function user(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function orderBy($column, $direction = 'asc', bool $all = true): self
    {
        if (is_null($column)) {
            $column = $all ? 'created_at' : 'next_action_date';
        }
        if ($column == 'next_action_date') {
            $this->query
                ->orderBy('priority', $direction)
                ->orderBy($column, $direction);

            return $this;
        }

        if ($column == 'left_next_action_date') {
            $notInFailedAndClosed = WorkflowState::whereIn('position_status', [
                WorkflowStatePositionStatusType::FINAL_FAILED,
                WorkflowStatePositionStatusType::FINAL_CLOSED,
                WorkflowStatePositionStatusType::FINAL_SUCCESS
            ])->pluck('id')->toArray();

            $this->query
                ->whereNotIn('workflow_state_id', $notInFailedAndClosed)
                ->orderBy('next_action_date', $direction)
                ->orderBy('priority', 'desc');

            return $this;
        }

        $this->query->orderBy($column, 'desc');

        return $this;
    }

    public function showTasks(bool $all = false, bool $isManager = false): self
    {
        if (!$isManager and $all) {
            $this->showAllTasks();

            return $this;
        }

        $this->showMyTasks();

        return $this;
    }

    public function applyWorkflowAndWorkflowState(?string $workflowAndWorkflowState): self
    {
        if (is_null($workflowAndWorkflowState)) {
            return $this;
        }

        if (str_contains($workflowAndWorkflowState ?? '', ':')) {
            [$workflowId, $workflowStateId] = explode(':', $workflowAndWorkflowState);
            $this->workflow($workflowId)->workflowState($workflowStateId);
        }

        return $this;
    }

    public function workflow(?int $workflow = null): self
    {
        if (is_null($workflow)) {
            return $this;
        }

        $this->query->where('workflow_id', $workflow);

        return $this;
    }

    public function workflowIn(?array $ids = null): self
    {
        if (is_null($ids)) {
            return $this;
        }

        $this->query->whereIn('workflow_id', $ids);

        return $this;
    }

    public function workflowState(int $workflowStateId): self
    {
        $this->query->where('workflow_state_id', $workflowStateId);

        return $this;
    }

    public function search(string $keyword = null): self
    {
        if (is_null($keyword)) {
            return $this;
        }

        $this->query->orWhere('mobile', 'like', "%$keyword%")
            ->orWhere('email', 'like', "%$keyword%")
            ->orWhere('full_name', 'like', "%$keyword%")
            ->orWhere('user_id', $keyword)
            ->orWhere('description', 'like', "%$keyword%");

        return $this;
    }

    public function product(int $productId = null): self
    {
        if (is_null($productId)) {
            return $this;
        }
        $this->query->where('entity_type', 'lms_products')->where('entity_id', $productId);

        return $this;
    }

    public function failureReason(string $failureReason = null): self
    {
        if (is_null($failureReason)) {
            return $this;
        }

        $this->query->where('failure_reason', FailureReason::from($failureReason));

        return $this;
    }

    public function source(string $source = null): self
    {
        if (is_null($source)) {
            return $this;
        }

        $this->query->where('source', $source);

        return $this;
    }

    public function owner(int $id = null, $isManager = false): self
    {
        if (is_null($id) and !$isManager) {
            return $this;
        }

        $this->query->where('owner_id', $id);

        return $this;
    }

    private function showAllTasks(): void
    {
        $this->query->where('owner_id', $this->user->id);
    }

    private function showMyTasks(): void
    {
        $this->query->where('owner_id', $this->user->id)->whereNull('workflow_final_status');
    }
}
