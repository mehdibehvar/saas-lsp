<?php

namespace App\Modules\HLMS\Enums;

enum CourseStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Archive = 'archive';

    public function toPersian()
    {
        return match ($this) {
            self::Draft => 'پیش نویس',
            self::Active => 'منتشر شده',
            self::Archive => 'آرشیو',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::Draft => 'text-warning',
            self::Active => 'text-success',
            self::Archive => 'text-secondary',
        };
    }

    public function isDraft()
    {
        return $this == self::Draft;
    }

    public function isActive()
    {
        return $this == self::Active;
    }

    public function isArchive()
    {
        return $this == self::Archive;
    }
}
