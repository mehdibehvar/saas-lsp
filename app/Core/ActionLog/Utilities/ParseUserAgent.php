<?php

namespace App\Core\ActionLog\Utilities;

use App\Modules\SalesFlow\Utilities\RequestUserAgent;
use Illuminate\Http\Request;
use WhichBrowser\Parser as UserAgent;

class ParseUserAgent
{
    // [ArrayShape(['device' => "null|string", 'device_type' => "string", 'os' => "null|string", 'browser' => "null|string", 'raw' => "null|string"])]
    public static function getInfo(Request $request): array
    {
        $userAgent   = $request->userAgent();
        $parsedAgent = new UserAgent($userAgent ?? getallheaders());

        return [
            'device'      => $parsedAgent->device->toArray(),
            'device_type' => RequestUserAgent::isMobile() ? 'mobile' : 'web',
            'os'          => $parsedAgent->os->name ?? null,
            'browser'     => $parsedAgent->browser->name ?? null,
            'raw'         => $userAgent,
        ];
    }
}
