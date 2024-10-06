<?php

namespace App\Modules\Marketing\PromotionPosition\Services;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Marketing\PromotionPosition\Entities\BannerContent;
use App\Modules\Marketing\PromotionPosition\Repositories\BannerContentRepository;
use App\Modules\Marketing\PromotionPosition\Validators\CreateOrUpdateBannerContentValidator;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Prettus\Validator\Exceptions\ValidatorException;

class BannerContentService
{
    protected MediaService $mediaService;
    protected BannerContentRepository $bannerContentRepository;

    public function __construct(
        MediaService $mediaService,
        BannerContentRepository $bannerContentRepository
    )
    {
        $this->mediaService = $mediaService;
        $this->bannerContentRepository = $bannerContentRepository;
    }

    /**
     * @throws ValidatorException
     * @throws Exception
     */
    public function handleSave(Request $request): BannerContent
    {
        $data = $this->prepareData($request);

        return $request->filled('banner_content_id')
            ? $this->updateBannerContent($request->get('banner_content_id'), $data)
            : $this->createBannerContent($data, $request->get('unique_id'));
    }

    protected function prepareData(Request $request): array
    {
        $validatedData = CreateOrUpdateBannerContentValidator::validateOrFail($request->all());
        return Arr::except($validatedData->validated(), ['unique_id']);
    }

    /**
     * @throws ValidatorException
     * @throws Exception
     */
    protected function createBannerContent(array $data, ?string $uniqueId): BannerContent
    {
        $bannerContent = $this->bannerContentRepository->create($data);

        if ($uniqueId) {
            $this->assignMediaToBanner($uniqueId, $bannerContent);
        }

        return $bannerContent;
    }

    /**
     * @throws Exception
     */
    protected function updateBannerContent(int $bannerContentId, array $data): BannerContent
    {
        try {
            $bannerContent = $this->bannerContentRepository->findOrFail($bannerContentId);
            $bannerContent->update($data);
        } catch (ModelNotFoundException $e) {
            throw new Exception('Banner content not found.');
        }

        return $bannerContent;
    }

    /**
     * @throws Exception
     */
    protected function assignMediaToBanner(string $uniqueId, BannerContent $bannerContent): void
    {
        $this->mediaService->assignToModel(new AssignMediaToModelDTO(
            uniqueId: $uniqueId,
            entityId: $bannerContent->getKey(),
            entityType: $bannerContent->getMorphClass()
        ));
    }
}
