<?php

declare(strict_types=1);

namespace App\Modules\Messenger\Message\Enums;
enum MessageType: int
{
    case Text = 0;
    case Voice = 1;
    case Video = 2;
    case Image = 3;
    case Question = 4;
    case File = 5;
}
