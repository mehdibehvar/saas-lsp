<?php

namespace Modules\User\Enums;

enum FunnelStatus: string
{
    case Awarded = 'awarded';
    case Interested = 'interested';
    case Desired = 'desired';
    case Buyer = 'buyer';
}
