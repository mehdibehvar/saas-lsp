<?php

namespace App\Modules\Accounting\Enums;

enum DocumentType: string
{
    case GENERAL = 'general';
    case SALE = 'sale';
    case TEACHER_SHARE = 'teacher_share';
    case AFFILIATE_SHARE = 'affiliate_share';

    public function is($type)
    {
        return $type == $this;
    }

    public function toPersian()
    {
        return match ($this) {
            self::GENERAL => 'عمومی',
            self::SALE => 'فروش',
            self::TEACHER_SHARE => 'سهم مدرس',
            self::AFFILIATE_SHARE => 'سهم نماینده فروش',
        };
    }
}
