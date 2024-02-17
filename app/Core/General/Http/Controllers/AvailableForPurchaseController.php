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

namespace App\Core\General\Http\Controllers;

use App\Core\General\Services\CustomSelect\EnumSelectors;
use App\Core\General\Services\CustomSelect\SelectOptions;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class AvailableForPurchaseController
{
    public function getForSelect(Request $request)
    {
        $perPage   = 5;
        $searchKey = $request->get('s');
        $selectors = [
            // selector => prefix
            EnumSelectors::LmsProduct->value => 'دوره آموزشی',
            EnumSelectors::HlmsCourse->value => 'دوره آموزشی HLMS',
            EnumSelectors::ShopProduct->value => 'محصول فروشگاه',
            EnumSelectors::SurveyItem->value => 'پرسشنامه',
        ];
        $data = (new SelectOptions($selectors, $perPage, $searchKey))
            ->getOptions(',', ' > ')
        ;

        return JsonResponse::success('', compact('data'));
    }
}
