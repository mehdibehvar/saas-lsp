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

namespace App\Core\Notify\Http\Transformers;

use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Transformers\BaseTransformer;

class EventTransformer extends BaseTransformer
{
    protected array $additionalFields = [
        'events',
        'columns',
        'conditions',
        'customVariableKeys',
    ];

    public function transform($event): array
    {
        return [
            'event'              => $event,
            'columns'            => $event->payload['columns'] ?? [],
            'conditions'         => BusinessEventUtil::getConditions($event),
            'customVariableKeys' => BusinessEventUtil::getCustomVariableKeys($event),
        ];
    }
}
