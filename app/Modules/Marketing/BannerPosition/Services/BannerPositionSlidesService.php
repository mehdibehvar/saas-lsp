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

namespace App\Modules\Marketing\BannerPosition\Services;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\DTOs\SortOrderDTO;
use App\Exceptions\ValidateException;
use App\Modules\Marketing\BannerPosition\DTOs\BannerSlideOrderDTO;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\BannerPosition\Exceptions\BannerSlidesException;
use App\Modules\Marketing\BannerPosition\Repositories\BannerPositionSlidesRepository;
use App\Modules\Marketing\BannerPosition\Validators\BannerPositionSlideValidator;
use App\Services\SortOrder\SortOrderService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Prettus\Validator\Exceptions\ValidatorException;

class BannerPositionSlidesService
{
    public function __construct(
        private readonly MediaService         $mediaService,
        private readonly BannerPositionSlidesRepository $repository
    ) {
    }

    /**
     * @throws ValidatorException
     * @throws Exception
     * @throws BannerSlidesException
     */
    public function handleSave(Request $request): BannerPositionSlides
    {
        $data = $this->prepareData($request);

        return $request->filled('banner_position_slide_id')
            ? $this->updateBannerPositionSlide((int) $request->get('banner_position_slide_id'), $data)
            : $this->createBannerPositionSlid($data, $request->get('unique_id'));
    }

    /**
     * @throws \Throwable
     * @throws ValidatorException
     */
    public function updateSortOrder(BannerSlideOrderDTO $data): bool
    {
        $isUpdated = false;

        $orderChanged = SortOrderService::adjustOrder(
            sortOrderDTO: new SortOrderDTO(
                item: $data->slide,
                newOrder: $data->newIndex,
                ),
        );

        if ($orderChanged) {
            $isUpdated = $data->slide->update(
                attributes: [
                    'sort_order' => $data->newIndex,
                ],
            );
        }

        return $orderChanged && $isUpdated;
    }

    /**
     * @throws ValidateException
     */
    protected function prepareData(Request $request): array
    {
        $validatedData = BannerPositionSlideValidator::validateOrFail($request->all());

        return Arr::except($validatedData->validated(), ['unique_id', 'banner_position_slide_id']);
    }

    /**
     * @throws ValidatorException
     * @throws \Exception
     */
    protected function createBannerPositionSlid(array $data, ?string $uniqueId): BannerPositionSlides
    {
        $data['sort_order'] = BannerPositionSlides::findNextSortPositionFor([
            "banner_position_id" => (int) $data['banner_position_id'],
            "is_active" => true,
        ]);

        $bannerPositionSlid = $this->repository->create($data);

        if ($uniqueId) {
            $this->assignMediaToBanner($uniqueId, $bannerPositionSlid);
        }

        return $bannerPositionSlid;
    }

    /**
     * @throws BannerSlidesException
     */
    protected function updateBannerPositionSlide(int $bannerPositionSlidId, array $data): BannerPositionSlides
    {
        try {
            $bannerPositionSlid = $this->repository->findOrFail($bannerPositionSlidId);
            $bannerPositionSlid->update($data);
        } catch (ModelNotFoundException) {
            throw BannerSlidesException::notFound();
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
