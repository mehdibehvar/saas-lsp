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

namespace App\Core\Media\Listeners;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Events\EntityStored;
use App\Core\Media\Services\Contracts\MediaService;

class AssignMediaToModel
{
    public function __construct(
        private MediaService $mediaService
    ) {
    }

    public function handle(EntityStored $event): void
    {
        if (empty($event->uniqueId)) {
            return;
        }

        $this->mediaService->assignToModel(
            new AssignMediaToModelDTO(
                uniqueId: $event->uniqueId,
                entityId: $event->entity->id,
                entityType: $event->entity->getMorphClass(),
            )
        );
    }
}
