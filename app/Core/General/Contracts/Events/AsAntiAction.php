<?php

namespace App\Core\General\Contracts\Events;

use App\Core\General\Services\BusinessEvent\AntiAction;

interface AsAntiAction
{
    public static function getAntiAction(): AntiAction;
}
