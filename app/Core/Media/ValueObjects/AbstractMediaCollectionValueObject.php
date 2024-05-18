<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Media\ValueObjects;

use App\Core\Media\ValueObjects\Contracts\MediaCollectionValueObjectContract;
use Illuminate\Database\Eloquent\Collection;

abstract class AbstractMediaCollectionValueObject implements MediaCollectionValueObjectContract
{
    protected array $mediaValueObjects = [];

    public function __construct(
        protected readonly Collection $mediaCollection
    ) {
        $this->parseMediaCollection();
    }

    public function getMediaCollection(): Collection
    {
        return $this->mediaCollection;
    }

    public function getMediaValueObjects(): array
    {
        return $this->mediaValueObjects;
    }

    public function toArray(): array
    {
        return collect($this->mediaValueObjects)
            ->map(static fn ($mediaValueObject) => $mediaValueObject->toArray())
            ->toArray()
        ;
    }

    public function toCollection(): \Illuminate\Support\Collection
    {
        return collect($this->mediaValueObjects)
            ->map(static fn ($mediaValueObject) => $mediaValueObject->toCollection())
        ;
    }
}
