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

namespace App\Core\Attachment\DTOs;

use App\Core\Attachment\Enums\AttachmentType;

class UploadedFileDTO
{
    private ?string $title = null;

    private ?string $entityType = null;

    private ?int $entityId = null;

    private ?AttachmentType $attachmentType = null;

    public function __construct(
        private readonly array $uploadedFile,
        private readonly int $userId
    ) {}

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getEntityType(): ?string
    {
        return $this->entityType;
    }

    public function setEntityType(string $entityType): self
    {
        $this->entityType = $entityType;

        return $this;
    }

    public function getEntityId(): ?string
    {
        return $this->entityId;
    }

    public function setEntityId(int $entityId): self
    {
        $this->entityId = $entityId;

        return $this;
    }

    public function setType(AttachmentType $attachmentType): self
    {
        $this->attachmentType = $attachmentType;

        return $this;
    }

    public function getType(): ?AttachmentType
    {
        return $this->attachmentType;
    }

    public function toArray(): array
    {
        return [
            'title'          => $this->getTitle(),
            'url'            => $this->uploadedFile['uri'],
            'size'           => $this->uploadedFile['size'] ?? 0,
            'duration'       => $this->uploadedFile['duration'],
            'stream_service' => $this->uploadedFile['stream_service'],
            'stream_id'      => $this->uploadedFile['stream_id'],
            'type'           => $this->getType()                     ?? AttachmentType::getTypeByName(strtoupper($this->uploadedFile['type'])),
            'created_by'     => $this->uploadedFile['user_id'] ?? $this->userId,
            'payload'        => json_encode($this->uploadedFile['payload'] ?? []),
        ];
    }
}
