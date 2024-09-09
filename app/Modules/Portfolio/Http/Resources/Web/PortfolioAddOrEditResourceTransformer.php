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

namespace App\Modules\Portfolio\Http\Resources\Web;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Term\Entities\Term;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class PortfolioAddOrEditResourceTransformer extends BaseResourceTransformer
{
    private ?Collection $categories = null;

    private ?Term $category = null;

    private ?Collection $tags = null;

    private ?Collection $brands = null;

    private ?Collection $attributes = null;

    private ?Collection $gallery = null;

    public function transform(): array
    {
        return [
            'portfolio'  => $this->portfolio(),
            'category'   => $this->getCategory(),
            'categories' => [
                'all'                      => $this->getCategories(),
                'portfolio-categories-ids' => $this->resource->categories->pluck('id')->toArray(),
            ],
            'tags' => [
                'all'                => $this->getTags(),
                'portfolio-tags-ids' => $this->resource->tags->pluck('id')->toArray(),
            ],
            'attributes' => [
                'all'                      => $this->getAttributes(),
                'portfolio-attributes-ids' => $this->resource->attributes()->withPivot('value_id')->get()->toArray(),
            ],
            'brands'   => $this->getBrands(),
            'statuses' => PortfolioStatus::cases(),
            'gallery'  => $this->getGallery(),
        ];
    }

    public function portfolio(): array|object
    {
        $portfolio = $this->resource;

        $portfolio->start_date = Carbon::parse($portfolio->start_date)->format('Y-m-d');
        $portfolio->end_date   = Carbon::parse($portfolio->end_date)->format('Y-m-d');

        $portfolio->thumbnail_uri = $portfolio->getFirstMediaUrl(MediaCollectionEnum::IMAGE->value, MediaConversionEnum::SMALL_THUMBNAIL->value);
        $portfolio->video_uri     = $portfolio->getFirstMediaUrl(MediaCollectionEnum::VIDEO->value);

        return $portfolio;
    }

    public function getCategories(): ?Collection
    {
        return $this->categories;
    }

    public function setCategories(?Collection $categories = null): self
    {
        $this->categories = $categories;

        return $this;
    }

    public function getCategory(): ?Term
    {
        return $this->category;
    }

    public function setCategory(?Term $category = null): self
    {
        $this->category = $category;

        return $this;
    }

    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function setTags(?Collection $tags = null): self
    {
        $this->tags = $tags;

        return $this;
    }

    public function setBrands(?Collection $brands = null): self
    {
        $this->brands = $brands;

        return $this;
    }

    public function getBrands(): Collection
    {
        return $this->brands;
    }

    public function setAttributes(?Collection $attributes = null): self
    {
        $this->attributes = $attributes;

        return $this;
    }

    public function getAttributes(): ?Collection
    {
        return $this->attributes;
    }

    public function getGallery(): ?Collection
    {
        return $this->gallery;
    }

    public function setGallery(?Collection $gallery): self
    {
        $this->gallery = $gallery;

        return $this;
    }
}
