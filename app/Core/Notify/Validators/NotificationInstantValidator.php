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
use App\Core\Notify\Services\InstantNotify\TimingType;

class NotificationInstantValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            // Message content
            'title'      => 'required|string|max:2048',
            'channels'   => 'required|array',
            'channels.*' => [
                'string',
                'in:' . implode(',', array_column(NotificationChannel::cases(), 'value')),
            ],
            'content_sms'      => 'nullable|string',
            'content_mail'     => 'nullable|string',
            'content_app'      => 'nullable|string',
            'content_telegram' => 'nullable|string',

            // Send to
            'send_to_type'       => 'required|in:batches,users',
            'send_to_batches'    => 'required_if:send_to_type,batches|array',
            'send_to_batches.*'  => 'string',
            'send_to_user_ids'   => 'required_if:send_to_type,users|array',
            'send_to_user_ids.*' => 'exists:users,id',

            // Except
            'except_type'       => 'required|in:batches,users',
            'except_batches'    => 'nullable|array',
            'except_batches.*'  => 'string',
            'except_user_ids'   => 'nullable|array',
            'except_user_ids.*' => 'exists:users,id',

            // Timing
            'timing_type' => [
                'required',
                'string',
                'in:' . implode(',', array_column(TimingType::cases(), 'value')),
            ],
            'send_at_date' => 'required_if:timing_type,' . TimingType::SpecialDate->value . '|date',
            'send_at_hour' => 'required_if:timing_type,' . TimingType::SpecialDate->value . '|string',
            'bundle_size'  => 'required|numeric',
            'bundle_delay' => 'required|numeric',

            'with_duplicate_users' => 'nullable|in:on',
        ];
    }

    public function hasCustomError(): bool
    {
        $sendToBatches = $this->get('send_to_batches');
        $exceptBatches = $this->get('except_batches');
        if ('batches' === $this->get('send_to_type') && null !== $exceptBatches) {
            foreach ($sendToBatches as $batch) {
                if (\in_array($batch, $exceptBatches, true)) {
                    $this->setError(
                        'دسته انتخاب شده نمی تواند هم به عنوان استثنا و هم به عنوان ارسال به انتخاب شود. '
                    );

                    return true;
                }
            }
        }

        $sendToUserIds = $this->get('send_to_user_ids');
        $exceptUserIds = $this->get('except_user_ids');
        if ('users' === $this->get('send_to_type') && null !== $exceptUserIds) {
            foreach ($sendToUserIds as $userId) {
                if (\in_array($userId, $exceptUserIds, true)) {
                    $this->setError(
                        "کاربر انتخاب شده با شناسه {$userId}" .
                        ' نمی تواند هم به عنوان استثنا و هم به عنوان ارسال به انتخاب شود. '
                    );

                    return true;
                }
            }
        }

        return false;
    }
}
