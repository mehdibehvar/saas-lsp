<?php

namespace App\Core\ActionLog\Utilities;

use WhichBrowser\Parser as UserAgent;

class ParseUserAgent
{
    // [ArrayShape(['device' => "null|string", 'os' => "null|string", 'browser' => "null|string"])]
    public static function getInfo(string $userAgent = null): array
    {
        $userAgent = new UserAgent($userAgent ?? getallheaders());

        return [
            'device' => $userAgent->device->type ?? null,
            'os' => $userAgent->os->name ?? null,
            'browser' => $userAgent->browser->name ?? null,
        ];
    }
}
