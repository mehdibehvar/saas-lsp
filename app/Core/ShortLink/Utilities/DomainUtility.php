<?php

namespace App\Core\ShortLink\Utilities;

use App\Core\ShortLink\DTOs\ShortLinkDomain;

class DomainUtility
{
    public static function getDefault(): ?ShortLinkDomain
    {
        $defaultDomain = setting('link_shortener_default_domain');
        if (empty($defaultDomain) || !str_contains($defaultDomain, ',')) {
            return null;
        }

        return ShortLinkDomain::fromString($defaultDomain);
    }
}
