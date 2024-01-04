<?php

namespace App\Modules\CMS\Events\HookDownloads;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Events\Hooks\HookCustomVariables;

class HookDownloadCreated extends BaseBusinessEvent
{
    use HookCustomVariables;


    public function __construct(public Hook $hook, public HookDownload $hookDownload)
    {
    }

    public static function toPersian(): string
    {
        return 'ایجاد دانلود هوک جدید';
    }

    public static function entityVarName(): string
    {
        return 'hookDownload';
    }
}
