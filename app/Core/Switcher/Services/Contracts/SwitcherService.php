<?php

namespace App\Core\Switcher\Services\Contracts;

use App\Core\Switcher\Services\Databases\Contracts\DatabaseSwitcherService;

interface SwitcherService
{
    public function databases(): DatabaseSwitcherService;
}
