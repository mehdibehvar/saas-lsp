<?php

namespace App\Core\General\Contracts\Entities;

class EntityMetadata
{
    public function __construct(private readonly string $nameEn, private readonly string $nameFa)
    {
    }

    public function getNameEn(): string
    {
        return $this->nameEn;
    }

    public function getNameFa(): string
    {
        return $this->nameFa;
    }
}
