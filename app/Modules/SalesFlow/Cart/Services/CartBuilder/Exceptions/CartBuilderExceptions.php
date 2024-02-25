<?php

namespace App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class CartBuilderExceptions extends BusinessException
{
    public static function policyException(string $message)
    {
        return new self($message);
    }
}
