<?php

namespace App\Core\Attachment\Enums;

enum AttachmentStatus: int
{
    //TODO : shall we need this?
    case INCOMPLETE = 1;
    case COMPLETE = 2;
}
