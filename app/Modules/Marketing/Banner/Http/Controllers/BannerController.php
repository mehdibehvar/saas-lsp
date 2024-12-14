<?php

namespace App\Modules\Marketing\Banner\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Marketing\Banner\Entities\Banner;
use App\Modules\Marketing\Banner\Validators\CreateBannerValidator;
use App\Modules\Marketing\Banner\Validators\UpdateBannerValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;

class BannerController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService
    )
    {
    }

    public function list()
    {
        $banners = Banner::latest()->paginate();

        return WebResponse::view('modules.marketing.banner.list', compact('banners'));
    }

    public function add()
    {
        return WebResponse::view('modules.marketing.banner.add');
    }

    public function create(Request $request)
    {
        $createBannerValidator = CreateBannerValidator::validateOrFail($request->all());

        $banner = Banner::create($createBannerValidator->all());

        if ($createBannerValidator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                $createBannerValidator->get('unique_id'),
                $banner->id,
                $banner->getMorphClass()
            ));
        }

        return JsonResponse::json('بنر با موفقیت ایجاد شد!', Response::HTTP_ACCEPTED, [
            'backUrl' => route('marketing.banner.edit', $banner->id),
        ]);
    }

    public function edit(Banner $banner)
    {
        return WebResponse::view('modules.marketing.banner.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $updateBannerValidator = UpdateBannerValidator::validateOrFail($request->all());

        $banner->update($updateBannerValidator->all());

        $bannerImage = $banner->main_image['url'] ?? '';
        return JsonResponse::json('بنر با موفقیت بروز شد!', Response::HTTP_ACCEPTED, [
            'html' => "<img width='690' src='$bannerImage'>"
        ]);
    }

    public function delete(Banner $banner)
    {
        $banner->delete();
        return JsonResponse::json('بنر با موفقیت حذف شد!', Response::HTTP_ACCEPTED);
    }
}
