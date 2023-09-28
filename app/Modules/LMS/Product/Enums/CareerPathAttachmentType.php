<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum CareerPathAttachmentType: string
{
    use EnumHasPersianListTrait;

    case Voice = 'voice';
    case Text = 'text';

    public function toPersian(): string
    {
        return match ($this) {
            self::Voice => 'صوت',
            self::Text => 'متن',
        };
    }
}
