<?php

namespace App\Modules\Portfolio\Http\Resources\Web;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class PortfolioAddOrEditResourceTransformer extends BaseResourceTransformer
{
    private Collection $categories;

    private Collection $tags;
    private Collection $brands;

    public function transform(): array
    {
        return [
            'portfolio' => $this->portfolio(),
            'categories' => [
                'all' => $this->getCategories(),
                'portfolio-categories-ids' => $this->resource->categories->pluck('id')->toArray(),
            ],
            'tags' => [
                'all' => $this->getTags(),
                'portfolio-tags-ids' =>  $this->resource->tags->pluck('id')->toArray(),
            ],
            'brands' => $this->getBrands(),
            'statuses' => PortfolioStatus::cases(),
        ];
    }

    public function portfolio(): Portfolio
    {
        $portfolio = $this->resource;

        $portfolio->start_date = Carbon::parse($portfolio->start_date)->format('Y-m-d');
        $portfolio->end_date = Carbon::parse($portfolio->end_date)->format('Y-m-d');

        return $portfolio;
    }

    public function getCategories(): Collection
    {
        return $this->categories;
    }

    public function setCategories(Collection $categories): self
    {
        $this->categories = $categories;

        return $this;
    }

    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function setTags(Collection $tags): self
    {
        $this->tags = $tags;

        return $this;
    }

    public function setBrands(Collection $brands): self
    {
        $this->brands = $brands;

        return $this;
    }

    public function getBrands(): Collection
    {
        return $this->brands;
    }
}
