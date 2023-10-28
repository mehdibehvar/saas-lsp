<?php

namespace App\Modules\Survey\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Survey\Entities\Survey;

class SurveyCompleted extends BaseBusinessEvent
{
    public function __construct(public Survey $survey, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'تکمیل پرسشنامه';
    }

    public static function entityVarName(): string
    {
        return 'survey';
    }

    public static function conditions(): array
    {
        return [

        ];
    }

    public static function customVariables(): array
    {
        return [];
    }
}
