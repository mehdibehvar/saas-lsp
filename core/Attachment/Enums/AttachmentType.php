<?php

namespace Core\Attachment\Enums;


enum AttachmentType: int
{
    case MAIN_VIDEO = 1;
    case VOICE = 2;
    case ATTACHMENT = 3;
    case ANSWER = 4;
}
