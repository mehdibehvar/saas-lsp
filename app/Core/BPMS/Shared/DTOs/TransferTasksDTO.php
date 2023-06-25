<?php

namespace App\Core\BPMS\Shared\DTOs;

use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use Carbon\Carbon;

class TransferTasksDTO
{
    private Carbon $startDate;
    private Carbon $endDate;

    private string|int $workflow;
    private string $toOwner;
    private int $fromOwner;

    public static function fromRequest(array $data): self
    {
        $transferTasksDTO = new self();

        $transferTasksDTO->toOwner = $data['to_owner'];
        $transferTasksDTO->fromOwner = $data['from_owner'];
        $transferTasksDTO->workflow = $data['workflow'];
        $transferTasksDTO->startDate = Carbon::parse($data['start_date']);
        $transferTasksDTO->endDate = Carbon::parse($data['end_date']);

        return $transferTasksDTO;
    }

    public function isOwnerACallCenter(): bool
    {
        return $this->toOwner == 'callcenters';
    }

    public function workflowContainsAll(): bool
    {
        return $this->workflow = 'all';
    }

    public function getToOwner(): string
    {
        return $this->toOwner;
    }

    public function getFromOwner(): int
    {
        return $this->fromOwner;
    }

    public function getStartDate(): Carbon
    {
        return $this->startDate;
    }

    public function getEndDate(): Carbon
    {
        return $this->endDate;
    }

    public function getWorkflow(): Workflow
    {
        return Workflow::find($this->workflow);
    }
}
