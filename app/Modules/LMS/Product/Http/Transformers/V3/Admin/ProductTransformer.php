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

namespace App\Modules\LMS\Product\Http\Transformers\V3\Admin;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Comment\Http\Transformers\V3\Admin\CommentTransformer;
use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Admin\EnrollmentTransformer;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\Support\Http\Transformers\V3\Admin\CommunityTransformer;
use App\Services\Tax;
use App\Transformers\BaseTransformer;
use App\Transformers\PriceTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class ProductTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'items',
        'publishedItems',
        'chapters',
        'publishedChapters',
        'chaptersAndHeadings',
        'terms',
        'enrollments',
        'comments',
        'publishedDemoItems',
        'community',
        'media',
        'demoItems',
    ];

    protected array $additionalFields = [
        'tax_value',
        'price_with_tax',
        'upload_types',
        'item_types',
    ];

    public function includeItems(Product $product): Collection
    {
        $items = $product->items;

        return $this->collection($items, new ProductItemTransformer($this->request), 'items');
    }

    public function includePublishedItems(Product $product): Collection
    {
        $publishedItems = $product->publishedItems;

        return $this->collection($publishedItems, new ProductItemTransformer($this->request), 'publishedItems');
    }

    public function includeChapters(Product $product): Collection
    {
        $chapters = $product->chapters;

        return $this->collection($chapters, new ProductItemTransformer($this->request), 'chapters');
    }

    public function includePublishedChapters(Product $product): Collection
    {
        $publishedChapters = $product->publishedChapters;

        return $this->collection($publishedChapters, new ProductItemTransformer($this->request), 'publishedChapters');
    }

    public function includeChaptersAndHeadings(Product $product): Collection
    {
        $chaptersAndHeadings = $product->chaptersAndHeadings;

        return $this->collection($chaptersAndHeadings, new ProductItemTransformer($this->request), 'chaptersAndHeadings');
    }

    public function includeTerms(Product $product): Collection
    {
        $terms = $product->terms;

        return $this->collection($terms, new TermTransformer($this->request), 'terms');
    }

    public function includeEnrollments(Product $product): Collection
    {
        $enrollments = $product->enrollments;

        return $this->collection($enrollments, new EnrollmentTransformer($this->request), 'enrollments');
    }

    public function includeComments(Product $product): Collection
    {
        $comments = $product->comments;

        return $this->collection($comments, new CommentTransformer($this->request), 'comments');
    }

    public function includePublishedDemoItems(Product $product): Collection
    {
        $publishedDemoItems = $product->publishedDemoItems;

        return $this->collection($publishedDemoItems, new ProductItemTransformer($this->request), 'publishedDemoItems');
    }

    public function includeCommunity(Product $product): Item
    {
        $community = $product->community;

        return $this->item($community, new CommunityTransformer($this->request), 'community');
    }

    public function includeMedia(Product $product): Collection
    {
        $media = $product->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function includeDemoItems(Product $product): Collection
    {
        $demoItems = $product->demoItems;

        return $this->collection($demoItems, new MediaTransformer($this->request), 'demoItems');
    }

    public function addTaxValue(Product $product): array|Collection
    {
        $priceVat = (new Tax())->getAmountVat($product->price);

        return (new PriceTransformer($this->request))->transform($priceVat);
    }

    public function addPriceWithTax(Product $product): array|Collection
    {
        $priceVat     = (new Tax())->getAmountVat($product->price);
        $priceWithTax = $product->price + $priceVat;

        return (new PriceTransformer($this->request))->transform($priceWithTax);
    }

    public function addUploadTypes(): array
    {
        return AttachmentType::caseWithPersianName();
    }

    public function addItemTypes(): array
    {
        return [
            ProductItemType::Video->value   => ProductItemType::Video->toPersian(),
            ProductItemType::Podcast->value => ProductItemType::Podcast->toPersian(),
            ProductItemType::Text->value    => ProductItemType::Text->toPersian(),
            ProductItemType::Kata->value    => ProductItemType::Kata->toPersian(),
            ProductItemType::Quiz->value    => ProductItemType::Quiz->toPersian(),
            ProductItemType::Event->value   => ProductItemType::Event->toPersian(),
        ];
    }
}
