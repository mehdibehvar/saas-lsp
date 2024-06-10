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

use App\Core\Media\ValueObjects\Contracts\MediaMetaDataValueObjectContract;
use Illuminate\Support\Collection;

abstract class AbstractMediaMetaDataValueObject implements MediaMetaDataValueObjectContract
{
    public function __construct(
        protected readonly array $metaData
    ) {
    }

    public function getMetaData(): array
    {
        return $this->metaData;
    }

    public function toArray(): array
    {
        return [
            'original_width'  => $this->getOriginalWidth(),
            'original_height' => $this->getOriginalHeight(),
            'duration'        => $this->getDuration(),
        ];
    }

    public function toCollection(): Collection
    {
        return collect($this->toArray());
    }
}
