<?php

namespace App\Core\BPMS\Enums;

enum FollowupType: string
{
    case Followup = 'followup';
    case Refer = 'refer';
    case UserAction = 'user_action';
    case OwnerAction = 'owner_action';
    case AutoAction = 'auto_action';
}
