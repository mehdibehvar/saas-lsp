<?php

namespace Modules\BPM\Enums;

enum EventType: string
{
    case Before = 'before';
    case After = 'after';

    public function toPersian(): string
    {
        return match ($this) {
            self::Before => 'قبل',
            self::After => 'بعد',
        };
    }

    public static function list(): array
    {
        return [
            self::Before,
            self::After,
        ];
    }
}
