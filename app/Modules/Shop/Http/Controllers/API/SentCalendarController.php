<?php

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Shop\Utility\SentCalendarUtility;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;

class SentCalendarController extends Controller
{

    /**
     * TODO:static sent calendar
     * This controller and this function have the task that the user can choose the delivery time of his package from the list of created dates, it is currently static, but it should be dynamic.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function list(Request $request)
    {
        $sentCalendar = SentCalendarUtility::getFutureDays();
        return JsonResponse::success('', $sentCalendar);
    }
}
