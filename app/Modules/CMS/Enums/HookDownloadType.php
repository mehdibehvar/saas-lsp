<?php

namespace App\Modules\CMS\Enums;

enum HookDownloadType: string
{
    case Sendable = 'sendable';
    case Showable = 'showable';
}
