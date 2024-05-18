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

use App\Core\Media\ValueObjects\Contracts\MediaConversionValueObjectContract;
use Illuminate\Support\Collection;

abstract class AbstractMediaConversionValueObject implements MediaConversionValueObjectContract
{
    public function __construct(
        protected readonly string $url,
        protected readonly int $width,
        protected readonly int $height,
    ) {
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getWidth(): int
    {
        return $this->width;
    }

    public function getHeight(): int
    {
        return $this->height;
    }

    public function toArray(): array
    {
        return [
            'full_url' => $this->getUrl(),
            'width'    => $this->getWidth(),
            'height'   => $this->getHeight(),
        ];
    }

    public function toCollection(): Collection
    {
        return collect($this->toArray());
    }
}
