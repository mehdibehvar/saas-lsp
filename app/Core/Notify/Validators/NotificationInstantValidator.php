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

use App\Core\General\Contracts\EntityValidator;
use App\Core\Notify\Enums\NotificationChannel;
use Illuminate\Validation\Rule;

class NotificationInstantValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['positions', 'roles', 'users'])],
            'position_id' => 'required_if:type,positions,exists:hr_positions,id',
            'user_id' => 'required_if:type,users,array',
            'user_id.*' => 'exists:users,id',
            'title' => 'required|string|max:2048',
            'channels' => 'required|array',
            'channels.*' => 'string|in:'.implode(',', array_column(NotificationChannel::cases(), 'value')),
            'content_sms' => 'nullable|string',
            'content_mail' => 'nullable|string',
            'content_app' => 'nullable|string',
            'content_telegram' => 'nullable|string',
        ];
    }
}
