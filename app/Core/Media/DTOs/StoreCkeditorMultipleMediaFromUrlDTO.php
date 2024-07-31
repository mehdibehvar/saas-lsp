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

class StoreCkeditorMultipleMediaFromUrlDTO
{
    public function __construct(
        private readonly int $entityId,
        private readonly string $entityType,
        private readonly string $column,
        private readonly MoveAttachmentCommandCollectionDTO $attachments,
        private readonly ?string $collectionName = null,
        private readonly bool $clearMedia = true
    ) {
    }

    public function getEntityId(): int
    {
        return $this->entityId;
    }

    public function getEntityType(): string
    {
        return $this->entityType;
    }

    public function getColumn(): string
    {
        return $this->column;
    }

    public function getCollectionName(): ?string
    {
        return $this->collectionName;
    }

    public function getClearMedia(): bool
    {
        return $this->clearMedia;
    }

    public function getAttachments(): MoveAttachmentCommandCollectionDTO
    {
        return $this->attachments;
    }
}
