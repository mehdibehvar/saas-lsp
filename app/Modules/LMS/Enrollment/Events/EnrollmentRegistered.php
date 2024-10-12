<?php

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Utilities\UrlParser;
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

    public static function conditions(): array
    {
        return [
             "is_send_email" => [
                 'label' => 'پس از ثبت نام یک کاربر ایمیل ارسال شود؟',
                 'input_type' => 'select',
                 'choices' => [
                     'false' => 'خیر',
                     'true' => 'بله',
                 ],
                 'callback' => static function (self $event, array $conditions) {
                     return $conditions['is_email_send'] == true ;
                 }
             ],
            "is_send_sms" => [
                'label' => 'پس از ثبت نام یک کاربر پیامک ارسال شود؟',
                'input_type' => 'select',
                'choices' => [
                    'false' => 'خیر',
                    'true' => 'بله',
                ],
                'callback' => static function (self $event, array $conditions) {
                    return $conditions['is_send_sms'] == true ;
                }
            ],
        ];
    }

    public static function customVariables(): array
    {
        return [
            'user.display_name' => function (self $event) {
                return $event->user->display_name;
            },
            'enrollment.ip' => function () {
                return request()->ip();
            },
            'enrollment.is_gift' => function (self $event) {
                return $event->isGift ? 'بله' : 'خیر';
            },
            'course.title' => function (self $event) {
                return $event->enrollment->entity->title;
            },
            'course.url' => function (self $event) {
                return UrlParser::parse($event->enrollment->entity, route('course.show', $event->enrollment->entity->id ));
            }
        ];
    }
}
