<?php

namespace App\Http\Controllers\API\V3\Client;

use App\Helpers\ResponseBuilder;
use App\Http\Requests\Api\client\StatsRequest;
use App\Services\Stats\StatService;
use Illuminate\Http\JsonResponse;

class StatsController
{
    public function __construct(public StatService $statService,public ResponseBuilder $responseBuilder){}

    public function __invoke(StatsRequest $request): JsonResponse
    {
        $result = $this->statService->getStats($request->get('keys'));

        return $this->responseBuilder->success($result);
    }
}
