<?php

namespace App\Http\Middleware;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Exceptions\ClientApiKeyAuthorizationException;
use App\Services\ClientApiKeyService;
use Closure;
use Exception;
use Illuminate\Http\Request;

class ClientApiKeyAuthorization
{
    private const ERROR_EXPIRED_JWT = 'Expired jwt token';

    /**
     * Constructor
     *
     * @param ClientApiKeyService $clientApiKeyService
     */
    public function __construct(
        public ClientApiKeyService $clientApiKeyService
    ){}


    public function handle(Request $request, Closure $next)
    {
        try {
            $request = $this->clientApiKeyService->setJwtHeaders($request);
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity(msg: self::ERROR_EXPIRED_JWT);
        }

        if ($this->clientApiKeyService->isRequestFromApp(request: $request)) {
            return $next($request);
        }

        if (!$this->clientApiKeyService->hasValidApiKey(request: $request)) {
            return ClientApiKeyAuthorizationException::invalidApiKey();
        }

        return $next($request);
    }
}
