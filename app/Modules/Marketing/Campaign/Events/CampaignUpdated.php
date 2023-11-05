<?php

namespace App\Modules\Marketing\Campaign\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\Marketing\Campaign\Entities\Campaign;

class CampaignUpdated extends BaseBusinessEvent
{
    public function __construct(public Campaign $campaign, public Campaign $beforeUpdate, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'بروزرسانی کمپین';
    }

    public static function entityVarName(): string
    {
        return 'campaign';
    }
}
