<?php

namespace App\Http\Middleware;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Platform\Database\Seeders\ServicesSettingsSeeder;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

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

        if (!in_array($request->header('api-key'), $clientKeys)) {
            return JsonResponse::forbidden('You need to pass api-key to get access to apis');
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
}
