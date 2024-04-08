<?php

namespace App\Core\BPMS\Services\TaskImporter;

use Carbon\Carbon;
use League\Csv\Reader;

class TaskImporterDTO
{
    private ?array $availableOwnerIds = null;

    private ?Carbon $dispatcherAt = null;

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
}
