<?php

namespace App\Services\Switchers;

use App\Services\Switchers\Contracts\SwitcherService;
use App\Services\Switchers\Databases\Contracts\DatabaseSwitcherService;

class SwitcherManager implements SwitcherService
{
    public function databases(): DatabaseSwitcherService
    {
        return resolve(DatabaseSwitcherService::class);
    }
}
