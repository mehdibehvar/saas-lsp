<?php

namespace App\Transformers;

use League\Fractal\Serializer\ArraySerializer;

class CustomArraySerializer extends ArraySerializer
{
    public function null(): ?array
    {
        return null;
    }
}
