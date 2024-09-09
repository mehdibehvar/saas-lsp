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

class StoreMediaFromUrlDTO
{
    public function __construct(
        private readonly int     $entityId,
        private readonly string  $entityType,
        private readonly string  $fileUrl,
        private readonly ?string $title = null,
        private readonly ?int    $userId = null,
        private readonly ?string $collectionName = null,
        private readonly string  $status = 'active',
        private readonly ?string $streamId = null,
        private readonly ?string $streamService = null,
        private readonly bool    $clearMedia = true,
        private readonly ?int    $attachmentId = null,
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

    public function getCollectionName(): ?string
    {
        return $this->collectionName;
    }

    public function getClearMedia(): bool
    {
        return $this->clearMedia;
    }

    public function getFileUrl(): string
    {
        return $this->fileUrl;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getStreamId(): ?string
    {
        return $this->streamId;
    }

    public function getStreamService(): ?string
    {
        return $this->streamService;
    }

    public function getAttachmentId(): ?int
    {
        return $this->attachmentId;
    }
}
