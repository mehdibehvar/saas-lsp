<?php

namespace App\Modules\Shop\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum OrderPaymentStatus: string
{
    use EnumHasPersianListTrait;

    case Failed = 'failed';
    case Pending = 'pending';
    case Succeeded = 'succeeded';

    public function toPersian()
    {
        return match ($this) {
            self::Failed => 'ناموفق',
            self::Pending => 'انتظار',
            self::Succeeded => 'موفق',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
