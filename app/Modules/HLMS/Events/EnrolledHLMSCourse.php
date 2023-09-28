<?php

namespace App\Modules\HLMS\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;

class EnrolledHLMSCourse extends BaseBusinessEvent
{
    public function __construct(public Course $course, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'ثبت نام در دوره آموزشی (HLMS)';
    }

    public static function entityVarName(): string
    {
        return 'course';
    }

    public static function conditions(): array
    {
        return [
            'min_price' => [
                'label' => 'حداقل قیمت',
                'input_type' => 'number',
                'callback' => function (self $event, array $conditions) {
                    return $event->course->price >= $conditions['min_price'];
                },
            ],
            'max_price' => [
                'label' => 'حداکثر قیمت',
                'input_type' => 'number',
                'callback' => function (self $event, array $conditions) {
                    return $event->course->price <= $conditions['max_price'];
                },
            ],
        ];
    }
}
