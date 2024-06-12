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

namespace App\Core\Media\DTOs;

class MoveMediaToModelDTO
{
    public function __construct(
        private readonly string $srcEntityType,
        private readonly int $srcEntityId,
        private readonly string $destEntityType,
        private readonly int $destEntityId,
        private readonly ?string $collectionName = null
    ) {
    }

    public function getCollectionName(): ?string
    {
        return $this->collectionName;
    }

    public function getSrcEntityType(): string
    {
        return $this->srcEntityType;
    }

    public function getSrcEntityId(): int
    {
        return $this->srcEntityId;
    }

    public function getDestEntityType(): string
    {
        return $this->destEntityType;
    }

    public function getDestEntityId(): int
    {
        return $this->destEntityId;
    }
}
