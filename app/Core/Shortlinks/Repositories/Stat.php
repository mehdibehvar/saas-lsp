<?php

namespace App\Core\Shortlinks\Repositories;

use App\Core\Shortlinks\Contracts\ShortenerApi;
use App\Core\Shortlinks\Exceptions\ShortenerApiException;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\HttpFoundation\Response;

class Stat extends ShortenerApi
{
    public function referrers(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}stats/$id/referrers", [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception | GuzzleException $e) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    public function countries(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}stats/$id/countries", [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception | GuzzleException $e) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    public function languages(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}stats/$id/languages", [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception | GuzzleException $e) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    public function browsers(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}stats/$id/browsers", [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception | GuzzleException $e) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    public function operatingSystems(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}stats/$id/operating-systems", [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception | GuzzleException $e) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    public function devices(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}stats/$id/devices", [
                'headers' => $this->getHeaders(),
            ]);
        } catch (Exception | GuzzleException $e) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }
}
