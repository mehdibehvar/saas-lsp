<?php

namespace App\Core\Switcher\Services;

use App\Core\Switcher\Services\Contracts\SwitcherService;
use App\Core\Switcher\Services\Databases\Contracts\DatabaseSwitcherService;

class SwitcherManager implements SwitcherService
{
    public function databases(): DatabaseSwitcherService
    {
        return resolve(DatabaseSwitcherService::class);
    }
}
