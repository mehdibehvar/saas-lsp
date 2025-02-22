<?php

namespace App\Collections;

use App\Contracts\BaseCustomCollection;
use App\DTOs\V3RouteControllerDTO;

class V3RouteControllerCollection extends BaseCustomCollection
{
    protected function setExpectedClass(): void
    {
        $this->expectedClass = V3RouteControllerDTO::class;
    }
}
