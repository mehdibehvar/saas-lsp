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
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\RequiredIf;

class TestNotificationInstantValidator extends NotificationInstantValidator
{
    public function rules(): array
    {
        $rules = parent::rules();
        unset(
            $rules['send_to_batches'],
            $rules['send_to_user_ids'],
            $rules['timing_type'],
            $rules['send_at_date'],
            $rules['send_at_hour'],
            $rules['bundle_size'],
            $rules['bundle_delay']
        );

        return array_merge($rules, [
            'mobile' => [
                Rule::requiredIf(fn () => empty($this->get('email'))),
                'mobile'
            ],
            'email' => [
                Rule::requiredIf(fn () => empty($this->get('mobile'))),
                'email'
            ]
        ]);
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'mobile.required' => 'ایمیل یا شماره تماس را وارد کنید',
            'email.required' => 'ایمیل یا شماره تماس را وارد کنید',
        ]);
    }
}
