<?php

namespace App\Core\General\Contracts\Entities;

trait EntityHasMetadataTrait
{
    abstract public function metadata(): EntityMetadata;
}
