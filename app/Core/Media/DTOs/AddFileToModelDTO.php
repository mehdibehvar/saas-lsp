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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class AddFileToModelDTO
{
    public function __construct(
        private null|\SplFileInfo|UploadedFile $file,
        private ?Model                         $entity = null,
        private ?string                        $title = null,
        private ?string                        $keyName = null,
        private ?string                        $collectionName = null,
        private ?MediaStatusEnum               $status = null
    ) {
        if (null === $this->status) {
            $this->status = MediaStatusEnum::ACTIVE;
        }
    }

    public function getEntity(): ?Model
    {
        return $this->entity;
    }

    public function getFile(): null|\SplFileInfo|UploadedFile
    {
        return $this->file;
    }

    public function getStatus(): MediaStatusEnum
    {
        return $this->status;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getKeyName(): ?string
    {
        return $this->keyName;
    }

    public function getCollectionName(): ?string
    {
        return $this->collectionName;
    }
}
