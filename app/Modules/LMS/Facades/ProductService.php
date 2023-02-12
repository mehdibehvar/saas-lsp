<?php

namespace App\Modules\LMS\Facades;

use Illuminate\Support\Facades\Facade;

class ProductService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'productService';
    }
}
