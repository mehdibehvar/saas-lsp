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

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Foundation\Events\Dispatchable;

class ExamResultEvent extends BaseBusinessEvent
{
    use Dispatchable;

    public function __construct(
        public Enrollment $enrollment,
        public User $user,
    ) {
    }

    public static function toPersian(): string
    {
        return 'پس از نتیجه آزمون';
    }

    public static function entityVarName(): string
    {
        return 'enrollment';
    }

    public static function conditions(): array
    {
        return [
            'is_send_email' => [
                'label'      => 'پس از ثبت نام یک کاربر ایمیل ارسال شود؟',
                'input_type' => 'select',
                'choices'    => [
                    'false' => 'خیر',
                    'true'  => 'بله',
                ],
                'callback' => static function (self $event, array $conditions) {
                    return true === $conditions['is_email_send'];
                },
            ],
            'is_send_sms' => [
                'label'      => 'پس از ثبت نام یک کاربر پیامک ارسال شود؟',
                'input_type' => 'select',
                'choices'    => [
                    'false' => 'خیر',
                    'true'  => 'بله',
                ],
                'callback' => static function (self $event, array $conditions) {
                    return true === $conditions['is_send_sms'];
                },
            ],
        ];
    }
}
