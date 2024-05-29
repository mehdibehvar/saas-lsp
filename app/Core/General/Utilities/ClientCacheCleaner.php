<?php

namespace App\Core\General\Utilities;

use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Support\Facades\Cookie;

class ClientCacheCleaner
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function clean(): bool
    {
        $clientKey = config('clients.client_web_key');
        $token = Cookie::get('token');
        $cookieJar = CookieJar::fromArray(['token' => $token], get_cookie_domain());

        try {
            $response = $this->client->request(
                'GET',
                client_url("clearcache/$clientKey"),
                [
                    'cookies' => $cookieJar
                ],
            );
        } catch (\Exception $e) {
            return false;
        }

        if ($response->getStatusCode() !== 200) {
            return false;
        }

        return true;
    }
}
