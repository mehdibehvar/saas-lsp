<?php

namespace App\Services\Switchers;

use App\Services\Switchers\Contracts\SwitcherService;
use App\Services\Switchers\Databases\Contracts\DatabaseSwitcherService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static DatabaseSwitcherService databases()
 */
class Switcher extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SwitcherService::class;
    }
}
