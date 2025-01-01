<?php

namespace App\Modules\HLMS\Events;

use App\Core\General\Services\BusinessEvent\TargetUserItem;
use Illuminate\Support\Collection;

trait CourseAvailableUser
{
    public static function targetUsers(): Collection
    {
        return parent::targetUsers()
            ->put(
                'hlms_courses.created_by',
                new TargetUserItem(
                    'ایجاد کننده دوره',
                    static function (self $event) {
                        return $event->course->creator;
                    }
                )
            )
        ;
    }
}
