<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Entities\Task;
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

    public function __construct(
        public Task $task,
        public FollowupType $type,
    ) {
        $this->payload = new FollowupPayloadObject();
    }
}
