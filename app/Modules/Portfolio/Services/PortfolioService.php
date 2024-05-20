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

namespace App\Modules\Portfolio\Services;

use App\Core\Attachment\DTOs\UploadedFileDTO;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Repositories\AttachmentRepository;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\Portfolio\DTOs\PortfolioUpdateOrCreateDTO;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Exceptions\Business\PortfolioApplicationException;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use Illuminate\Database\Eloquent\Collection;

class PortfolioService
{
    private ?int $userId = null;

    public function __construct(
        private PortfolioUpdateOrCreateDTO $portfolioServiceDTO,
        private PortfolioRepository $portfolioRepository,
        private TermRepository $termRepository,
        private AttachmentRepository $attachmentRepository
    ) {}

    public function save(): Portfolio
    {
        if ($this->portfolioServiceDTO->getPortfolioId()) {
            return $this->update();
        }

        return $this->create();
    }

    public function setUserId(int $userId): self
    {
        $this->userId = $userId;

        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function saveGallery(): ?Attachment
    {
        $portfolio = $this->portfolioRepository->find($this->portfolioServiceDTO->getPortfolioId());
        if (!$portfolio) {
            throw PortfolioApplicationException::portfolioNotFound();
        }

        $galleryFile = $this->portfolioServiceDTO->getGalleryFile();
        if (!$galleryFile) {
            return null;
        }

        $galleryFile  = json_decode($this->portfolioServiceDTO->getGalleryFile(), true);
        $this->validateFile($galleryFile);
        $uploadedFile = new UploadedFileDTO($galleryFile, $this->getUserId());
        $uploadedFile
            ->setEntityType($portfolio->getMorphClass())
            ->setEntityId($portfolio->getKey())
            ->setTitle($this->portfolioServiceDTO->getGalleryFileTitle())
            ->setType(AttachmentType::GALLERY)
        ;

        return $this->attachmentRepository->updateOrCreateAttachment($portfolio, $uploadedFile->toArray());
    }

    public function gallery(): Collection
    {
        $portfolio = $this->portfolioRepository->find($this->portfolioServiceDTO->getPortfolioId());
        if (!$portfolio) {
            throw PortfolioApplicationException::portfolioNotFound();
        }

        $portfolio->load(['attachments' => function ($query) {
            $query->orderByDesc('id');
        }]);

        return $portfolio->attachments->where('type', AttachmentType::GALLERY);
    }

    private function create(): Portfolio
    {
        $data      = $this->prepareData();
        $portfolio = $this->portfolioRepository->create($data);
        $this->termRepository->syncTerms(
            $portfolio,
            $this->portfolioServiceDTO->getTags(),
            $this->portfolioServiceDTO->getCategories(),
            $this->portfolioServiceDTO->getMainCategory()
        );

        if ($this->portfolioServiceDTO->getAttributes()) {
            $portfolio->attributes()->sync($this->portfolioServiceDTO->getAttributes());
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
//        $thumbnail = $this->saveThumbnail($portfolio);
//        $mainVideo = $this->saveMainVideo($portfolio);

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
            $this->portfolioServiceDTO->getCategories(),
            $this->portfolioServiceDTO->getMainCategory()
        );
        if ($this->portfolioServiceDTO->getAttributes()) {
            $portfolio->attributes()->sync($this->portfolioServiceDTO->getAttributes());
        }

        $data      = $this->prepareData($portfolio);
        $thumbnail = $this->saveThumbnail($portfolio);
        $mainVideo = $this->saveMainVideo($portfolio);

        $data['thumbnail_uri'] = $thumbnail?->url ?? $portfolio->thumbnail_uri;
        $data['video_uri']     = $mainVideo?->url ?? $portfolio->video_uri;

        return $this->portfolioRepository->update($data, $portfolio->id);
    }

    private function prepareData(Portfolio $portfolio = null): array
    {
        return [
            'status'           => $this->portfolioServiceDTO->getStatus()                    ?? $portfolio?->status,
            'name'             => $this->portfolioServiceDTO->getName()                        ?? $portfolio?->name,
            'start_date'       => $this->portfolioServiceDTO->getStartDate()             ?? $portfolio?->start_date,
            'end_date'         => $this->portfolioServiceDTO->getEndDate()                 ?? $portfolio?->end_date,
            'url'              => $this->portfolioServiceDTO->getUrl()                          ?? $portfolio?->url,
            'description'      => $this->portfolioServiceDTO->getDescription()          ?? $portfolio?->description,
            'progress_percent' => $this->portfolioServiceDTO->getProgressPercent() ?? $portfolio?->progress_percent,
            'brand_id'         => $this->portfolioServiceDTO->getBrandId()                 ?? $portfolio?->brand_id,
        ];
    }

    private function saveThumbnail(Portfolio $portfolio): ?Attachment
    {
        if (!$this->portfolioServiceDTO->getThumbnail()) {
            return null;
        }

        $fileData     = json_decode($this->portfolioServiceDTO->getThumbnail(), true);
        $this->validateFile($fileData);
        $uploadedFile = new UploadedFileDTO($fileData, $this->getUserId());
        $uploadedFile
            ->setEntityType($portfolio->getMorphClass())
            ->setEntityId($portfolio->getKey())
        ;

        return $this->attachmentRepository->updateOrCreateAttachment($portfolio, $uploadedFile->toArray());
    }

    private function saveMainVideo(Portfolio $portfolio): ?Attachment
    {
        if (!$this->portfolioServiceDTO->getVideo()) {
            return null;
        }

        $fileData     = json_decode($this->portfolioServiceDTO->getVideo(), true);
        $this->validateFile($fileData);
        $uploadedFile = new UploadedFileDTO($fileData, $this->getUserId());
        $uploadedFile
            ->setEntityType($portfolio->getMorphClass())
            ->setEntityId($portfolio->getKey())
        ;

        return $this->attachmentRepository->updateOrCreateAttachment($portfolio, $uploadedFile->toArray());
    }

    private function validateFile(array $file): bool
    {
        $extension = $file['extension'];

        if(
            !in_array($extension, config('portfolio.image-allowed-extensions'), true)
            && !in_array($extension, config('portfolio.video-allowed-extensions'), true)){
            throw PortfolioApplicationException::galleryItemExtensionIsNotValid();
        }

        return true;
    }
}
