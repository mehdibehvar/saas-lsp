<?php

namespace App\Modules\Shop\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Shop\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\Shop\Repositories\ProductRepository;
use App\Modules\Shop\Utility\SentCalendarUtility;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SentCalendarController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(ProductRepository::class), resolve(ProductTransformer::class));
    }

    /**
     * TODO:static sent calendar
     * This controller and this function have the task that the user can choose the delivery time of his package from the list of created dates, it is currently static, but it should be dynamic.
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $sentCalendar = SentCalendarUtility::getFutureDays();
        return  $this->response->success($sentCalendar);
    }
}
