<?php

namespace App\Transformers;

use League\Fractal\Serializer\DataArraySerializer;

class CustomDataArraySerializer extends DataArraySerializer
{
    public function null(): ?array
    {
        return null;
    }
}
