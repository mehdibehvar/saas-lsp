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

use App\Core\BPMS\Enums\TaskPriority;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class TaskDTO implements Arrayable
{
    public ?int $creatorId = null;

    public ?string $email = null;

    public ?int $userId = null;

    public ?string $entityType = null;

    public ?int $entityId = null;

    public ?array $payload = [];

    public ?int $state = null;

    public ?int $owner = null;

    public ?Carbon $nextFollowupDate = null;

    public ?TaskPriority $priority = null;

    public ?int $failureReasonId = null;

    public ?array $variableValues = null;

    public ?string $description = null;

    public ?int $paymentId = null;

    public ?Carbon $paidAt = null;

    public ?int $income = null;

    public ?int $secondsToDone = null;

    public ?int $currentSuccessProbability = null;

    public ?Carbon $lastFollowupDate = null;

    public ?int $finalizedAt = null;

    public ?Carbon $updatedAt = null;

    public ?Carbon $createdAt = null;

    public function __construct(
        public readonly string $fullName,
        public readonly string $mobile
    ) {
    }

    public function toArray()
    {
        return [
            'creatorId'                 => $this->creatorId,
            'email'                     => $this->email,
            'userId'                    => $this->userId,
            'entityType'                => $this->entityType,
            'entityId'                  => $this->entityId,
            'state'                     => $this->state,
            'owner'                     => $this->owner,
            'nextFollowupDate'          => $this->nextFollowupDate,
            'priority'                  => $this->priority,
            'failureReasonId'           => $this->failureReasonId,
            'variableValues'            => $this->variableValues,
            'description'               => $this->description,
            'paymentId'                 => $this->paymentId,
            'paidAt'                    => $this->paidAt,
            'income'                    => $this->income,
            'secondsToDone'             => $this->secondsToDone,
            'currentSuccessProbability' => $this->currentSuccessProbability,
            'lastFollowupDate'          => $this->lastFollowupDate,
            'finalizedAt'               => $this->finalizedAt,
            'updatedAt'                 => $this->updatedAt,
            'createdAt'                 => $this->createdAt,
        ];
    }
}
