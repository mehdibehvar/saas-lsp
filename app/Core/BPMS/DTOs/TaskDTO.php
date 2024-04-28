<?php

declare(strict_types=1);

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
    private ?int $creatorId = null;

    private ?string $email = null;

    private ?int $userId = null;

    private ?string $entityType = null;

    private ?int $entityId = null;

    private ?array $payload = [];

    private ?int $state = null;

    private ?int $owner = null;

    private ?Carbon $nextFollowupDate = null;

    private ?TaskPriority $priority = null;

    private ?int $failureReasonId = null;

    private ?array $variableValues = null;

    private ?string $description = null;

    private ?int $paymentId = null;

    private ?Carbon $paidAt = null;

    private ?int $income = null;

    private ?int $secondsToDone = null;

    private ?int $currentSuccessProbability = null;

    private ?Carbon $lastFollowupDate = null;

    private ?int $finalizedAt = null;

    private ?Carbon $updatedAt = null;

    private ?Carbon $createdAt = null;

    public function __construct(
        private readonly string $fullName,
        private readonly string $mobile
    ) {
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getMobile(): string
    {
        return $this->mobile;
    }

    public function getFailureReasonId(): ?int
    {
        return $this->failureReasonId;
    }

    public function getPaymentId(): ?int
    {
        return $this->paymentId;
    }

    public function getPaidAt(): ?int
    {
        return $this->paidAt;
    }

    public function getIncome(): ?int
    {
        return $this->income;
    }

    public function getSecondsToDone(): ?int
    {
        return $this->secondsToDone;
    }

    public function getCurrentSuccessProbability(): ?int
    {
        return $this->currentSuccessProbability;
    }

    public function getLastFollowupDate(): ?Carbon
    {
        return $this->lastFollowupDate;
    }

    public function getFinalizedAt(): ?int
    {
        return $this->finalizedAt;
    }

    public function getUpdatedAt(): ?int
    {
        return $this->updatedAt;
    }

    public function getCreatedAt(): ?int
    {
        return $this->createdAt;
    }

    public function getCreatorId(): ?int
    {
        return $this->creatorId;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getEntityType(): ?string
    {
        return $this->entityType;
    }

    public function getEntityId(): ?int
    {
        return $this->entityId;
    }

    public function getPayload(): ?array
    {
        return $this->payload;
    }

    public function getState(): ?int
    {
        return $this->state;
    }

    public function getOwner(): ?int
    {
        return $this->owner;
    }

    public function getNextFollowupDate(): ?Carbon
    {
        return $this->nextFollowupDate;
    }

    public function getPriority(): ?TaskPriority
    {
        return $this->priority;
    }

    public function getVariableValues(): array
    {
        return $this->variableValues ?? [];
    }

    public function getDescription(): string
    {
        return $this->description ?? '';
    }

    public function setPaymentId(?int $paymentId): self
    {
        $this->paymentId = $paymentId;

        return $this;
    }

    public function setPaidAt(?Carbon $paidAt): self
    {
        $this->paidAt = $paidAt;

        return $this;
    }

    public function setSecondsToDone(?int $secondsToDone): self
    {
        $this->secondsToDone = $secondsToDone;

        return $this;
    }

    public function setIncome(?int $income): self
    {
        $this->income = $income;

        return $this;
    }

    public function setCurrentSuccessProbability(?int $currentSuccessProbability): self
    {
        $this->currentSuccessProbability = $currentSuccessProbability;

        return $this;
    }

    public function setLastFollowupDate(?Carbon $lastFollowupDate): self
    {
        $this->lastFollowupDate = $lastFollowupDate;

        return $this;
    }

    public function setFinalizedAt(?int $finalizedAt): self
    {
        $this->finalizedAt = $finalizedAt;

        return $this;
    }

    public function setUpdatedAt(?Carbon $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function setCreatedAt(?Carbon $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function setFailureReasonId(?int $failureReasonId): self
    {
        $this->failureReasonId = $failureReasonId;

        return $this;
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
