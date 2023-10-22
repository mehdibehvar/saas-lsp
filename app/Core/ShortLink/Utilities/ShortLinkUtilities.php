<?php

namespace App\Core\ShortLink\Utilities;

class ShortLinkUtilities
{
    public static function getDefaultDomain(): array
    {
        $defaultDomain = setting('link_shortener_default_domain');
        if (empty($defaultDomain)) {
            return [null, null];
        }

        return explode(',', $defaultDomain);
    }
}
