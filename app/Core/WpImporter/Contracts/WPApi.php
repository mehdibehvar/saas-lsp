<?php

namespace App\Core\WpImporter\Contracts;

use App\Core\WpImporter\Exceptions\WpImporterException;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Symfony\Component\HttpFoundation\Response;

abstract class WPApi
{
    protected string $baseApi = 'wp-json/ls/v1/';

    protected $http;

    public function __construct(protected string $siteUrl, protected string $apiKey)
    {
        $this->http = resolve(Client::class);
    }

    public function entities($per_page = 100, $page = 1)
    {
        try {
            $response = $this->http->request('GET', $this->getApiUrl(), [
                'headers' => $this->getHeaders(),
                'query' => ['page' => $page, 'per_page' => $per_page]
            ]);
        } catch (Exception | GuzzleException $e) {
            throw WpImporterException::apiConnectionFailed();
        }

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw WpImporterException::apiConnectionFailed();
        }

        return json_decode($response->getBody()->getContents(), true);
    }

    protected function getApiUrl(): string
    {
        $siteUrl = rtrim($this->siteUrl, '/');

        return $siteUrl.'/'.$this->baseApi.$this->path;
    }

    protected function getHeaders(): array
    {
        return [
            'Authorization' => "Bearer $this->apiKey",
            'Accept' => 'application/json',
        ];
    }
}
