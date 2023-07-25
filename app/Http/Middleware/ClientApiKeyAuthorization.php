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
        $clientKeys = $this->getClientKeys();

        if (!$request->hasHeader('Api-Key') or !in_array($request->header('Api-Key'), $clientKeys)) {
            return JsonResponse::forbidden('You need to pass Api-Key to get access to apis');
        }

        try {
            $this->setJwtHeaders($request);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity('Expired jwt token');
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

    private function setJwtHeaders(Request $request): void
    {
        if ($request->hasHeader('JWT')) {

            $decodedJwt = JWT::decode($request->header('JWT'), new Key($request->header('Api-Key'), 'HS256'));

            if (isset($decodedJwt->ip)) {
                $request->headers->set('ip', $decodedJwt->ip);
            }
            if (isset($decodedJwt->token)) {
                $request->headers->set('Authorization', $decodedJwt->token);
            }
        }
    }
}
