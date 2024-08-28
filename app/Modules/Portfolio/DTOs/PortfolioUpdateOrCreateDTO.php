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

namespace App\Modules\Portfolio\DTOs;

use App\Modules\Portfolio\Enums\PortfolioStatus;
use Illuminate\Contracts\Support\Arrayable;

class PortfolioUpdateOrCreateDTO implements Arrayable
{
    public function __construct(
        private readonly string          $name,
        private readonly string          $url,
        private readonly string          $startDate,
        private readonly string          $endDate,
        private readonly string          $description,
        private readonly int             $mainCategory,
        private readonly array           $attributes,
        private readonly PortfolioStatus $status,
        private readonly int             $brandId,
        private readonly int             $progressPercent,
        private readonly ?array          $tags = null,
        private readonly ?string         $thumbnail = null,
        private readonly ?string         $video = null,
        private readonly ?int            $portfolioId = null,
        private readonly ?string         $uniqueId = null
    )
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getStartDate(): string
    {
        return $this->startDate;
    }

    public function getEndDate(): string
    {
        return $this->endDate;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getMainCategory(): int
    {
        return $this->mainCategory;
    }

    public function getTags(): ?array
    {
        return $this->tags ?? [];
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function getStatus(): PortfolioStatus
    {
        return $this->status;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getVideo(): ?string
    {
        return $this->video;
    }

    public function getProgressPercent(): int
    {
        return $this->progressPercent;
    }

    public function getPortfolioId(): ?int
    {
        return $this->portfolioId;
    }

    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
    }

    public function getBrandId(): int
    {
        return $this->brandId;
    }

    public function toArray(): array
    {
        return (array)$this;
    }
}
