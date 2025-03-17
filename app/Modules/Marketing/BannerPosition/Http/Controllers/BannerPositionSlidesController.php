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

namespace App\Modules\Marketing\BannerPosition\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Exceptions\ValidateException;
use App\Modules\Marketing\BannerPosition\DTOs\BannerSlideOrderDTO;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\BannerPosition\Repositories\BannerPositionSlidesRepository;
use App\Modules\Marketing\BannerPosition\Services\BannerPositionSlidesService;
use App\Modules\Marketing\BannerPosition\Validators\UpdateSortOrderSlideValidator;
use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection as ResourceCollection;
use Prettus\Validator\Exceptions\ValidatorException;

class BannerPositionSlidesController
{
    public function __construct(
        public BannerPositionSlidesService $bannerSlidesService,
        public BannerPositionSlidesRepository $repository
    ) {
    }

    public function save(Request $request): HttpJsonResponse|ResourceCollection
    {
        try {
            $this->bannerSlidesService->handleSave($request);

            return JsonResponse::success('بنر با موفقیت ذخیره شد.');
        } catch (\Exception $e) {
            return JsonResponse::error($e->getMessage());
        }
    }

    /**
     * @throws \Throwable
     * @throws ValidateException
     * @throws ValidatorException
     */
    public function updateOrder(Request $request)
    {
        $data = UpdateSortOrderSlideValidator::validateOrFail($request->all())->validated();
        $slide = $this->repository->findOrFail($data['id']);

        $orderUpdateParams = new BannerSlideOrderDTO(
              slide: $slide,
            newIndex: $data['newIndex'],
        );

        $result = $this->bannerSlidesService->updateSortOrder($orderUpdateParams);

        if (!$result) return JsonResponse::error(msg: 'خطا در تغییر ترتیب بنر ها');

        return JsonResponse::success(msg: "ترتیب بنر {$slide->sort_order} به روز رسانی شد و در جایگاه {$orderUpdateParams->newIndex} قرار گرفت.");
    }

    public function delete(BannerPositionSlides $bannerPositionSlide): HttpJsonResponse|ResourceCollection
    {
        $isDeleted = $bannerPositionSlide->delete();

        if (!$isDeleted) return JsonResponse::error('مشکلی در حذف بنر رخ داد.');

        return JsonResponse::success('بنر با موفقیت حذف شد.');
    }
}
