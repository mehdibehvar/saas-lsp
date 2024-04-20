<?php

namespace App\Modules\SalesFlow\Payment\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\SalesFlow\Payment\Criteria\Gateway\ActiveGatewayCriteria;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Actions\EligiblePayment;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions\SnapPayException;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\GatewayTransformer;
use App\Modules\SalesFlow\Payment\Repositories\GatewayRepository;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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

    public function snapPayEligible(Request $request)
    {
        $amount = $request->get('amount');

        try {
            $response = resolve(EligiblePayment::class)->sendRequest($amount);
        } catch (SnapPayException $e) {
            return $this->response->failed($e->getMessage());
        } catch (\Exception|GuzzleException $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return $this->response->failed('درحال حاضر امکان پرداخت قسطی وجود ندارد.');
        }

        return $this->response->success($response);
    }
}
