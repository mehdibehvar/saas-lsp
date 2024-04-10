<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\SalesFlow\Payment\Criteria\Gateway\ActiveGatewayCriteria;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Client\GatewayStoreRequest;
use App\Modules\SalesFlow\Payment\Http\Requests\V3\Client\GatewayUpdateRequest;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\GatewayTransformer;
use App\Modules\SalesFlow\Payment\Repositories\GatewayRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GatewayController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(GatewayRepository::class), resolve(GatewayTransformer::class));
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(ActiveGatewayCriteria::class);

        return parent::index($request);
    }
}
