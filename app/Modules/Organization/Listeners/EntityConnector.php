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

namespace App\Modules\Organization\Listeners;

use App\Modules\Organization\Entities\OrganizationResource;
use App\Modules\Organization\Events\EntityStored;

class EntityConnector
{
    public function handle(EntityStored $event): void
    {
        if (null === $event->organizationId) {
            return;
        }

        OrganizationResource::query()
            ->updateOrCreate([
                'organization_id' => $event->organizationId,
                'entity_type'     => $event->entity->getMorphClass(),
                'entity_id'       => $event->entity->id,
            ])
        ;
    }
}
