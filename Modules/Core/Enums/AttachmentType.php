<?php

namespace Modules\Core\Enums;

// TODO: Find App\Modules\Product\Casts\AttachmentTypeCast class.

enum AttachmentType: int
{
    case MAIN_VIDEO = 1;

    case VOICE = 2;

    case ATTACHMENT = 3;

    case ANSWER = 4;

/*    public static function castUsing(array $arguments): string
    {
        return AttachmentTypeCast::class;
    }*/

}
