<?php

namespace Core\Attachment\Casts;

use App\Core\EnumCast;
use Core\Attachment\Enums\AttachmentStatus;

class AttachmentStatusCast extends EnumCast
{
    protected function get_enum_class(): string
    {
        return AttachmentStatus::class;
    }
}
