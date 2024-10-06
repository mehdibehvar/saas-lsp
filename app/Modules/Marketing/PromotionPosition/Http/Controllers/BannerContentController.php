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

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Marketing\PromotionPosition\Entities\BannerContent;
use App\Modules\Marketing\PromotionPosition\Entities\PromotionPosition;
use App\Modules\Marketing\PromotionPosition\Validators\CreateOrUpdateBannerContentValidator;
use Illuminate\Http\Request;

class BannerContentController
{
    public function __construct(
        private readonly MediaService $mediaService,
    )
    {
    }

    public function list(PromotionPosition $promotionPosition, Request $request)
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
        $storeBannerContentValidator = CreateOrUpdateBannerContentValidator::validateOrFail($request->all());
        $uniqueId =$storeBannerContentValidator->get('unique_id');
        $data = $storeBannerContentValidator->validated();
        unset($data['unique_id']);
        if ($request->filled('banner_content_id')) {
            $bannerContent = BannerContent::find($request->get('banner_content_id'));
            $bannerContent->update($data);
        } else {
            $bannerContent = BannerContent::create($data);
            if ($uniqueId) {
                $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                    uniqueId: $uniqueId,
                    entityId: $bannerContent->getKey(),
                    entityType: $bannerContent->getMorphClass(),
                ));
            }
        }

        return JsonResponse::success('بنر با موفقیت ذخیره شد.');
    }

    public function delete(PromotionPosition $promotionPosition, BannerContent $bannerContent)
    {
        $bannerContent->delete();

        return JsonResponse::success('بنر با موفقیت حذف شد.');
    }
}
