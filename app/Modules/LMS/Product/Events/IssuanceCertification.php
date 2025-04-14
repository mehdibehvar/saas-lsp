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

namespace App\Modules\LMS\Product\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Certification;

class IssuanceCertification extends BaseBusinessEvent
{
    public function __construct(
        public Certification $certification,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'صدور مدرک';
    }

    public static function entityVarName(): string
    {
        return 'certification';
    }

    public static function customVariables(): array
    {
        return [
            '#user.display_name' => static function (self $event) {
                return $event->certification->enrollment->user->full_name;
            },
            '#course.title#' => static function (self $event) {
                return $event->certification->enrollment->entity->title;
            },
            '#cert.link#' => static function (self $event) {
                return client_url("cert/{$event->certification->hash_id}");
            },
        ];
    }

    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->put(
                'lms_certifications.lms_enrollments.users.id',
                new TargetUserItem(
                    'کاربر دریافت کننده مدرک',
                    static function (self $event) {
                        return $event->certification->enrollment->user;
                    }
                ),
            )
            ;
    }
}
