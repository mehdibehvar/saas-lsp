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

namespace App\Core\Quiz\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\User\Entities\User;

class AnswersheetCorrected extends BaseBusinessEvent
{
    public function __construct(
        public Answersheet $answersheet,
        public User $user,
    ) {
    }

    public static function toPersian(): string
    {
        return 'پس از نتیجه آزمون';
    }

    public static function entityVarName(): string
    {
        return 'answersheet';
    }

    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#answersheet.score#' => static function (self $event) {
                    return $event->answersheet->point;
                },
                '#answersheet.status#' => static function (self $event) {
                    return $event->answersheet->status->toPersian();
                },
                '#course.title#' => static function (self $event) {
                    return $event->answersheet->quiz->productItem->title;
                },
            ]
        );
    }

    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->put(
                'quiz_answersheets.corrected_by',
                new TargetUserItem(
                    'تصحیح کننده',
                    static function (self $event) {
                        return $event->corrector;
                    }
                ),
            )
        ;
    }
}
