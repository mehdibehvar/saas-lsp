<?php

namespace App\Core\Switcher\Services;

use App\Core\Switcher\Services\Contracts\SwitcherService;
use App\Core\Switcher\Services\Databases\Contracts\DatabaseSwitcherService;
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
