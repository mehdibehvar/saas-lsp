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

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Shop\Utility\SentCalendarUtility;
use Illuminate\Http\Request;

class SentCalendarController extends Controller
{
    /**
     * TODO:static sent calendar
     * This controller and this function have the task
     * that the user can choose the delivery time of his package
     * from the list of created dates,
     * it is currently static, but it should be dynamic.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws \Exception
     */
    public function list(Request $request)
    {
        $sentCalendar = SentCalendarUtility::getFutureDays();

        return JsonResponse::success('', $sentCalendar);
    }
}
