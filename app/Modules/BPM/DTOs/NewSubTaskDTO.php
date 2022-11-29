<?php

namespace Modules\BPM\DTOs;

use Illuminate\Support\Carbon;
use Modules\BPM\Enums\SubTaskType;

class NewSubTaskDTO
{
    private string $fullName;
    private string $mobile;
    private string $email;
    private array $owner;
    private SubTaskType|string $subTaskType;
    private array $productIDs;
    private Carbon $nextActionDate;
    private string $result;
    private bool $needTracking;
    private string|null $failureReason;
    public static function fromRequest(array $data): self
    {
        $newSubTaskDTO = new self();
        $newSubTaskDTO->fullName = $data['fullname'];
        $newSubTaskDTO->mobile = $data['mobile'];
        $newSubTaskDTO->email = $data['email'];
        $newSubTaskDTO->owner = $data['owner'];
        $newSubTaskDTO->subTaskType = SubTaskType::tryFrom($data['subTaskType']) ?? '';
        $newSubTaskDTO->productIDs = $data['productIDs'];
        $newSubTaskDTO->nextActionDate = Carbon::parse($data['new_action_date']);
        $newSubTaskDTO->result = $data['result'];
        $newSubTaskDTO->needTracking = $data['needTracking'];
        $newSubTaskDTO->failureReason = $data['failure_reason'];
        return $newSubTaskDTO;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getMobile(): string
    {
        return $this->mobile;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getSubTaskType(): SubTaskType|string
    {
        return $this->subTaskType;
    }

    public function getProductIDs(): array
    {
        return $this->productIDs;
    }

    public function getNextActionDate(): Carbon
    {
        return $this->nextActionDate;
    }

    public function getResult(): string
    {
        return $this->result;
    }

    public function getOwner(): array
    {
        return $this->owner;
    }

    public function needTracking(): bool
    {
        return $this->needTracking;
    }

    public function getFailureReason(): ?string
    {
        return $this->failureReason;
    }
}
