<?php

namespace App\Modules\Shop\Http\Transformers\V3\Client;

use App\Core\Attribute\Http\Transformers\V3\Client\AttributeTransformer;
use App\Core\Comment\Http\Transformers\V3\Client\CommentTransformer;
use App\Core\GalleryImage\Http\Transformers\V3\Client\GalleryImageTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\Organization\Http\Transformers\V3\Client\BrandTransformer;
use App\Modules\Shop\Entities\Product;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\NullResource;

class ProductTransformer extends BaseTransformer
{
    protected array $additionalFields = [

    ];

    protected array $availableIncludes = [

    ];

    protected array $defaultIncludes = [
        'category',
        'brand',
        'attributes',
        'other_images',
        'variants',
    ];

    public function includeCategory(Product $product): Item
    {
        return $this->item($product->category, new TermTransformer($this->request));
    }

    public function includeBrand(Product $product): NullResource|Item
    {
        $brand = $product->brand;

        return is_null($brand)
            ? $this->null() : $this->item($product->brand, new BrandTransformer($this->request));
    }

    public function includeAttributes(Product $product): Collection
    {
        $tags = $product->attributes;

        return $this->collection($tags, new AttributeTransformer($this->request));
    }

    public function includeVariants(Product $product): Collection
    {
        $tags = $product->variants;

        return $this->collection($tags, new VariantTransformer($this->request));
    }

    public function includeOtherImages(Product $product): Collection
    {
        $tags = $product->otherImages;

        return $this->collection($tags, new GalleryImageTransformer($this->request));
    }
}
