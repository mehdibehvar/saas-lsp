<?php

namespace App\Modules\SalesFlow\Utilities;

use Jenssegers\Agent\Agent;

class RequestUserAgent
{
    public static function isMobile(): bool
    {
        if (request()->hasHeader('LSPWEB_SDK_VERSION')) {
            return false;
        }

        $appHeaders = [
            'LSPAPP_DEVICE_NAME',
            'LSPAPP_OS_NAME',
            'LSPAPP_OS_VERSION',
            'LSPAPP_NAME',
            'LSPAPP_VERSION',
            'LSPAPP_SDK_VERSION',
        ];

        foreach ($appHeaders as $header) {
            if (request()->hasHeader($header)) {
                return true;
            }
        }

        $agent = new Agent();
        if ($agent->isMobile()) {
            return true;
        }

        return false;
    }
}
