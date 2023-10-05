<?php

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\SuccessProbability;
use Carbon\Carbon;

class FollowupDTO
{
    public function __construct(
        public ?int                $creatorId,
        public FollowupType        $type,
        public ?string             $result = null,
        public ?FollowupChannel    $channel = null,
        public ?SuccessProbability $successProbability = null,
        public ?Carbon             $nextFollowupDate = null,
        public ?int                $stateId = null,
        public ?int                $referToId = null,
        public ?array              $payload = null
    )
    {
    }
}
