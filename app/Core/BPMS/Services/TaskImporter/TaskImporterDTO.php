<?php

namespace App\Core\BPMS\Services\TaskImporter;

use Carbon\Carbon;
use League\Csv\Reader;
use phpDocumentor\Reflection\Types\Self_;

class TaskImporterDTO
{
    private ?array $availableOwnerIds = null;

    private ?Carbon $dispatcherAt = null;

    private ?string $entityType = null;
    private ?int $entityId = null;

    public function __construct(
        private readonly Reader $csvFile
    ) {
    }

    public function setAvailableOwnerIds(?array $availableOwnerIds): self
    {
        $this->availableOwnerIds = $availableOwnerIds;

        return $this;
    }

    public function setDispatcherAt(?Carbon $dispatcherAt): self
    {
        $this->dispatcherAt = $dispatcherAt;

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

    public function getCsvFile(): Reader
    {
        return $this->csvFile;
    }

    public function getAvailableOwnerIds(): ?array
    {
        return $this->availableOwnerIds;
    }

    public function getDispatcherAt(): ?Carbon
    {
        return $this->dispatcherAt;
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
