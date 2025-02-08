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
use App\Http\Requests\BaseRequest;

class BulkEventNotifyConfigRequest extends BaseRequest
{
    public function rules(): array
    {
        $names = $this->get('event_notification_names');
        $rules = [];
        foreach ($names as $name) {
            $channels = $this->get('notifications')[$name]['channels'] ?? [];
            $rules    = array_merge(
                $rules,
                array_merge(
                    NotificationContentRules::rules(
                        $channels,
                        "notifications.{$name}.",
                        'nullable|array'
                    ),
                    [
                        "notifications.{$name}.event"          => 'required|exists:core_events,id',
                        "notifications.{$name}.user_id_column" => 'required|string|max:128',
                    ]
                )
            );
        }

        return $rules;
    }

    public function attributes(): array
    {
        $names      = $this->get('event_notification_names');
        $attributes = [];
        foreach ($names as $name) {
            $attributes = array_merge(
                $attributes,
                NotificationContentRules::attributes("notifications.{$name}.")
            );
        }

        return array_merge(
            [
                'user_id_column' => 'ارسال به کدام کاربر',
            ],
            $attributes
        );
    }
}
