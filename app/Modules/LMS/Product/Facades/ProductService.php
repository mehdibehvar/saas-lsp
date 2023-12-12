<?php

namespace App\Modules\LMS\Product\Facades;

use App\Modules\LMS\Product\Services\ProductRichCollector;
use Illuminate\Support\Facades\Facade;

/**
 * @see ProductRichCollector
 */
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
