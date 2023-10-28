<?php

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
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
        $sentCalendar = [];
        for ($i = 1; $i <= 8; $i++) {
            $date = Verta::today()->addDays($i);
            $sentCalendar[] = [
                'date_fa' => $date->format('Y-m-d'),
                'date_en'=> $date->formatGregorian('Y-m-d'),
                'date_human'=> $date->format('l j F'),
                'day'=> $date->format('d'),
                'week'=> $date->format('l'),
                'timestamp' => $date->timestamp,
                'hours' => [
                    [
                        'title' => '9 تا 12',
                        'status' => true,
                    ],
                    [
                        'title' => '15 تا 18',
                        'status' => true,
                    ],
                    [
                        'title' => '21 تا 23',
                        'status' => true,
                    ],
                ]
            ];
        }
        return JsonResponse::success('', $sentCalendar);
    }
}
