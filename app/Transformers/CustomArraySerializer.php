<?php

namespace App\Transformers;

use League\Fractal\Serializer\ArraySerializer;

class CustomArraySerializer extends ArraySerializer
{

    public function collection(?string $resourceKey, array $data): array
    {
        return $data;
    }

    public function null(): ?array
    {
        return null;
    }
}
