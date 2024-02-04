<?php

namespace App\Core\CustomStatus\Enums;

enum CustomStatusPosition: string
{
    case Start = 'start';
    case Middle = 'middle';
    case Success = 'success';
    case Failed = 'failed';

    public function toPersian()
    {
        return match ($this) {
            self::Start => 'آغازین',
            self::Middle => 'میانی',
            self::Success => 'پایانی موفق',
            self::Failed => 'پایانی ناموفق',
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

    public function getJSActionClass(): string
    {
        return match ($this) {
            self::Start, self::Middle => '',
            self::Success => 'hidden-followup-date',
            self::Failed => 'replace-followup-date',
        };
    }
}
