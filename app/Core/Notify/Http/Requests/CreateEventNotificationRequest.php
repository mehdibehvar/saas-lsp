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

namespace App\Core\Notify\Http\Requests;

use App\Core\Notify\Utilities\NotificationContentRules;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Http\Requests\BaseRequest;

class CreateEventNotificationRequest extends BaseRequest
{
    public function rules(): array
    {
        $entityType = $this->get('entity_type');

        return array_merge(
            NotificationContentRules::rules($this->get('channels', [])),
            [
                'entity_type'    => 'nullable|string|in:' . implode(',', EntitiesMap::allTableName()),
                'entity_id'      => "nullable|numeric|exists:{$entityType},id",
                'event'          => 'required|exists:core_events,id',
                'user_id_column' => 'required|string|max:128',
                'is_active'      => 'nullable|in:on',
            ]
        );
    }

    public function attributes(): array
    {
        return array_merge(
            [
                'user_id_column' => 'ارسال به کدام کاربر',
            ],
            NotificationContentRules::attributes(),
        );
    }
}
