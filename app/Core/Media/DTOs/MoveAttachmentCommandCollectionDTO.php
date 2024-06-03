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

use Illuminate\Support\Collection;

class MoveAttachmentCommandCollectionDTO
{
    private Collection $moveAttachmentCommandDTOs;

    public function __construct(
        MoveAttachmentCommandDTO ...$moveAttachmentCommandDTOs
    ) {
        $this->moveAttachmentCommandDTOs = collect($moveAttachmentCommandDTOs);
    }

    public function getMoveAttachmentCommandDTOs(): Collection
    {
        return $this->moveAttachmentCommandDTOs;
    }

    public function toArray(): array
    {
        return $this->moveAttachmentCommandDTOs->map(function ($moveAttachmentCommandDTO) {
            return $moveAttachmentCommandDTO->toArray();
        })->toArray();
    }

    public function toCollection(): Collection
    {
        return $this->moveAttachmentCommandDTOs->map(function ($moveAttachmentCommandDTO) {
            return $moveAttachmentCommandDTO->toCollection();
        });
    }
}
