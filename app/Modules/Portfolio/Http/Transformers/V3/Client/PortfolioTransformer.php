<?php

namespace App\Modules\Portfolio\Http\Transformers\V3\Client;

use App\Core\Attribute\Http\Transformers\V3\Client\AttributeTransformer;
use App\Core\Brand\Http\Transformers\V3\Client\BrandTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Portfolio\Entities\Portfolio;

class PortfolioTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'categories',
        'tags',
        'mainCategory',
        'attributes',
    ];

    protected array $defaultIncludes = [
        'brand',
    ];

    public function includeBrand(Portfolio $portfolio): Item
    {
        $brand = $portfolio->brand;

        return $this->item($brand, new BrandTransformer($this->request), 'brand');
    }

    public function includeCategories(Portfolio $portfolio): Collection
    {
        $categories = $portfolio->categories;

        return $this->collection($categories, new TermTransformer($this->request), 'categories');
    }

    public function includeMainCategory(Portfolio $portfolio)
    {
        $category = $portfolio->mainCategory;
        return is_null($category)
            ? $this->null() :
            $this->item($category, new TermTransformer($this->request), 'mainCategory');
    }

    public function includeTags(Portfolio $portfolio): Collection
    {
        $tags = $portfolio->tags;

        return $this->collection($tags, new TermTransformer($this->request), 'tags');
    }

    public function includeAttributes(Portfolio $portfolio): Collection
    {
        $tags = $portfolio->attributes;

        return $this->collection($tags, new AttributeTransformer($this->request));
    }
}
