<?php

namespace App\Core\Comment\Enums;

enum CommentStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Spam = 'spam';
    case Trash = 'trash';

    public function toPersian(): string
    {
        return match ($this) {
            CommentStatus::Pending => 'منتظر تایید',
            CommentStatus::Approved => 'تایید شده',
            CommentStatus::Spam => 'اسپم',
            CommentStatus::Trash => 'حذف شده',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (CommentStatus::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
