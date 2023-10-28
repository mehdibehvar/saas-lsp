<?php

namespace App\Modules\SalesFlow\Utilities;

use Jenssegers\Agent\Agent;

class RequestUserAgent
{
    public static function isMobile(): bool
    {
        $agent = new Agent();
        if ($agent->isMobile() || $agent->isTablet()) {
            return true;
        }

        return false;
    }
}
