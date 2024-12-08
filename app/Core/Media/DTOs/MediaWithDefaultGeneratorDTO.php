<?php

namespace App\Core\Media\DTOs;

use App\Models\Contracts\BaseModelContract;

class MediaWithDefaultGeneratorDTO
{
    public function __construct(
        private readonly BaseModelContract $model,
        private readonly string $collectionName,
    )
    {

    }

    public function getModel(): BaseModelContract
    {
        return $this->model;
    }

    public function getCollectionName(): string
    {
        return $this->collectionName;
    }
}
