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

namespace App\Modules\LMS\Product\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\Comment\Http\Transformers\V3\Client\CommentTransformer;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Admin\VideoTransformer;
use App\Core\Media\Http\Transformers\V3\Client\ImageTransformer;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Http\Transformers\V3\ProductMetaTransformer;
use App\Modules\Marketing\Campaign\Http\Transformers\V3\Admin\CampaignTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin\CouponTransformer;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;
use App\Modules\Support\Http\Transformers\V3\Client\CommunityTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\DurationTransformer;
use App\Transformers\PriceTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class ProductTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'publishedItems',
        'terms',
        'tags',
        'categories',
        'category',
        'items',
        'chapters',
        'enrollments',
        'comments',
        'publishedDemoItems',
        'publishedEvents',
        'community',
        'attachments',
        'primaryCoupon',
        'teacherFaculty',
        'mentorFaculty',
        'mainTeacherFaculty',
        'productGifts',
        'media',
    ];

    protected array $defaultWithCounts = [
        'publishedItemsExceptChapterAndHeading',
        'media',
    ];

    protected array $additionalFields = [
        'total_gifts_price',
        'landing_logo',
        'meta',
        'final_price',
        'intro_video',
        'banner',
        'icon_multi_color',
        'icon_single_color',
        'catalogue'
    ];

    protected array $fieldsTransformer = [
        'attachment_duration_sum' => DurationTransformer::class,
        'primaryCampaign'         => CampaignTransformer::class,
    ];

    public function includePublishedItems(Product $product): Collection
    {
        $publishedItems = $product->publishedItems;

        return $this->collection($publishedItems, new ProductItemTransformer($this->request), 'publishedItems');
    }

    public function includeTerms(Product $product): Collection
    {
        $terms = $product->terms;

        return $this->collection($terms, new TermTransformer($this->request), 'terms');
    }

    public function includeTags(Product $product): Collection
    {
        $tags = $product->getRelation('tags');

        return $this->collection($tags, new TermTransformer($this->request), 'tags');
    }

    public function includeCategories(Product $product): Collection
    {
        $categories = $product->categories;

        return $this->collection($categories, new TermTransformer($this->request), 'categories');
    }

    public function includeCategory(Product $product): Item
    {
        $category = $product->category;

        return $this->item($category, new TermTransformer($this->request), 'category');
    }

    public function includeItems(Product $product): Collection
    {
        $items = $product->items;

        return $this->collection($items, new ProductItemTransformer($this->request), 'items');
    }

    public function includeChapters(Product $product): Collection
    {
        $chapters = $product->chapters;

        return $this->collection($chapters, new ProductItemTransformer($this->request), 'chapters');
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

    public function includePublishedEvents(Product $product): Collection
    {
        $publishedEvents = $product->publishedEvents;

        return $this->collection($publishedEvents, new ProductItemTransformer($this->request), 'publishedEvents');
    }

    public function includeCommunity(Product $product): Item
    {
        $community = $product->community;

        return $this->item($community, new CommunityTransformer($this->request), 'community');
    }

    public function includeAttachments(Product $product): Collection
    {
        $attachments = $product->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Product $product): Collection
    {
        $media = $product->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function includePrimaryCoupon(Product $product): Item
    {
        $primaryCoupon = $product->primaryCoupon()->first();

        return $this->item($primaryCoupon, new CouponTransformer($this->request), 'primaryCoupon');
    }

    public function includeTeacherFaculty(Product $product): Collection
    {
        $teacherFaculty = $product->teacherFaculty;

        return $this->collection($teacherFaculty, new SafeUserTransformer($this->request), 'teacherFaculty');
    }

    public function includeMentorFaculty(Product $product): Collection
    {
        $mentorFaculty = $product->mentorFaculty;

        return $this->collection($mentorFaculty, new SafeUserTransformer($this->request), 'mentorFaculty');
    }

    public function includeMainTeacherFaculty(Product $product): Item
    {
        $mainTeacherFaculty = $product->mainTeacherFaculty->first();

        return $this->item($mainTeacherFaculty, new SafeUserTransformer($this->request), 'mainTeacherFaculty');
    }

    public function includeProductGifts(Product $product): Collection
    {
        $gifts = $product->productGifts;

        return $this->collection($gifts, new $this($this->request), 'productGifts');
    }

    public function addLandingLogo(Product $product): ?string
    {
        return setting('logo_url');
    }

    public function addTotalGiftsPrice(Product $product): array|Collection
    {
        return (new PriceTransformer($this->request))->transform($product->productGifts->sum('price'));
    }

    public function addMeta(Product $product): array|Collection
    {
        return (new ProductMetaTransformer($this->request))->transform($product);
    }

    public function addFinalPrice(Product $product): array|Collection
    {
        if (null === $product->primaryCampaign) {
            return (new PriceTransformer($this->request))->transform($product->price);
        }

        $finalPrice = CouponUtility::applyOnPrice(
            $product->price,
            $product->primaryCampaign->coupon_type,
            $product->primaryCampaign->coupon_value
        );

        return (new PriceTransformer($this->request))->transform($finalPrice);
    }

    public function addIntroVideo(Product $product): array|Collection
    {
        $introVideo = $product->getFirstMedia(MediaCollectionEnum::VIDEO->value);
        if (!$introVideo) {
            return [];
        }

        $videoTransformer = resolve(VideoTransformer::class);
        return $videoTransformer->transform($introVideo);
    }

    public function addBanner(Product $product): array|Collection
    {
        $image = $product->getFirstMedia(MediaCollectionEnum::BANNER->value);
        if (!$image) {
            return [];
        }

        $imageTransformer = resolve(ImageTransformer::class);
        return $imageTransformer->transform($image);
    }

    public function addCatalogue(Product $product): array|Collection
    {
        $image = $product->getFirstMedia(MediaCollectionEnum::DOCUMENT->value);
        if (!$image) {
            return [];
        }

        $imageTransformer = resolve(MediaTransformer::class);
        return $imageTransformer->transform($image);
    }

    public function addIconMultiColor(Product $product): array|Collection
    {
        $image = $product->getFirstMedia(MediaCollectionEnum::ICON_MULTIPLE_COLOR->value);
        if (!$image) {
            return [];
        }

        $imageTransformer = resolve(ImageTransformer::class);
        return $imageTransformer->transform($image);
    }

    public function addIconSingleColor(Product $product): array|Collection
    {
        $image = $product->getFirstMedia(MediaCollectionEnum::ICON->value);
        if (!$image) {
            return [];
        }

        $imageTransformer = resolve(ImageTransformer::class);
        return $imageTransformer->transform($image);
    }
}
