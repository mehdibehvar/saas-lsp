<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
    private const NOT_POSSIBLE_TO_PAY_IN_INSTALLMENTS = 'درحال حاضر امکان پرداخت قسطی وجود ندارد.';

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
        $amount = (int) $request->get('amount');

        try {
            $response = resolve(EligiblePayment::class)->sendRequest($amount);
        } catch (SnapPayException $exception) {
            return $this->response->failed($exception->getMessage());
        } catch (\Exception|GuzzleException $exception) {
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return $this->response->failed(self::NOT_POSSIBLE_TO_PAY_IN_INSTALLMENTS);
        }

        return $this->response->success($response);
    }
}
