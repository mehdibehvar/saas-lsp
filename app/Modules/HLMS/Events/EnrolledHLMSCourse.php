<?php

namespace App\Modules\HLMS\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Services\BusinessEvent\ActionCondition;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;

class EnrolledHLMSCourse extends BaseBusinessEvent
{
    use CourseAvailableUser;

    public function __construct(
        public Course $course,
        public User   $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'ثبت نام در دوره آموزشی (HLMS)';
    }

    public static function entityVarName(): string
    {
        return 'course';
    }

    public static function actionConditions(): ActionConditions
    {
        return parent::actionConditions()
            ->put(
                'min_price',
                new ActionCondition(
                    label: 'حداقل قیمت',
                    inputType: 'number',
                    callback: static function (self $event, array $conditions) {
                        return $event->course->price >= $conditions['min_price'];
                    },
                )
            )
            ->put(
                'min_price',
                new ActionCondition(
                    label: 'حداکثر قیمت',
                    inputType: 'number',
                    callback: static function (self $event, array $conditions) {
                        return $event->course->price <= $conditions['max_price'];
                    },
                )
            )
        ;
    }
}
