<?php

namespace Core\Shortlinks\Repositories;

use Core\Contracts\ShortenerApi;
use Core\Shortlinks\Exceptions\ShortenerApiException;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\HttpFoundation\Response;

class Link extends ShortenerApi
{
    public function all()
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}links", [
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

    public function create(array $data)
    {
        if (! isset($data['url'])) {
            throw ShortenerApiException::urlNotExsits();
        }

        try {
            $response = $this->http->request('POST', "{$this->baseApi}links", [
                'headers' => $this->getHeaders(),
                'form_params' => $data,
            ]);
        } catch (Exception | GuzzleException $e) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    public function detail(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}links/$id", [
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

    public function update(int $id, array $data)
    {
        try {
            $response = $this->http->request('PUT', "{$this->baseApi}links/$id", [
                'headers' => $this->getHeaders(),
                'form_params' => $data,
            ]);
        } catch (Exception | GuzzleException $e) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw ShortenerApiException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    public function delete(int $id)
    {
        try {
            $response = $this->http->request('DELETE', "{$this->baseApi}links/$id", [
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

    public function stats(int $id)
    {
        try {
            $response = $this->http->request('GET', "{$this->baseApi}stats/$id", [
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
