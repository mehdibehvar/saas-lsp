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

namespace App\Core\BPMS\Services\TaskImporter;

class TaskImporterDTO
{
    private array $availableOwnerIds;

    private int $dispatcherDuration;

    private ?string $entityType = null;

    private ?int $entityId = null;

    public function __construct(
        private readonly array $records
    ) {
    }

    public function setAvailableOwnerIds(array $availableOwnerIds): self
    {
        $this->availableOwnerIds = $availableOwnerIds;

        return $this;
    }

    public function setDispatcherDuration(int $dispatcherDuration): self
    {
        $this->dispatcherDuration = $dispatcherDuration;

        return $this;
    }

    public function setEntityType(?string $entityType): self
    {
        $this->entityType = $entityType;

        return $this;
    }

    public function setEntityId(?int $entityId): self
    {
        $this->entityId = $entityId;

        return $this;
    }

    public function getRecords(): array
    {
        return $this->records;
    }

    public function getAvailableOwnerIds(): array
    {
        return $this->availableOwnerIds;
    }

    public function getDispatcherDuration(): int
    {
        return $this->dispatcherDuration;
    }

    public function getEntityType(): ?string
    {
        return $this->entityType;
    }

    public function getEntityId(): ?int
    {
        return $this->entityId;
    }
}
