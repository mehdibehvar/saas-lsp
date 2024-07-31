<?php

namespace App\Core\Media\Events;

use App\Core\BPMS\Entities\Task;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\User\Entities\User;

class MediaUploadedEvent extends BaseBusinessEvent
{
    public function __construct(
        public MediaEntityContract $media
    ) {
    }

    public static function toPersian(): string
    {
        return 'آپلود فایل';
    }

    public static function entityVarName(): string
    {
        return 'media';
    }
}
