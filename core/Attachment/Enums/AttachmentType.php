<?php

namespace Core\Attachment\Enums;

use Core\Attachment\Casts\AttachmentTypeCast;

enum AttachmentType: int
{
    case MAIN_VIDEO = 1;

    case VOICE = 2;

    case ATTACHMENT = 3;

    case ANSWER = 4;

    public static function castUsing(array $arguments): string
    {
        return AttachmentTypeCast::class;
    }

}
