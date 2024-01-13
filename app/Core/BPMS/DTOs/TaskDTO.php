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

class TaskDTO
{
    public ?string $creatorId = null;

    public ?string $email = null;

    public ?int $userId = null;

    public ?string $entityType = null;

    public ?int $entityId = null;

    public ?array $variableValues = null;

    public ?string $description = null;

    public ?array $payload = [];

    public ?int $state = null;

    public ?int $owner = null;

    public ?Carbon $nextFollowupDate = null;

    public ?TaskPriority $priority = null;

    public function __construct(
        public readonly string $fullName,
        public readonly string $mobile
    ) {
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function setUserId(?int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function setPriority(?TaskPriority $priority): self
    {
        $this->priority = $priority;

        return $this;
    }

    public function setEntityId(?int $entityId): self
    {
        $this->entityId = $entityId;

        return $this;
    }

    public function setEntityType(?string $entityType): self
    {
        $this->entityType = $entityType;

        return $this;
    }

    public function setVariableValues(?array $variableValues): self
    {
        $this->variableValues = $variableValues;

        return $this;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function setPayload(?array $payload): self
    {
        $this->payload = $payload;

        return $this;
    }

    public function setState(?int $state): self
    {
        $this->state = $state;

        return $this;
    }

    public function setOwner(?int $owner): self
    {
        $this->owner = $owner;

        return $this;
    }

    public function setNextFollowupDate(?Carbon $nextFollowupDate): self
    {
        $this->nextFollowupDate = $nextFollowupDate;

        return $this;
    }

    public function setCreatorId(?int $creator)
    {
        $this->creatorId = $creator;

        return $this;
    }
}
