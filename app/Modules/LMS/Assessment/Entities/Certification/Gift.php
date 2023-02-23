<?php

namespace App\Modules\LMS\Assessment\Entities\Certification;

class Gift
{
    private string $entity;
    private int $entityId;

    public function __construct(string $entity, int $entityId)
    {
        $this->entity = $entity;
        $this->entityId = $entityId;
    }

    public function getEntity(): string
    {
        return $this->entity;
    }

    public function getEntityId(): int
    {
        return $this->entityId;
    }
}
