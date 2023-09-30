<?php

namespace App\Modules\Calendar\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum OccasionType: string
{
    use EnumHasPersianListTrait;

    case Birthday = 'birthday';
    case Marriage = 'marriage';
    case Friendship = 'friendship';
    case Death = 'death';

    public function toPersian()
    {
        return match ($this) {
            self::Birthday => 'روز تولد',
            self::Marriage => 'سالگرد ازدواج',
            self::Friendship => 'سالگرد دوستی',
            self::Death => 'سالگرد فوت',
        };
    }

    public static function persianListWithLabelValues(): array
    {
        $persianList = [];
        foreach (self::cases() as $case) {
            $persianList[] = [
                'value' => $case->value,
                'label' => $case->toPersian()
            ];
        }

        return $persianList;
    }
}
