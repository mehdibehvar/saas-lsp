<?php

namespace App\Services;

use App\Exceptions\ClientApiKeyAuthorizationException;
use Exception;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Firebase\JWT\Key;

class ClientApiKeyService
{
    /**
     * Get client API keys from cache or regenerate them
     *
     * @return array
     */
    public function getClientKeys(): array
    {
        $clientKeys = Cache::get('client_keys');
        if (!$clientKeys) {
            $clientKeys = $this->cacheClientKeys();
        }

        return $clientKeys;
    }

    /**
     * Cache client API keys from configuration
     *
     * @return array The cached client keys
     */
    public function cacheClientKeys(): array
    {
        return Cache::remember('client_keys', now()->addDays(30), function () {
            $clientPlatforms = ['web', 'pwa', 'flutter', 'ios', 'android', 'tv', 'dev'];
            $clientKeys = [];

            foreach ($clientPlatforms as $platform) {
                $clientKeys[$platform] = config("clients.client_{$platform}_key");
            }

            return $clientKeys;
        });
    }

    /**
     * Set JWT headers to the request
     *
     * @param Request $request
     * @return Request
     * @throws Exception
     */
    public function setJwtHeaders(Request $request): Request
    {
        if (!$request->hasHeader('JWT')) {
            return $request;
        }

        try {
            $decodedJwt = $this->decodeJwtToken($request);

            $this->updateClientIpFromJwt($request, $decodedJwt);
            $this->updateAuthorizationFromJwt($request, $decodedJwt);
        } catch (Exception $exception) {
            throw ClientApiKeyAuthorizationException::jwtProcessingError($exception->getMessage());
        }

        return $request;
    }

    /**
     * Decode JWT token from request header
     *
     * @param Request $request
     * @return object The decoded JWT payload
     * @throws Exception If token is invalid or expired
     */
    private function decodeJwtToken(Request $request): object
    {
        $jwt = $request->header('JWT');
        $apiKey = $request->header('Api-Key');

        if (!$jwt) throw ClientApiKeyAuthorizationException::missingJwt();
        if (!$apiKey) throw ClientApiKeyAuthorizationException::invalidApiKey();

        try {
            return JWT::decode(jwt: $jwt, keyOrKeyArray: new Key($apiKey, 'HS256'));
        } catch (Exception $e) {
            throw ClientApiKeyAuthorizationException::invalidJwt($e->getMessage());
        }
    }

    /**
     * Set client IP from JWT
     *
     * @param Request $request
     * @param object $decodedJwt
     * @return void
     */
    private function updateClientIpFromJwt(Request $request, object $decodedJwt): void
    {
        if (!isset($decodedJwt->ip)) {
            return;
        }

        $ipHeaders = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'REMOTE_ADDR'
        ];

        foreach ($ipHeaders as $header) {
            if ($request->server->has($header) && !is_null($request->server->get($header))) {
                $request->server->set($header, $decodedJwt->ip);
            }
        }
    }

    /**
     * Set authorization header from JWT if present
     *
     * @param Request $request
     * @param object $decodedJwt
     * @return void
     */
    private function updateAuthorizationFromJwt(Request $request, object $decodedJwt): void
    {
        if (isset($decodedJwt->token)) {
            $request->headers->set('Authorization', $decodedJwt->token);
        }
    }

    /**
     * Get application URLs (both http and https)
     *
     * @return array
     */
    private function getAppUrl(): array
    {
        $appUrl = config('app.url');

        $baseUrl = preg_replace(
            '~^https?://~i',
            '',
            $appUrl
        );

        return [
            'http' => "http://{$baseUrl}",
            'https' => "https://{$baseUrl}"
        ];
    }

    /**
     * Check if the request is coming from the app itself
     *
     * @param Request $request
     * @return bool
     */
    public function isRequestFromApp(Request $request): bool
    {
        $appUrl = $this->getAppUrl();

        return $appUrl['http'] == $request->getSchemeAndHttpHost() ||
            $appUrl['https'] == $request->getSchemeAndHttpHost();
    }

    /**
     * Check if the request has a valid API key
     *
     * @param Request $request
     * @return bool
     */
    public function hasValidApiKey(Request $request): bool
    {
        return $request->hasHeader('Api-Key') &&
            in_array($request->header('Api-Key'), $this->getClientKeys());
    }
}
