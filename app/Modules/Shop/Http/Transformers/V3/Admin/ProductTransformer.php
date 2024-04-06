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

namespace App\Modules\Shop\Http\Transformers\V3\Admin;

use App\Core\Attribute\Http\Transformers\V3\Admin\AttributeTransformer;
use App\Core\GalleryImage\Http\Transformers\V3\Admin\GalleryImageTransformer;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Modules\Organization\Http\Transformers\V3\Client\BrandTransformer;
use App\Modules\Shop\Entities\Product;
use App\Modules\Shop\Http\Transformers\V3\Client\VariantTransformer;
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
        'gallery_images',
        'variants',
        'attributes',
        'additives',
        'recommended_products',
    ];

    public function includeCategory(Product $product): Item
    {
        return $this->item($product->category, new TermTransformer($this->request));
    }

    public function includeBrand(Product $product): Item|NullResource
    {
        $brand = $product->brand;

        return null === $brand
            ? $this->null() : $this->item($product->brand, new BrandTransformer($this->request));
    }

    public function includeAttributes(Product $product): Collection
    {
        $tags = $product->attributes;

        return $this->collection($tags, new AttributeTransformer($this->request));
    }

    public function includeAdditives(Product $product): Collection
    {
        $additives = $product->additives;

        return $this->collection($additives, new AttributeTransformer($this->request));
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

    public function includeGalleryImages(Product $product): Collection
    {
        $galleryImages = $product->galleryImages;

        return $this->collection($galleryImages, new GalleryImageTransformer($this->request));
    }

    public function includeRecommendedProducts(Product $product):Collection
    {
        $recommended = $product->recommendedProducts;
        return $this->collection($recommended, new self($this->request));
    }
}
