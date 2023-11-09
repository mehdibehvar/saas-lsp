<?php

namespace App\Core\General\Utilities;

class URLTools
{
    public static function addQueryParams(string $url, array $queryParams): string
    {
        parse_str(
            parse_url($url, PHP_URL_QUERY),
            $parameters
        );
        $params = array_merge($parameters, $queryParams);

        return strtok($url, '?') . '?' . http_build_query($params);
    }

    public static function getQueryParams($url): array
    {
        $queryParams = parse_url($url, PHP_URL_QUERY);
        if (empty($queryParams)) {
            return [];
        }
        parse_str($queryParams, $parameters);

        return $parameters;
    }

    public static function checkQueryParamExists(string $url, string $param): bool
    {
        return array_key_exists($param, self::getQueryParams($url));
    }
}
