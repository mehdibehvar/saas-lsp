<?php

namespace App\Core\BPMS\Shared\Processors;

use App\Core\User\Facades\UserService;
use BPM\Shared\DTOs\TransferTasksDTO;
use BPM\Shared\Entities\Task;
use BPM\Shared\Entities\Workflow\Workflow;
use BPM\Shared\Entities\Workflow\WorkflowState;
use App\Core\BPMS\Shared\Enums\WorkflowStatePositionStatusType;

class TransferTasksProcessor
{
    private int $transferredTasksCount;

    public function __construct(private readonly TransferTasksDTO $transferTasksDTO)
    {
    }

    public function transfer(): void
    {
        $tasks = $this->getTasks();

        foreach ($tasks as $task) {
            if ($this->transferTasksDTO->isOwnerACallCenter()) {
                $newOwnerId = Task::recommendProperOwnerId();
            } else {
                $newOwnerId = $this->transferTasksDTO->getToOwner();
            }

            $task->addSwitchOwnerLog(UserService::userId(), $task->owner_id, $newOwnerId);
            $task->owner_id = $newOwnerId;
            $task->save();
        }

        $this->transferredTasksCount = $tasks->count();
    }

    private function getTasks()
    {
        if ($this->transferTasksDTO->workflowContainsAll()) {
            return $this->workflowAll();
        } else {
            return $this->nonAllWorkflow();
        }
    }

    private function workflowAll()
    {
        $sale = Workflow::find(1);

        $saleStartStatusPosition = WorkflowState::where('workflow_id', $sale->id)
            ->where('position_status', WorkflowStatePositionStatusType::START)
            ->pluck('id')
            ->toArray();

        $saleMiddleStatusPosition = WorkflowState::where('workflow_id', $sale->id)
            ->where('position_status', WorkflowStatePositionStatusType::MIDDLE)
            ->pluck('id')
            ->toArray();

        $saleTasks = Task::where('workflow_id', $sale->id)
            ->whereIn('workflow_state_id', array_merge($saleStartStatusPosition, $saleMiddleStatusPosition))
            ->where('owner_id', $this->transferTasksDTO->getFromOwner())
            ->where('next_action_date', '>', $this->transferTasksDTO->getStartDate())
            ->where('next_action_date', '<=', $this->transferTasksDTO->getEndDate())
            ->get();

        $nonSaleStatusPositions = WorkflowState::where('workflow_id', '!=', $sale->id)
            ->where('position_status', WorkflowStatePositionStatusType::START)
            ->pluck('id')
            ->toArray();

        $otherTasks = Task::where('workflow_id', '!=', $sale->id)
            ->whereIn('workflow_state_id', $nonSaleStatusPositions)
            ->where('owner_id', $this->transferTasksDTO->getFromOwner())
            ->where('next_action_date', '>', $this->transferTasksDTO->getStartDate())
            ->where('next_action_date', '<=', $this->transferTasksDTO->getEndDate())
            ->get();

        return $saleTasks->concat($otherTasks);
    }

    private function nonAllWorkflow()
    {
        $positionStatuses = WorkflowState::whereIn('position_status', [
            WorkflowStatePositionStatusType::START,
            WorkflowStatePositionStatusType::MIDDLE
        ])
            ->pluck('id')
            ->toArray();

        return Task::where('workflow_id', $this->transferTasksDTO->getWorkflow()->id)
            ->whereIn('workflow_state_id', $positionStatuses)
            ->where('owner_id', $this->transferTasksDTO->getFromOwner())
            ->where('next_action_date', '>', $this->transferTasksDTO->getStartDate())
            ->where('next_action_date', '<=', $this->transferTasksDTO->getEndDate())
            ->get();
    }

    public function transferredTasksCount(): int
    {
        return $this->transferredTasksCount;
    }
}
