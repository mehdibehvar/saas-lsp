<?php

namespace App\Modules\Accounting\Enums;

enum DocumentType: string
{
    case General = 'general';
    case Sale = 'sale';

    public function isGeneral()
    {
        return self::General == $this;
    }

    public function isSale()
    {
        return self::Sale == $this;
    }

    public function toPersian()
    {
        return match ($this) {
            self::General => 'عمومی',
            self::Sale => 'فروش',
        };
    }
}
