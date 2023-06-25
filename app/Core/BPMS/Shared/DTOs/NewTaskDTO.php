<?php

namespace App\Core\BPMS\Shared\DTOs;

use BPM\Shared\Entities\Workflow\Workflow;
use BPM\Shared\Entities\Workflow\WorkflowState;
use BPM\Shared\Enums\Source;
use App\Core\User\Entities\User;

class NewTaskDTO
{
    public Workflow $workflow;
    public Source $source;
    public int $creatorId;
    public array $owner;
    public int $productId;
    public User $user;
    public WorkflowState $workflowState;

    public function getWorkflow(): Workflow
    {
        return $this->workflow;
    }

    public function getSource(): Source
    {
        return $this->source;
    }

    public function getCreatorId(): int
    {
        return $this->creatorId;
    }

    public function getOwner(): array
    {
        return $this->owner;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getWorkflowState(): WorkflowState
    {
        return $this->workflowState;
    }
}
