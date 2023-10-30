<?php

namespace App\Modules\LMS\Product\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;

class ProductCreated extends BaseBusinessEvent
{
    public function __construct(public Product $product, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'ایجاد محصول آموزشی جدید';
    }

    public static function entityVarName(): string
    {
        return 'product';
    }
}
