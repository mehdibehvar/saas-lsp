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

namespace App\Core\Platform\Event\Http\Transformers;

use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventVariableUtility;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read \App\Core\Platform\Event\Entities\Event $resource
 */
class EventTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'event'              => $this->resource,
            'targetUsers'        => TargetUsers::getEventTargetUsers($this->resource),
            'conditions'         => ActionConditions::getEventConditions($this->resource),
            'customVariableKeys' => EventVariableUtility::getVariableKeys($this->resource),
        ];
    }
}
