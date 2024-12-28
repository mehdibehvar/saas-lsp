<?php

namespace App\Modules\LMS\Product\Events;

use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Services\BusinessEvent\ActionCondition;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;

final class EnrolledLMSProduct extends BaseBusinessEvent
{
    public function __construct(public Product $product, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'ثبت نام در دوره آموزشی';
    }

    public static function entityVarName(): string
    {
        return 'product';
    }

    public static function actionConditions(): ConditionsContract
    {
        return parent::actionConditions()
            ->addActionCondition(
                'min_price',
                new ActionCondition(
                    label: 'حداقل قیمت',
                    inputType: 'number',
                    callback: static function (self $event, array $conditions) {
                        return $event->product->price >= $conditions['min_price'];
                    },
                )
            )
            ->addActionCondition(
                'max_price',
                new ActionCondition(
                    label: 'حداکثر قیمت',
                    inputType: 'number',
                    callback: static function (self $event, array $conditions) {
                        return $event->product->price <= $conditions['max_price'];
                    },
                )
            )
        ;
    }

    public static function customVariables(): array
    {
        return [
            '#product.title#' => static function (self $event) {
                return $event->product->title;
            },
        ];
    }
}
