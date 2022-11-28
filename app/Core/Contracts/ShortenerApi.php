<?php

namespace Core\Contracts;

use GuzzleHttp\Client;

abstract class ShortenerApi
{
    protected string $baseApi = 'https://zaya.io/api/v1/';

    public function __construct(protected Client $http)
    {
    }

    protected function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer aQh4PLgeVR2cEo7HEqel3OxmGq0p0YlOx3LcqcZMBwye0EbptyJzslMACG92',
            'Accept' => 'application/json',
        ];
    }

    abstract public function all();
}
