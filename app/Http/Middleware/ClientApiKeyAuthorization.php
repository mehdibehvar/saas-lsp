<?php

namespace App\Http\Middleware;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\Database\Seeders\ServicesSettingsSeeder;
use Closure;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Firebase\JWT\Key;

class ClientApiKeyAuthorization
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $request = $this->setJwtHeaders($request);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity('Expired jwt token');
        }

        $appUrl = $this->getAppUrl();
        if ($appUrl['http'] == $request->getSchemeAndHttpHost() || $appUrl['https'] == $request->getSchemeAndHttpHost()) {
            return $next($request);
        }

        $clientKeys = $this->getClientKeys();

        if (!$request->hasHeader('Api-Key') || !in_array($request->header('Api-Key'), $clientKeys)) {
            return JsonResponse::forbidden('You need to pass Api-Key to get access to apis');
        }

        return $next($request);
    }

    private function getClientKeys()
    {
        $clientKeys = Cache::get('client_keys');
        if (!$clientKeys) {
            (new ServicesSettingsSeeder())->seedClientKeys();
            $clientKeys = Cache::get('client_keys');
        }

        return $clientKeys;
    }

    private function setJwtHeaders(Request $request): Request
    {
        if ($request->hasHeader('JWT')) {

            $decodedJwt = JWT::decode($request->header('JWT'), new Key($request->header('Api-Key'), 'HS256'));

            if (isset($decodedJwt->ip)) {
                if ($request->server->has('HTTP_CLIENT_IP') and !is_null($request->server->get('HTTP_CLIENT_IP'))) {
                    $request->server->set('HTTP_CLIENT_IP', $decodedJwt->ip);
                }
                if ($request->server->has('HTTP_X_FORWARDED_FOR') and !is_null($request->server->get('HTTP_X_FORWARDED_FOR'))) {
                    $request->server->set('HTTP_X_FORWARDED_FOR', $decodedJwt->ip);
                }
                if ($request->server->has('REMOTE_ADDR') and !is_null($request->server->get('REMOTE_ADDR'))) {
                    $request->server->set('REMOTE_ADDR', $decodedJwt->ip);
                }
            }

            if (isset($decodedJwt->token)) {
                $request->headers->set('Authorization', $decodedJwt->token);
            }
        }

        return $request;
    }

    private function getAppUrl(): array
    {
        $appUrl = config('app.url');

        $urls = [];
        if (str_contains($appUrl, 'https')) {
            $urls['http'] = str_replace('https', 'http', $appUrl);
            $urls['https'] = $appUrl;
        } else {
            $urls['https'] = str_replace('http', 'https', $appUrl);
            $urls['http'] = $appUrl;
        }

        return $urls;
    }
}
