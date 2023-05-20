<?php

namespace App\Modules\CMS\Enums;

enum HookStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Published = 'published';
    case Archived = 'archived';

    public function toPersian(): string
    {
        return match ($this) {
            HookStatus::Draft => 'پیش نویس',
            HookStatus::Pending => 'منتظر تایید',
            HookStatus::Published => 'منتشر شده',
            HookStatus::Archived => 'بایگانی شده',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (HookStatus::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
