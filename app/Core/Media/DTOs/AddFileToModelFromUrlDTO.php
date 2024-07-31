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

class AddFileToModelFromUrlDTO
{
    public function __construct(
        private readonly string  $url,
        private readonly ?string $title = null,
        private readonly ?int    $userId = null,
        private readonly ?string $collectionName = null,
        private readonly string  $status = 'active',
        private readonly ?string $streamId = null,
        private readonly ?string $streamService = null,
    ) {
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getCollectionName(): ?string
    {
        return $this->collectionName;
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
}
