<?php

namespace App\Core\User\Facades;

use Illuminate\Support\Facades\Facade;

class AccessService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'accessService';
    }
}
