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

namespace App\Core\Notify\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Notify\Enums\NotificationChannel;

class NotificationInstantValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type'             => 'required|in:positions,users,entities',
            'position_ids'     => 'required_if:type,positions|array',
            'position_ids.*'   => 'exists:hr_positions,id',
            'user_ids'         => 'required_if:type,users|array',
            'user_ids.*'       => 'exists:users,id',
            'title'            => 'required|string|max:2048',
            'channels'         => 'required|array',
            'channels.*'       => [
                'string',
                'in:' . implode(',', array_column(NotificationChannel::cases(), 'value')),
            ],
            'content_sms'      => 'nullable|string',
            'content_mail'     => 'nullable|string',
            'content_app'      => 'nullable|string',
            'content_telegram' => 'nullable|string',
            'entity_type'      => 'required_if:type,entities|in:lms_products,shop_products,hlms_products',
            'ids'              => 'required_if:type,entities|array',
            'ids.*'            => 'numeric',
        ];
    }
}
