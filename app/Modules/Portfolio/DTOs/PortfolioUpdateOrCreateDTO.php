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

namespace App\Modules\Portfolio\DTOs;

use App\Modules\Portfolio\Enums\PortfolioStatus;
use Illuminate\Http\Request;

class PortfolioUpdateOrCreateDTO
{
    private string $name;

    private string $url;

    private string $startDate;

    private string $endDate;

    private string $description;

    private int $mainCategory;

    private array $categories;

    private array $tags;

    private array $attributes;

    private PortfolioStatus $status;

    private int $brandId;

    private int $progressPercent;

    private ?string $thumbnail = null;

    private ?string $video = null;

    private ?int $portfolioId = null;

    private ?string $galleryFile = null;

    private ?string $galleryFileTitle = null;

    private bool $galleryFileDisplay = true;

    private ?string $uniqueId = null;

    public static function fromRequest(Request $request): self
    {
        $self                  = new self();
        $self->name            = $request->get('name');
        $self->url             = $request->get('url');
        $self->startDate       = $request->get('start_date');
        $self->endDate         = $request->get('end_date');
        $self->description     = $request->get('description');
        $self->mainCategory    = (int) $request->get('main_category');
        $self->categories      = $request->get('categories');
        $self->tags            = $request->get('tags');
        $self->attributes      = $request->get('attributes', []);
        $self->status          = PortfolioStatus::tryFrom((int) $request->get('status'));
        $self->brandId         = (int) $request->get('brand_id');
        $self->thumbnail       = $request->get('thumbnail');
        $self->video           = $request->get('video');
        $self->progressPercent = (int) $request->get('progress_percent');
        $self->uniqueId        = $request->get('unique_id');

        return $self;
    }

    public static function fromRequestGallery(Request $request): self
    {
        $self = new self();

        $self->galleryFile        = $request->get('gallery_file');
        $self->galleryFileTitle   = $request->get('gallery_file_title');
        $self->galleryFileDisplay = 'true' === $request->get('gallery_file_display');

        return $self;
    }

    public function getGalleryFile(): ?string
    {
        return $this->galleryFile;
    }

    public function setGalleryFile(string $galleryFile): self
    {
        $this->galleryFile = $galleryFile;

        return $this;
    }

    public function getGalleryFileTitle(): ?string
    {
        return $this->galleryFileTitle;
    }

    public function setGalleryFileTitle(string $galleryFileTitle): self
    {
        $this->galleryFileTitle = $galleryFileTitle;

        return $this;
    }

    public function getGalleryFileDisplay(): bool
    {
        return $this->galleryFileDisplay;
    }

    public function setGalleryFileDisplay(bool $galleryFileDisplay): self
    {
        $this->galleryFileDisplay = $galleryFileDisplay;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function getStartDate(): string
    {
        return $this->startDate;
    }

    public function setStartDate(string $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): string
    {
        return $this->endDate;
    }

    public function setEndDate(string $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getMainCategory(): int
    {
        return $this->mainCategory;
    }

    public function setMainCategory(int $mainCategory): self
    {
        $this->mainCategory = $mainCategory;

        return $this;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function setCategories(array $categories): self
    {
        $this->categories = $categories;

        return $this;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function setTags(array $tags): self
    {
        $this->tags = $tags;

        return $this;
    }

    public function getStatus(): PortfolioStatus
    {
        return $this->status;
    }

    public function setStatus(PortfolioStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function setThumbnail(string $thumbnail): self
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    public function getVideo(): ?string
    {
        return $this->video;
    }

    public function setVideo(string $video): self
    {
        $this->video = $video;

        return $this;
    }

    public function getProgressPercent(): int
    {
        return $this->progressPercent;
    }

    public function setProgressPercent(int $progressPercent): self
    {
        $this->progressPercent = $progressPercent;

        return $this;
    }

    public function getPortfolioId(): ?int
    {
        return $this->portfolioId;
    }

    public function setPortfolioId(int $portfolioId): self
    {
        $this->portfolioId = $portfolioId;

        return $this;
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function setAttributes(array $attributes): self
    {
        $this->attributes = $attributes;

        return $this;
    }

    public function getBrandId(): int
    {
        return $this->brandId;
    }

    public function setBrandId(int $brandId): void
    {
        $this->brandId = $brandId;
    }

    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
    }
}
