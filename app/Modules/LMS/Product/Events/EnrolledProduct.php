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
use App\Core\General\Services\BusinessEvent\ActionCondition;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;

class EnrolledProduct extends BaseBusinessEvent
{
    public function __construct(
        public Enrollment $product,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'خرید محصول';
    }

    public static function entityVarName(): string
    {
        return 'product';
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
                        return $event->product->price >= $conditions['min_price'];
                    },
                )
            )
            ->put(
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
        return array_merge(
            parent::customVariables(),
            [
                '#product.title#' => static function (self $event) {
                    return $event->product->title;
                },
            ]
        );
    }
}
