<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\ActionLog\Utilities;

use App\Modules\SalesFlow\Utilities\RequestUserAgent;
use Illuminate\Http\Request;
use WhichBrowser\Parser as UserAgent;

class ParseUserAgent
{
    // [ArrayShape(['device' => "null|string", 'device_type' => "string", 'os' => "null|string", 'browser' => "null|string", 'raw' => "null|string"])]
    public static function fromRequest(Request $request): array
    {
        $userAgent = $request->userAgent();

        return self::getInfo($userAgent ?? getallheaders());
    }

    public static function getInfo(?string $userAgent): array
    {
        $parsedAgent = new UserAgent($userAgent);

        return [
            'device'      => $parsedAgent->device->toArray(),
            'device_type' => RequestUserAgent::isMobile() ? 'mobile' : 'web',
            'os'          => $parsedAgent->os->name      ?? null,
            'browser'     => $parsedAgent->browser->name ?? null,
            'raw'         => $userAgent,
        ];
    }
}
