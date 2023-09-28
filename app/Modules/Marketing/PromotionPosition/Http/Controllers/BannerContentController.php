<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\CustomStatus\Http\Filters\CustomStatusFilter;
use App\Core\CustomStatus\Validators\CreateOrUpdateCustomStatusValidator;
use App\Core\Platform\Icon\Entities\Icon;
use App\Core\SuperType\Entities\SuperType;
use App\Core\SuperType\Http\Filters\SuperTypeFilter;
use App\Core\SuperType\Validator\SuperTypeValidator;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Marketing\PromotionPosition\Entities\BannerContent;
use App\Modules\Marketing\PromotionPosition\Entities\PromotionPosition;
use App\Modules\Marketing\PromotionPosition\Validators\CreateOrUpdateBannerContentValidator;
use Illuminate\Http\Request;

class BannerContentController
{
    public function list(PromotionPosition $promotionPosition, Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');

        $bannerContents = $promotionPosition->banners()->with('position');

        if ($request->filled('s')) {
            $searchKey = $request->get('s');
            $bannerContents->where('id', '=', $searchKey)
                ->orWhere('title', 'LIKE', "%$searchKey%")
                ->orWhere('subtitle', 'LIKE', "%$searchKey%");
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
        if ($request->filled('banner_content_id')) {
            $bannerContent = BannerContent::find($request->get('banner_content_id'));
            $bannerContent->update($storeBannerContentValidator->validated());
        } else {
            $bannerContent = BannerContent::create($storeBannerContentValidator->validated());
        }

        $imageMobileData = json_decode($storeBannerContentValidator->get('mobile_image'), true);
        if ($imageMobileData) {
            $imageMobileData['entity_type'] = 'marketing_banner_contents';
            $imageMobileData['entity_id'] = $bannerContent->getKey();
            $imageMobile = Attachment::createOrUpdate($imageMobileData, $bannerContent->title);
            $bannerContent->mobile_image_url = $imageMobile->url ?? null;
            $bannerContent->mobileImage()->associate($imageMobile);
            $bannerContent->save();
        }

        $imageDesktopData = json_decode($storeBannerContentValidator->get('desktop_image'), true);
        if ($imageDesktopData) {
            $imageDesktopData['entity_type'] = 'marketing_banner_contents';
            $imageDesktopData['entity_id'] = $bannerContent->getKey();
            $imageDesktop = Attachment::createOrUpdate($imageDesktopData, $bannerContent->title);
            $bannerContent->desktop_image_url = $imageDesktop->url ?? null;
            $bannerContent->desktopImage()->associate($imageDesktop);
            $bannerContent->save();
        }

        return JsonResponse::success('بنر با موفقیت ذخیره شد.');
    }

    public function delete(PromotionPosition $promotionPosition, BannerContent $bannerContent)
    {
        $bannerContent->delete();

        return JsonResponse::success('بنر با موفقیت حذف شد.');
    }
}
