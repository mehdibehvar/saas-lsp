<?php

namespace App\Models\Contracts;

interface HasOwnerKey
{
    public function getOwnerId(): ?int;
}
