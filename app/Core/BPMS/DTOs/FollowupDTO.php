<?php

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Entities\ValueObjects\FollowupPayloadObject;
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
    public FollowupPayloadObject $payload;
    public ?int $creatorId = null;

    public function __construct(public FollowupType $type)
    {
        $this->payload = new FollowupPayloadObject();
    }
}
