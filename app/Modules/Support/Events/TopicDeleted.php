<?php

declare(strict_types=1);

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

namespace App\Modules\Support\Events;

use App\Core\General\Contracts\Events\ActionConditions as ConditionsContract;
use App\Core\General\Services\BusinessEvent\FallbackAction;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;

final class TopicDeleted extends SupportEvent
{
    public function __construct(
        public Topic $topic,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'حذف تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'topic';
    }

    public static function actionConditions(): ConditionsContract
    {
        return parent::actionConditions()
            ->setFallbackAction(
                new FallbackAction(
                    label: 'در صورت حذف تاپیک واحدهای اختصاص داده شده مرتبط حذف خواهند شد.',
                    event: TopicCreated::class
                )
            )
        ;
    }
}
