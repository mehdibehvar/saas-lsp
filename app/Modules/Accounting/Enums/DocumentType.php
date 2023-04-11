<?php

namespace App\Modules\Accounting\Enums;

enum DocumentType: string
{
    case General = 'general';
    case Sale = 'sale';
    case TeacherShare = 'teacher_share';
    case AffiliateShare = 'affiliate_share';

    public function is($type)
    {
        return $type == $this;
    }

    public function toPersian()
    {
        return match ($this) {
            self::General => 'عمومی',
            self::Sale => 'فروش',
            self::TeacherShare => 'سهم مدرس',
            self::AffiliateShare => 'سهم نماینده فروش',
        };
    }
}
