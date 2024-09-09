<?php

declare(strict_types=1);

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

namespace App\Modules\Portfolio\DTOs;

use Illuminate\Contracts\Support\Arrayable;

class PortfolioGalleryDTO implements Arrayable
{
    public function __construct(
        private readonly int    $portfolioId,
        private readonly ?string $galleryFile = null,
        private readonly ?string $galleryFileTitle = null,
        private readonly bool    $galleryFileDisplay = true,
    )
    {
    }

    public function getGalleryFile(): ?string
    {
        return $this->galleryFile;
    }

    public function getGalleryFileTitle(): ?string
    {
        return $this->galleryFileTitle;
    }

    public function getGalleryFileDisplay(): bool
    {
        return $this->galleryFileDisplay;
    }

    public function getPortfolioId(): int
    {
        return $this->portfolioId;
    }

    public function toArray(): array
    {
        return (array)$this;
    }
}
