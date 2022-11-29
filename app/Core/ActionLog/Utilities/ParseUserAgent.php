<?php

namespace Core\ActionLog\Utilities;


use JetBrains\PhpStorm\ArrayShape;
use WhichBrowser\Parser as UserAgent;

class ParseUserAgent
{
    #[ArrayShape(['device' => "null|string", 'os' => "null|string", 'browser' => "null|string"])]
    public static function getAgentInfo(): array
    {
        $userAgent = new UserAgent(getallheaders());

        return [
            'device' => $userAgent->device->type ?? null,
            'os' => $userAgent->os->name ?? null,
            'browser' => $userAgent->browser->name ?? null,
        ];
    }
}
