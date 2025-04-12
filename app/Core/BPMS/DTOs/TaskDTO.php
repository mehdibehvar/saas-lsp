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

use App\Core\BPMS\Entities\ValueObjects\TaskPayloadObject;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class TaskDTO implements Arrayable
{
    public ?string $email = null;

    public ?int $userId = null;

    public ?string $entityType = null;

    public ?int $entityId = null;

    public ?int $stateId = null;

    public ?int $ownerId = null;

    public ?int $failureReasonId = null;

    public ?array $variableValues = null;

    public ?string $description = null;

    public ?int $paymentId = null;

    public ?int $income = null;

    public ?int $secondsToDone = null;

    //TODO: must change data type
    // it can make failed for example:
    // 100 is not a valid backing value for enum "App\Core\BPMS\Enums\SuccessProbability"
    // Core/BPMS/Mappers/TaskMapper.php: 135
    public ?int $currentSuccessProbability = null;

    public ?string $sourceTitle = null;

    public ?string $sourceType = null;

    public bool $pinned = false;

    public ?int $sourceId = null;

    public TaskPriority $priority;

    public ?User $creator = null;

    public TaskPayloadObject $payload;

    public ?Carbon $nextFollowupDate = null;

    public ?Carbon $paidAt = null;

    public ?Carbon $lastFollowupDate = null;

    public ?Carbon $finalizedAt = null;

    public ?Carbon $updatedAt = null;

    public ?Carbon $createdAt = null;

    public ?string $followupDescription = null;

    public function __construct(
        public readonly Workflow $workflow,
        public readonly string $mobile,
        public readonly ?string $fullName = null,
    ) {
        $this->payload = new TaskPayloadObject();
        $this->priority = TaskPriority::default();
    }

    public function toArray()
    {
        return (array) $this;
    }
}
