<?php

namespace App\Services\Switchers\Contracts;

use App\Services\Switchers\Databases\Contracts\DatabaseSwitcherService;

interface SwitcherService
{
    public function databases(): DatabaseSwitcherService;
}
