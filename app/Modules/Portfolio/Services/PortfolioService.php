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

namespace App\Modules\Portfolio\Services;

use App\Core\Attachment\DTOs\UploadedFileDTO;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Repositories\AttachmentRepository;
use App\Core\Attribute\Entities\Attribute;
use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\Portfolio\DTOs\PortfolioUpdateOrCreateDTO;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use App\Modules\Portfolio\Exceptions\Business\PortfolioApplicationException;
use App\Modules\Portfolio\Http\Resources\Web\PortfolioAddOrEditResourceTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use App\Modules\Portfolio\Utility\PortfolioUtility;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Prettus\Validator\Exceptions\ValidatorException;

class PortfolioService
{
    private PortfolioUpdateOrCreateDTO $portfolioServiceDTO;

    public function __construct(
        private readonly Request              $request,
        private readonly PortfolioRepository  $portfolioRepository,
        private readonly TermRepository       $termRepository,
        private readonly AttachmentRepository $attachmentRepository,
    )
    {

        $this->portfolioServiceDTO = new PortfolioUpdateOrCreateDTO(
            name: $this->request->get('name'),
            url: $this->request->get('url'),
            startDate: $this->request->get('start_date'),
            endDate: $this->request->get('end_date'),
            description: $this->request->get('description'),
            mainCategory: (int)$this->request->get('main_category'),
            attributes: $this->request->get('attributes', []),
            status: PortfolioStatus::tryFrom((int)$this->request->get('status')),
            brandId: (int)$this->request->get('brand_id'),
            progressPercent: (int)$this->request->get('progress_percent'),
            tags: $this->request->get('tags'),
            thumbnail: $this->request->get('thumbnail'),
            video: $this->request->get('video'),
            portfolioId: (int)$this->request->get('portfolio_id'),
            uniqueId: $this->request->get('unique_id')
        );
    }


    public function save(): Portfolio
    {
        if ($this->portfolioServiceDTO->getPortfolioId()) {
            return $this->update();
        }

        return $this->create();
    }

    private function create(): Portfolio
    {
        $data = $this->prepare();
        $portfolio = $this->portfolioRepository->create($data);
        $this->termRepository->syncTerms(
            $portfolio,
            $this->portfolioServiceDTO->getTags(),
            [],
            $this->portfolioServiceDTO->getMainCategory()
        );

        if ($this->portfolioServiceDTO->getAttributes()) {
            $this->syncAttributes($portfolio);
        }

        if ($this->portfolioServiceDTO->getUniqueId()) {
            /** @var MediaService $mediaService */
            $mediaService = resolve(MediaService::class);
            $mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $this->portfolioServiceDTO->getUniqueId(),
                entityId: $portfolio->getKey(),
                entityType: $portfolio->getMorphClass(),
            ));
        }

        return $this->portfolioRepository->find($portfolio->id);
    }

    private function update(): Portfolio
    {
        $portfolio = $this->portfolioRepository->find($this->portfolioServiceDTO->getPortfolioId());
        if (!$portfolio) {
            throw PortfolioApplicationException::portfolioNotFound();
        }

        $this->termRepository->syncTerms(
            $portfolio,
            $this->portfolioServiceDTO->getTags(),
            [],
            $this->portfolioServiceDTO->getMainCategory()
        );
        if ($this->portfolioServiceDTO->getAttributes()) {
            $this->syncAttributes($portfolio);
        }

        $data = $this->prepare($portfolio);
        $thumbnail = $this->saveThumbnail($portfolio);
        $mainVideo = $this->saveMainVideo($portfolio);

        $data['thumbnail_uri'] = $thumbnail?->url ?? $portfolio->thumbnail_uri;
        $data['video_uri'] = $mainVideo?->url ?? $portfolio->video_uri;

        return $this->portfolioRepository->update($data, $portfolio->id);
    }

    private function prepare(Portfolio $portfolio = null): array
    {
        return [
            'status' => $this->portfolioServiceDTO->getStatus() ?? $portfolio?->status,
            'name' => $this->portfolioServiceDTO->getName() ?? $portfolio?->name,
            'start_date' => $this->portfolioServiceDTO->getStartDate() ?? $portfolio?->start_date,
            'end_date' => $this->portfolioServiceDTO->getEndDate() ?? $portfolio?->end_date,
            'url' => $this->portfolioServiceDTO->getUrl() ?? $portfolio?->url,
            'description' => $this->portfolioServiceDTO->getDescription() ?? $portfolio?->description,
            'progress_percent' => $this->portfolioServiceDTO->getProgressPercent() ?? $portfolio?->progress_percent,
            'brand_id' => $this->portfolioServiceDTO->getBrandId() ?? $portfolio?->brand_id,
        ];
    }

    private function saveThumbnail(Portfolio $portfolio): ?Attachment
    {
        if (!$this->portfolioServiceDTO->getThumbnail()) {
            return null;
        }

        $fileData = json_decode($this->portfolioServiceDTO->getThumbnail(), true);
        PortfolioUtility::validateFile($fileData);
        $uploadedFile = new UploadedFileDTO($fileData, Auth::id());
        $uploadedFile
            ->setEntityType($portfolio->getMorphClass())
            ->setEntityId($portfolio->getKey());

        return $this->attachmentRepository->updateOrCreateAttachment($portfolio, $uploadedFile->toArray());
    }

    private function saveMainVideo(Portfolio $portfolio): ?Attachment
    {
        if (!$this->portfolioServiceDTO->getVideo()) {
            return null;
        }

        $fileData = json_decode($this->portfolioServiceDTO->getVideo(), true);
        PortfolioUtility::validateFile($fileData);
        $uploadedFile = new UploadedFileDTO($fileData, Auth::id());
        $uploadedFile
            ->setEntityType($portfolio->getMorphClass())
            ->setEntityId($portfolio->getKey());

        return $this->attachmentRepository->updateOrCreateAttachment($portfolio, $uploadedFile->toArray());
    }

    private function syncAttributes(Portfolio $portfolio): void
    {
        $data = [];
        foreach ($this->portfolioServiceDTO->getAttributes() as $key => $value) {
            if (null !== $value) {
                $data[$key] = [
                    'value_id' => $value,
                    'template' => AttributeTemplate::Attribute->value,
                ];
            }
        }
        $portfolio->attributes()->sync($data);
    }

}
