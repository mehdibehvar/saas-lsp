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
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\Portfolio\DTOs\PortfolioGalleryDTO;
use App\Modules\Portfolio\DTOs\PortfolioUpdateOrCreateDTO;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Exceptions\Business\PortfolioApplicationException;
use App\Modules\Portfolio\Http\Resources\Web\PortfolioAddOrEditResourceTransformer;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use App\Modules\Portfolio\Utility\PortfolioUtility;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortfolioGalleryService
{
    private ?int $userId = null;

    public function __construct(
        private readonly PortfolioGalleryDTO  $portfolioGalleryDTO,
        private readonly PortfolioRepository  $portfolioRepository,
        private readonly AttachmentRepository $attachmentRepository,
    )
    {
    }

    public function gallery(): Collection
    {
        $portfolio = $this->portfolioRepository->find($this->portfolioGalleryDTO->getPortfolioId());
        if (!$portfolio) {
            throw PortfolioApplicationException::portfolioNotFound();
        }

        $portfolio->load(['attachments' => function ($query) {
            $query->orderByDesc('id');
        }]);

        return $portfolio->attachments->where('type', AttachmentType::GALLERY);
    }

    public function saveGallery(): ?Attachment
    {
        $portfolio = $this->portfolioRepository->find($this->portfolioGalleryDTO->getPortfolioId());
        if (!$portfolio) {
            throw PortfolioApplicationException::portfolioNotFound();
        }

        $galleryFile = $this->portfolioGalleryDTO->getGalleryFile();
        if (!$galleryFile) {
            return null;
        }

        $galleryFile = json_decode($this->portfolioGalleryDTO->getGalleryFile(), true);
        PortfolioUtility::validateFile($galleryFile);
        $uploadedFile = new UploadedFileDTO($galleryFile, Auth::id());
        $uploadedFile
            ->setEntityType($portfolio->getMorphClass())
            ->setEntityId($portfolio->getKey())
            ->setTitle($this->portfolioGalleryDTO->getGalleryFileTitle())
            ->setType(AttachmentType::GALLERY);

        return $this->attachmentRepository->updateOrCreateAttachment($portfolio, $uploadedFile->toArray());
    }
}
