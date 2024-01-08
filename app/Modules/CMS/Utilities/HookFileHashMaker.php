<?php

namespace App\Modules\CMS\Utilities;

use App\Modules\CMS\Entities\HookDownload;
use Hashids\Hashids;

class HookFileHashMaker
{
    public static function make(HookDownload $hookDownload, string $domain): string
    {
        $salt = sprintf("%s-%s%s", $hookDownload->id, $domain, config('cms.hash-key'));

        $hashId = new Hashids($salt, 4);
        return $hashId->encode($hookDownload->id);
    }
}
