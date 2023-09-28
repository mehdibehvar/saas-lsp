<?php

namespace App\Core\Bank\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum BankAccountIban: int
{
    use EnumHasPersianListTrait;

    case Iban = 0;
    case Wallet = 1;

    public function toPersian()
    {
        return match ($this) {
            self::Iban => 'حساب بانکی',
            self::Wallet => 'کیف پول',
        };
    }
}
