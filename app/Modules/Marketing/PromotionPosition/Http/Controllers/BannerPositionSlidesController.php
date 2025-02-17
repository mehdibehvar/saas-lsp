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

namespace App\Modules\Marketing\PromotionPosition\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Marketing\PromotionPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\PromotionPosition\Entities\BannerPosition;
use App\Modules\Marketing\PromotionPosition\Services\BannerPositionSlidesService;
use Illuminate\Http\Request;

class BannerPositionSlidesController
{
    protected BannerPositionSlidesService $bannerContentService;

    public function __construct(BannerPositionSlidesService $bannerContentService)
    {
        $this->bannerContentService = $bannerContentService;
    }

    public function list(BannerPosition $promotionPosition, Request $request)
    {
        $pageSize = $request->get('p', config('pagination.default_per_page'));

        $bannerContents = $promotionPosition->banners()->with('position');

        if ($request->filled('s')) {
            $searchKey = $request->get('s');
            $bannerContents->where('id', '=', $searchKey)
                ->orWhere('title', 'LIKE', "%{$searchKey}%")
                ->orWhere('subtitle', 'LIKE', "%{$searchKey}%")
            ;
        }

        if ($request->filled('is_active')) {
            $bannerContents->where('is_active', $request->get('is_active'));
        }

        $bannerContents = $bannerContents->get();

        return WebResponse::view('modules.marketing.promotion-position.banner.list', get_defined_vars());
    }

    public function save(Request $request)
    {
        try {
            $this->bannerContentService->handleSave($request);

            return JsonResponse::success('بنر با موفقیت ذخیره شد.');
        } catch (\Exception $e) {
            return JsonResponse::error($e->getMessage());
        }
    }

    public function delete(BannerPosition $promotionPosition, BannerPositionSlides $bannerContent)
    {
        $bannerContent->delete();

        return JsonResponse::success('بنر با موفقیت حذف شد.');
    }
}
