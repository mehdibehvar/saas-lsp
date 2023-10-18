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

    public function __construct(
        public ?int         $creatorId,
        public FollowupType $type
    )
    {
    }

    public function setResult(?string $result)
    {
        $this->result = $result;

        return $this;
    }

    public function setChannel(?FollowupChannel $channel)
    {
        $this->channel = $channel;

        return $this;
    }

    public function setSuccessProbability(?SuccessProbability $successProbability)
    {
        $this->successProbability = $successProbability;

        return $this;
    }

    public function setNextFollowupDate(?Carbon $nextFollowupDate)
    {
        $this->nextFollowupDate = $nextFollowupDate;

        return $this;
    }

    public function setStateId(?int $stateId)
    {
        $this->stateId = $stateId;

        return $this;
    }

    public function setReferToId(?int $referToId)
    {
        $this->referToId = $referToId;

        return $this;
    }

    public function setPayload(?array $payload)
    {
        $this->payload = $payload;

        return $this;
    }
}
