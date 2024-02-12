<?php

namespace App\Modules\Portfolio\DTOs;

use App\Modules\Portfolio\Enums\PortfolioStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PortfolioServiceDTO
{
    private string $name;
    private string $url;
    private Carbon $startDate;
    private Carbon $endDate;
    private string $description;
    private int $mainCategory;
    private array $categories;
    private array $tags;
    private PortfolioStatus $status;
    private int $brandId;
    private string $thumbnail;
    private string $video;
    private int $progressPercent;
    private ?int $portfolioId;

    public static function fromRequest(Request $request): self
    {
        $self = new self();
        $self->name = $request->get('name');
        $self->url = $request->get('url');
        $self->startDate = Carbon::parse($request->get('start_date'));
        $self->endDate = Carbon::parse($request->get('end_date'));
        $self->description = $request->get('description');
        $self->mainCategory = $request->get('main_category');
        $self->categories = $request->get('categories', []);
        $self->tags = $request->get('tags', []);
        $self->status = PortfolioStatus::tryFrom($request->get('status'));
        $self->brand_id = $request->get('brand_id');
        $self->thumbnail = $request->get('thumbnail');
        $self->video = $request->get('video');
        $self->progressPercent = (int)$request->get('progress_percent');

        return $self;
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

    public function getStartDate(): Carbon
    {
        return $this->startDate;
    }

    public function setStartDate(Carbon $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): Carbon
    {
        return $this->endDate;
    }

    public function setEndDate(Carbon $endDate): self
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

    public function getThumbnail(): string
    {
        return $this->thumbnail;
    }

    public function setThumbnail(string $thumbnail): self
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    public function getVideo(): string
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

    public function getBrandId(): int
    {
        return $this->brandId;
    }

    public function setBrandId(int $brandId): void
    {
        $this->brandId = $brandId;
    }
}
