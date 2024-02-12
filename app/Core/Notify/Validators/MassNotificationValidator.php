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
use App\Core\Notify\Enums\Channel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\TimingType;
use Illuminate\Validation\Rule;

class MassNotificationValidator extends EntityValidator
{
    public function rules(): array
    {
        $channels = $this->get('channels');

        return [
            // Message content
            'title'      => 'required|string|max:2048',
            'channels'   => 'required|array',
            'channels.*' => [
                'string',
                'in:' . implode(',', array_column(Channel::cases(), 'value')),
            ],
            'content_sms' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::SMS->value, $channels)),
                'nullable',
                'string'
            ],
            'payload.mail_title' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::MAIL->value, $channels)),
                'nullable',
                'string'
            ],
            'payload.mail_theme' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::MAIL->value, $channels)),
                'nullable',
                'string'
            ],
            'content_mail' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::MAIL->value, $channels)),
                'nullable',
                'string'
            ],
            'content_app' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::APP->value, $channels)),
                'nullable',
                'string'
            ],
            'content_telegram' => [
                Rule::requiredIf(fn () => in_array(NotificationChannel::TELEGRAM->value, $channels)),
                'nullable',
                'string'
            ],

            // Send to
            'send_to_batches'    => [
                Rule::requiredIf(fn () => empty($this->get('send_to_user_ids'))),
                'nullable',
                'array',
            ],
            'send_to_batches.*'  => 'string',
            'send_to_user_ids'   => [
                Rule::requiredIf(fn () => empty($this->get('send_to_batches'))),
                'nullable',
                'array',
            ],
            'send_to_user_ids.*' => 'exists:users,id',

            // Except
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
            'send_at_date' => 'required_if:timing_type,' . TimingType::SpecialDate->value . '|nullable|date',
            'send_at_hour' => 'required_if:timing_type,' . TimingType::SpecialDate->value . '|nullable|string',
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

    public function attributes(): array
    {
        return [
            'timing_type' => 'نوع زمان بندی',
            'send_at_date' => 'تاریخ ارسال',
            'send_at_hour' => 'ساعت ارسال',
            'bundle_size' => 'اندازه بسته',
            'bundle_delay' => 'تاخیر',
        ];
    }

    public function messages(): array
    {
        return [
            'send_to_batches.required'  => 'مشخص کنید اطلاعیه به چه کسانی ارسال شود.',
            'send_to_user_ids.required' => 'مشخص کنید اطلاعیه به چه کسانی ارسال شود.',
        ];
    }
}
