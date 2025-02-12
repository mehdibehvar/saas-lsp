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

use App\Core\Media\Enums\MediaStatusEnum;
use Illuminate\Http\UploadedFile;

class StoreMediaDTO
{
    public function __construct(
        private readonly int $entityId,
        private readonly string $entityType,
        private readonly \SplFileInfo|UploadedFile $file,
        private readonly ?string $collectionName = null,
        private readonly ?string $title = null,
        private readonly ?string $keyName = null,
        private ?MediaStatusEnum $status = null,
        private readonly bool $clearMedia = true,
        private readonly bool $uploadStream = false,
        private readonly ?string $mediaCustomRule = null
    ) {
        if (null === $this->status) {
            $this->status = MediaStatusEnum::ACTIVE;
        }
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

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getKeyName(): ?string
    {
        return $this->keyName;
    }

    public function getStatus(): ?MediaStatusEnum
    {
        return $this->status;
    }

    public function getClearMedia(): bool
    {
        return $this->clearMedia;
    }

    public function getFile(): \SplFileInfo|UploadedFile
    {
        return $this->file;
    }

    public function getUploadStream(): bool
    {
        return $this->uploadStream;
    }

    public function getRequestedCustomRule(): ?string
    {
        return $this->mediaCustomRule;
    }
}
