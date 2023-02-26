<?php

namespace App\Modules\CMS\Enums;

enum PostStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Verified = 'verified';
    case Published = 'published';
    case Archived = 'archived';
    case Trash = 'trash';

    public function toPersian(): string
    {
        return match ($this) {
            PostStatus::Draft => 'پیش نویس',
            PostStatus::Pending => 'منتظر تایید',
            PostStatus::Verified => 'تایید شده',
            PostStatus::Published => 'منتشر شده',
            PostStatus::Archived => 'بایگانی شده',
            PostStatus::Trash => 'حذف شده',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (PostStatus::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
