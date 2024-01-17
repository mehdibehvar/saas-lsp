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

    public static function isClientUrl(string $url): bool
    {
        $hostUrl = parse_url($url, PHP_URL_HOST);
        $clientHost = parse_url(client_url(), PHP_URL_HOST);

        return $hostUrl == $clientHost;
    }

    public static function isExternal(?string $url): bool
    {
        if (is_null($url)) {
            return true;
        }

        $hostURL = parse_url($url, PHP_URL_HOST);
        $currentHost = parse_url(site_url(''), PHP_URL_HOST);

        return $currentHost != $hostURL;
    }

    public static function isUrl(string $url): bool
    {
        $regex = '/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/';

        return preg_match($regex, $url);
    }
}
