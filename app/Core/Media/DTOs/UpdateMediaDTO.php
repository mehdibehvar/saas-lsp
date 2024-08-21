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

class UpdateMediaDTO
{
    public function __construct(
        private string $uuid,
        private ?string $title = null,
        private ?MediaStatusEnum $status = null,
        private ?string $keyName = null
    ) {
        if (null === $status) {
            $this->status = MediaStatusEnum::from(MediaStatusEnum::ACTIVE->value);
        }
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getStatus(): MediaStatusEnum
    {
        return $this->status;
    }

    public function getKeyName(): ?string
    {
        return $this->keyName;
    }
}
