<?php

namespace App\Core\BPMS\Shared\DTOs;

use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use App\Core\BPMS\Shared\Enums\EntranceChannelType;
use Illuminate\Support\Carbon;

class NewSubTaskDTO
{
    private Workflow $workflow;
    private EntranceChannelType $entranceChannelType;
    private ?Carbon $nextActionDate;
    private ?Carbon $deadline;

    private int $productId;
    private int $planId;
    private int $referTo;
    private string $priority;
    private string $result;
    private ?string $failureReason;
    private bool $needTracking;

    public static function fromRequest(array $data): self
    {
        $newSubTaskDTO = new self();

        $newSubTaskDTO->workflow = Workflow::find($data['workflow_id']);
        $newSubTaskDTO->planId = $data['private_plan'];
        $newSubTaskDTO->productId = $data['product_id'];
        $newSubTaskDTO->entranceChannelType = EntranceChannelType::from($data['entrance_channel_type']);
        $newSubTaskDTO->result = $data['result'];
        $newSubTaskDTO->nextActionDate = isset($data['next_action_date']) ? Carbon::parse($data['next_action_date']) : null;
        $newSubTaskDTO->referTo = $data['refer_to'];
        $newSubTaskDTO->priority = $data['priority'];
        $newSubTaskDTO->failureReason = $data['failure_reason'] ?? null;
        $newSubTaskDTO->needTracking = $data['need_tracking'];
        $newSubTaskDTO->deadline = isset($data['deadline']) ? Carbon::parse($data['deadline']) : null;

        return $newSubTaskDTO;
    }

    public function getWorkflow(): Workflow
    {
        return $this->workflow;
    }

    public function getEntranceChannelType(): EntranceChannelType
    {
        return $this->entranceChannelType;
    }

    public function getNextActionDate(): ?Carbon
    {
        return $this->nextActionDate;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getPlanId(): int
    {
        return $this->planId;
    }

    public function getReferTo(): int
    {
        return $this->referTo;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getDeadline(): ?Carbon
    {
        return $this->deadline;
    }

    public function getResult(): string
    {
        return $this->result;
    }

    public function getFailureReason(): ?string
    {
        return $this->failureReason;
    }

    public function isNeedTracking(): bool
    {
        return $this->needTracking;
    }
}
