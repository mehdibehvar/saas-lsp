<?php

namespace App\Modules\SalesFlow\Cart\Enums;

enum CartType: int
{
    case CART = 1;
    case PROFORMA = 2;
    case INVOICE = 3;
}
