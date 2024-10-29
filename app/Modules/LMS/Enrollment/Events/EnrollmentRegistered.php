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

class EnrollmentRegistered extends BaseBusinessEvent
{
    public function __construct(
        public Enrollment $enrollment,
        public User       $user,
        public ?string    $ip = null,
        public bool       $isGift = false,
    ) {
    }

    public static function toPersian(): string
    {
        return 'ثبت نامی جدید';
    }

    public static function entityVarName(): string
    {
        return 'enrollment';
    }

    public static function customVariables(): array
    {
        return [
            'user.display_name' => static function (self $event) {
                return $event->user->display_name;
            },
            'enrollment.ip' => static function () {
                return request()->ip();
            },
            'enrollment.is_gift' => static function (self $event) {
                return $event->isGift ? 'بله' : 'خیر';
            },
            'course.title' => static function (self $event) {
                return $event->enrollment->entity->title;
            },
        ];
    }
}
