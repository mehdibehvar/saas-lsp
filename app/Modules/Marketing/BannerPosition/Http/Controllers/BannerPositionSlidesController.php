<?php

declare(strict_types=1);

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
use App\DTOs\SortOrderDTO;
use App\Exceptions\ValidateException;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\BannerPosition\Repositories\BannerPositionSlidesRepository;
use App\Modules\Marketing\BannerPosition\Services\BannerPositionSlidesService;
use App\Modules\Marketing\BannerPosition\Validators\UpdateSortOrderSlideValidator;
use App\Services\SortOrder\SortOrderService;
use Illuminate\Http\Request;
use Prettus\Validator\Exceptions\ValidatorException;
use Throwable;

class BannerPositionSlidesController
{

    public function __construct(
        public BannerPositionSlidesService    $bannerPositionSlidesService,
        public SortOrderService               $orderService,
        public BannerPositionSlidesRepository $repository
    )
    {
    }

    public function save(Request $request)
    {
        try {
            $this->bannerPositionSlidesService->handleSave($request);

            return JsonResponse::success('بنر با موفقیت ذخیره شد.');
        } catch (\Exception $e) {
            return JsonResponse::error($e->getMessage());
        }
    }

    /**
     * @throws Throwable
     * @throws ValidateException
     * @throws ValidatorException
     */
    public function updateOrder(Request $request)
    {
        $validated = UpdateSortOrderSlideValidator::validateOrFail($request->all())->validated();

        $slide = $this->repository->findOrFail($validated['id']);

        $orderChanged = $this->orderService->adjustOrder(
            new SortOrderDTO(
                item: $slide,
                newOrder: $validated['newIndex'],
                repository: $this->repository,
                orderField: 'sort_order',
                groupIdField: 'banner_position_id'
            )
        );

        if (!$orderChanged) return response()->json('خطا در تغییر ترتیب مقالات.', 500);

        $this->repository->update(
            attributes: ['sort_order' => $validated['newIndex']],
            id: $slide->id
        );

        return response()->json([
            'success' => true,
            'message' => 'ترتیب بنرها با موفقیت به‌روزرسانی شد.'
        ]);
    }

    public function delete(BannerPositionSlides $bannerPositionSlide)
    {
        $bannerPositionSlide->delete();

        return JsonResponse::success('بنر با موفقیت حذف شد.');
    }
}
