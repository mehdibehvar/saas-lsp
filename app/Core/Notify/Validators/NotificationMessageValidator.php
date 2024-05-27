<?php

declare(strict_types=1);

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

namespace App\Core\Notify\Validators;

use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class NotificationMessageValidator extends NotificationContentValidator
{
    public function rules(): array
    {
        $entityType = $this->get('entity_type');

        return array_merge(parent::rules(), [
            'entity_type' => 'nullable|string|in:' . implode(',', EntitiesMap::allTableName()),
            'entity_id' => "nullable|numeric|exists:{$entityType},id",
            'event' => 'required|exists:core_events,id',
            'user_id_column' => 'required|string|max:128',
            'is_active' => 'nullable|in:on',
        ]);
    }

    public function attributes(): array
    {
        return [
            'user_id_column' => 'ارسال به کدام کاربر',
        ];
    }
}
