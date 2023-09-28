<?php

namespace App\Modules\Marketing\Banner\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Marketing\Banner\Entities\Banner;
use App\Modules\Marketing\Banner\Validators\CreateBannerValidator;
use App\Modules\Marketing\Banner\Validators\UpdateBannerValidator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class BannerController extends Controller
{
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

        $attachmentImage = $this->setAttachment($request);

        $banner = Banner::create(array_merge(
            $createBannerValidator->all(),
            [
                'image' => $attachmentImage->url
            ]
        ));

        $banner->attachments()->sync($attachmentImage);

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

        $attachmentImage = $this->setAttachment($request);

        $banner->update(
            array_merge($updateBannerValidator->all(),
                [
                    'image' => $attachmentImage->url ?? $banner->image
                ]
            )
        );

        $banner->attachments()->sync($attachmentImage);

        return JsonResponse::json('بنر با موفقیت بروز شد!', Response::HTTP_ACCEPTED, [
            'html' => "<img width='690' src='$banner->imageDownloadLink'>"
        ]);
    }

    public function delete(Banner $banner)
    {
        $banner->delete();
        return JsonResponse::json('بنر با موفقیت حذف شد!', Response::HTTP_ACCEPTED);
    }

    /**
     * @param Request $request
     * @return Attachment|null
     */
    public function setAttachment(Request $request): ?Attachment
    {
        if ($request->has('image')) {
            $image = json_decode($request->get('image'), true);
            $attachmentImage = Attachment::createOrUpdate($image);
        }
        return $attachmentImage;
    }
}
