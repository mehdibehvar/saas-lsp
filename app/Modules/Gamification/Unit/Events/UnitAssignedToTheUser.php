<?php

namespace App\Modules\Gamification\Unit\Events;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Entities\UserUnit;

class UnitAssignedToTheUser implements BusinessEvent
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
        return 'unit';
    }

    public static function gamificationConditions(): array
    {
        return [
            'unit_id' => [
                'label' => 'واحد مورد نظر',
                'input_type' => 'select',
                'choices' => Unit::query()->pluck('name_fa', 'id')->toArray(),
                'callback' => function (self $event, array $condition) {
                    return $condition['unit_id'] == $event->userUnit->unit_id;
                },
            ],
            'count_unit' => [
                'label' => 'حداقل تعداد واحد کسب شده',
                'input_type' => 'number',
                'callback' => function(self $event, array $condition) {
                    return Unit::getSumEarnUnits($event->user, $event->userUnit->unit_id) >= $condition['count_unit'];
                }
            ]
        ];
    }

    public static function notificationConditions(): array
    {
        return [];
    }
}
