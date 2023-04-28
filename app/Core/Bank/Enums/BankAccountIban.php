<?php

namespace App\Core\Bank\Enums;

enum BankAccountIban: int
{
    case Iban = 0;
    case Wallet = 1;
}
