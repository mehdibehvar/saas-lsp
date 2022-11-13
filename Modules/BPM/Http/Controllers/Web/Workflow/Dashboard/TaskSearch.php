<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use Modules\BPM\Entities\Task;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\FailureReason;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\User\Entities\User;

class TaskSearch
{
    private Task $task;
    private User $user;
    private $query;

    public function __construct()
    {
        $this->task = new Task();
    }

    public function user(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function orderBy(string $orderBy): self
    {
        if ($orderBy == 'next_action_date') {
            $this->query = Task::query()
                ->orderBy('priority', 'asc')
                ->orderBy($orderBy, 'asc');

            return $this;
        }

        if ($orderBy == 'left_next_action_date') {
            $notInFailedAndClosed = WorkflowState::whereIn('position_status', [
                WorkflowStatePositionStatusType::FINAL_FAILED,
                WorkflowStatePositionStatusType::FINAL_CLOSED,
                WorkflowStatePositionStatusType::FINAL_SUCCESS
            ])->pluck('id')->toArray();

            $this->query = Task::query()
                ->whereNotIn('workflow_state_id', $notInFailedAndClosed)
                ->orderBy('next_action_date', 'asc')
                ->orderBy('priority', 'desc');

            return $this;
        }

        $this->query = Task::query()->orderBy($orderBy, 'desc');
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

    public function workflow(int $workflow): self
    {
        $this->query->where('workflow_id', $workflow);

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

        $this->query->where(function ($query) use ($keyword) {
            $query->orWhere('mobile', 'like', "%$keyword%")
                ->orWhere('email', 'like', "%$keyword%")
                ->orWhere('full_name', 'like', "%$keyword%")
                ->orWhere('user_id', $keyword)
                ->orWhere('description', 'like', "%$keyword%");
        });

        return $this;
    }

    public function product(int $productId = null): self
    {
        if (is_null($productId)) {
            return $this;
        }
        $this->query->where('product_id', $productId);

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

    public function get()
    {
        return $this->query->get();
    }

    public function paginate(int $page)
    {
        return $this->query::paginate($page);
    }

    public function cloneQuery()
    {
        return clone $this->query;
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
