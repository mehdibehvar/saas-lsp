<?php

namespace Core\Shortlinks\Repositories;

use Core\Contracts\ShortenerApi;
use Core\Shortlinks\Exceptions\ShortenerApiException;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\HttpFoundation\Response;

class Domain extends ShortenerApi
{
    public function all()
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}domains", [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception | GuzzleException $e) {
            throw new ShortenerApiException('مشکلی رخ داده است، دوباره تلاش کنید.');
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw new ShortenerApiException('مشکلی رخ داده است، دوباره تلاش کنید.');
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    public function detail(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}domains/$id", [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception | GuzzleException $e) {
            throw new ShortenerApiException('مشکلی رخ داده است، دوباره تلاش کنید.');
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw new ShortenerApiException('مشکلی رخ داده است، دوباره تلاش کنید.');
        }

        return json_decode($response->getBody()->getContents(), true);
    }
}
