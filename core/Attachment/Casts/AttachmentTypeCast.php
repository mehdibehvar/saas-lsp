<?php

namespace Core\Attachment\Casts;

use App\Core\EnumCast;
use Core\Attachment\Enums\AttachmentType;

class AttachmentTypeCast extends EnumCast
{
    protected function get_enum_class(): string
    {
        return AttachmentType::class;
    }
}
