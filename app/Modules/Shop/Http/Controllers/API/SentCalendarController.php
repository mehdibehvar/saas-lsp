<?php

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Http\Resources\PostResource;
use App\Modules\CMS\Validators\SignalValidator;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Http\Resources\Api\V1\ProductResource;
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
        for ($i = 1; $i <= 5; $i++) {
            $date = Verta::today()->addDays($i);
            $sentCalendar[] = [
                'date_fa' => $date->format('Y-m-d'),
                'date_en'=> $date->formatGregorian('Y-m-d'),
                'date_human'=> $date->format('l j F'),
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
