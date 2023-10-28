<?php

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\SuccessProbability;
use Carbon\Carbon;

class FollowupDTO
{
    public ?string $result = null;
    public ?FollowupChannel $channel = null;
    public ?SuccessProbability $successProbability = null;
    public ?Carbon $nextFollowupDate = null;
    public ?int $stateId = null;
    public ?int $referToId = null;
    public ?array $payload = null;
    public ?int $creatorId = null;

    public function __construct(public FollowupType $type)
    {
    }

    public function setResult(?string $result): self
    {
        $this->result = $result;

        return $this;
    }

    public function setChannel(?FollowupChannel $channel): self
    {
        $this->channel = $channel;

        return $this;
    }

    public function setSuccessProbability(?SuccessProbability $successProbability): self
    {
        $this->successProbability = $successProbability;

        return $this;
    }

    public function setNextFollowupDate(?Carbon $nextFollowupDate): self
    {
        $this->nextFollowupDate = $nextFollowupDate;

        return $this;
    }

    public function setStateId(?int $stateId): self
    {
        $this->stateId = $stateId;

        return $this;
    }

    public function setReferToId(?int $referToId): self
    {
        $this->referToId = $referToId;

        return $this;
    }

    public function setPayload(?array $payload): self
    {
        $this->payload = $payload;

        return $this;
    }

    public function setCreatorId(?int $creatorId): self
    {
        $this->creatorId = $creatorId;

        return $this;
    }
}
