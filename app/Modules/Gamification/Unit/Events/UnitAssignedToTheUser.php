<?php

namespace App\Modules\Gamification\Unit\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\General\Services\BusinessEvent\ActionCondition;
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

    public static function actionConditions(): ConditionsContract
    {
        return parent::actionConditions()
            ->addActionCondition(
                'unit_id',
                new ActionCondition(
                    label: 'واحد مورد نظر',
                    inputType: 'select',
                    callback: static function (self $event, array $conditions) {
                        return $conditions['unit_id'] == $event->userUnit->unit_id;
                    },
                    choices: Unit::query()
                               ->pluck('name_fa', 'id')
                               ->toArray()
                )
            )
            ->addActionCondition(
                'count_unit',
                new ActionCondition(
                    label: 'حداقل تعداد واحد کسب شده',
                    inputType: 'number',
                    callback: static function(self $event, array $conditions) {
                        $sum = Unit::getSumEarnUnits($event->user, $event->userUnit->unit_id);

                        return $sum >= $conditions['count_unit'];
                    },
                )
            )
        ;
    }
}
