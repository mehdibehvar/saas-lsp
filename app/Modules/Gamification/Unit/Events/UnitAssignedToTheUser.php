<?php

namespace App\Modules\Gamification\Unit\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Entities\UserUnit;

class UnitAssignedToTheUser extends BaseBusinessEvent
{
    public function __construct(public UserUnit $userUnit, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'اختصاص واحد به کاربر';
    }

    public static function entityVarName(): string
    {
        return 'userUnit';
    }

    public static function conditions(): array
    {
        return [
            'unit_id' => [
                'label' => 'واحد مورد نظر',
                'input_type' => 'select',
                'choices' => Unit::query()->pluck('name_fa', 'id')->toArray(),
                'callback' => function (self $event, array $conditions) {
                    return $conditions['unit_id'] == $event->userUnit->unit_id;
                },
            ],
            'count_unit' => [
                'label' => 'حداقل تعداد واحد کسب شده',
                'input_type' => 'number',
                'callback' => function(self $event, array $conditions) {
                    return Unit::getSumEarnUnits($event->user, $event->userUnit->unit_id) >= $conditions['count_unit'];
                }
            ]
        ];
    }
}
