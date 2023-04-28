<?php

namespace App\Core\Bank\Enums;

enum BankAccountStatus: int
{
    case Draft = 0;
    case Verified = 1;
    case Banned = 2;
}
