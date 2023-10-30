<?php

namespace App\Modules\Shop\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum OrderPaymentStatus: int
{
    use EnumHasPersianListTrait;

    case Failed = 0;
    case Pending = 1;
    case Succeeded = 2;

    public function toPersian()
    {
        return match ($this) {
            self::Failed => 'ناموفق',
            self::Pending => 'انتظار',
            self::Succeeded => 'موفق',
        };
    }

    public function toEnglish()
    {
        return match ($this) {
            self::Failed => 'failed',
            self::Pending => 'pending',
            self::Succeeded => 'succeeded',
        };
    }

    public function toClass(): string
    {
        return match ($this) {
            self::Failed => 'text-danger',
            self::Pending => 'text-secondary',
            self::Succeeded => 'text-success',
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
