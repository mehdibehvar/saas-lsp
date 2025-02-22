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

namespace App\Core\General\Utilities;

class CookieDomainProvider
{
    public static function provide(): string
    {
        $currentHostUrl = self::getCurrentHostUrl();
        $foreignHostUrl = self::getForeignHostUrl();

        if (!self::validateDistinctNonEmpty($currentHostUrl, $foreignHostUrl)) {
            return '';
        }

        list($secondLevelDomain, $topLevelDomain) = self::getDomainParts($currentHostUrl);

        if (empty($secondLevelDomain)) {
            return '';
        }

        // Example: .7learn.com
        return ".{$secondLevelDomain}.{$topLevelDomain}";
    }

    private static function getCurrentHostUrl(): string
    {
        return getUrlHost(request()->url());
    }

    private static function getForeignHostUrl(): string
    {
        //        if (isset($_ENV['CORE_URL'])) {
        //            return getUrlHost($_ENV['CORE_URL']);
        //        }

        if (null !== setting('_env_client_url')) {
            return getUrlHost(setting('_env_client_url'));
        }

        return '';
    }

    private static function validateDistinctNonEmpty(?string $currentHostUrl, ?string $foreignHostUrl): bool
    {
        return !empty($currentHostUrl) && !empty($foreignHostUrl) && $currentHostUrl !== $foreignHostUrl;
    }

    private static function getDomainParts(string $currentHostUrl): array
    {
        $urlParts          = explode('.', $currentHostUrl);
        $topLevelDomain    = $urlParts[\count($urlParts) - 1]    ?? '';
        $secondLevelDomain = $urlParts[\count($urlParts) - 2] ?? '';

        return [$secondLevelDomain, $topLevelDomain];
    }
}
