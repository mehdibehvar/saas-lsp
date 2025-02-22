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

namespace App\Modules\Marketing\PromotionPosition\Services;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Marketing\PromotionPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\PromotionPosition\Repositories\BannerPositionSlidesRepository;
use App\Modules\Marketing\PromotionPosition\Validators\CreateOrUpdateBannerPositionSlidesValidator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Prettus\Validator\Exceptions\ValidatorException;

class BannerPositionSlidesService
{
    protected MediaService $mediaService;

    protected BannerPositionSlidesRepository $repository;

    public function __construct(
        MediaService $mediaService,
        BannerPositionSlidesRepository $repository
    ) {
        $this->mediaService = $mediaService;
        $this->repository   = $repository;
    }

    /**
     * @throws ValidatorException
     * @throws \Exception
     */
    public function handleSave(Request $request): BannerPositionSlides
    {
        $data = $this->prepareData($request);

        return $request->filled('banner_position_slide_id')
            ? $this->updateBannerPositionSlide((int) $request->get('banner_position_slide_id'), $data)
            : $this->createBannerPositionSlid($data, $request->get('unique_id'));
    }

    protected function prepareData(Request $request): array
    {
        $validatedData = CreateOrUpdateBannerPositionSlidesValidator::validateOrFail($request->all());

        return Arr::except($validatedData->validated(), ['unique_id','banner_position_slide_id']);
    }

    /**
     * @throws ValidatorException
     * @throws \Exception
     */
    protected function createBannerPositionSlid(array $data, ?string $uniqueId): BannerPositionSlides
    {
        $bannerPositionSlid = $this->repository->create($data);

        if ($uniqueId) {
            $this->assignMediaToBanner($uniqueId, $bannerPositionSlid);
        }

        return $bannerPositionSlid;
    }

    /**
     * @throws \Exception
     */
    protected function updateBannerPositionSlide(int $bannerPositionSlidId, array $data): BannerPositionSlides
    {
        try {
            $bannerPositionSlid = $this->repository->findOrFail($bannerPositionSlidId);
            \Log::info(json_encode($data));
            $bannerPositionSlid->update($data);
        } catch (ModelNotFoundException $e) {
            throw new \Exception('Banner PositionSlid not found.');
        }

        return $bannerPositionSlid;
    }

    /**
     * @throws \Exception
     */
    protected function assignMediaToBanner(string $uniqueId, BannerPositionSlides $bannerPositionSlid): void
    {
        $this->mediaService->assignToModel(new AssignMediaToModelDTO(
            uniqueId: $uniqueId,
            entityId: $bannerPositionSlid->getKey(),
            entityType: $bannerPositionSlid->getMorphClass()
        ));
    }
}
