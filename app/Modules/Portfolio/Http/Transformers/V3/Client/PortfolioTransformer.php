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

namespace App\Modules\Portfolio\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;
use App\Core\Attribute\Http\Transformers\V3\Client\AttributeTransformer;
use App\Core\Brand\Http\Transformers\V3\Client\BrandTransformer;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class PortfolioTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'categories',
        'tags',
        'mainCategory',
        'attributes',
        'attachments',
        'media'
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

        return null === $category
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
        $attributes = $portfolio->attributes;

        return $this->collection($attributes, new AttributeTransformer($this->request), 'attributes');
    }

    public function includeAttachments(Portfolio $portfolio): Collection
    {
        $attachments = $portfolio->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Portfolio $portfolio): Collection
    {
        $media = $portfolio->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}
