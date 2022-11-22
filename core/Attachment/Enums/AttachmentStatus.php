<?php

namespace Core\Attachment\Enums;

use Core\Attachment\Casts\AttachmentStatusCast;

enum AttachmentStatus: int
{
    //TODO : shall we need this?
    case INCOMPLETE = 1;
    case COMPLETE = 2;

    public static function castUsing(array $arguments): string
    {
        return AttachmentStatusCast::class;
    }
}
