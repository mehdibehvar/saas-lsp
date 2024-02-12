<?php

namespace App\Modules\Portfolio\Http\Resources\Web;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use Illuminate\Database\Eloquent\Collection;

class PortfolioAddOrEditResourceTransformer extends BaseResourceTransformer
{
    private Collection $categories;

    private Collection $tags;
    private Collection $brands;

    public function transform(): array
    {
        return [
            'portfolio' => $this->resource,
            'categories' => $this->getCategories(),
            'tags' => $this->getTags(),
            'brands' => $this->getBrands(),
            'statuses' => PortfolioStatus::cases(),
        ];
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
