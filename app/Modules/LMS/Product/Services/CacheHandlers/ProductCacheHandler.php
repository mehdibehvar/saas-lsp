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

namespace App\Modules\LMS\Product\Services\CacheHandlers;

use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Services\Cache\CacheHandler;
use Illuminate\Database\Eloquent\Model;

class ProductCacheHandler implements CacheHandler
{
    public function getHostModelID(Model $relatedModel): ?int
    {
        $class = \get_class($relatedModel);
        $morphClass = (new Product())->getMorphClass();
        return match (true) {
            $class === Enrollment::class && $relatedModel->entity_type === $morphClass  => (int)$relatedModel->entity_id,
            $class === ProductItem::class  => (int)$relatedModel->product_id,
            $class === MediaLibrary::class && $relatedModel->model_type === $morphClass  => (int)$relatedModel->model_id,
            default             => null
        };
    }

    public function chapterCount(int $productId, string $eventName): int
    {
        return ProductItem::query()
            ->where('product_id', $productId)
            ->where('type', ProductItemType::Chapter)
            ->whereNotNull('published_at')
            ->count()
        ;
    }

    public function itemCount(int $productId, string $eventName): int
    {
        return ProductItem::query()
            ->where('product_id', $productId)
            ->whereIn('type', [ProductItemType::Video, ProductItemType::Quiz, ProductItemType::Kata])
            ->whereNotNull('published_at')
            ->count()
        ;
    }

    public function quizCount(int $productId, string $eventName): int
    {
        return ProductItem::query()
            ->where('product_id', $productId)
            ->where('type', ProductItemType::Quiz)
            ->whereNotNull('published_at')
            ->count()
        ;
    }

    public function practiceCount(int $productId, string $eventName): int
    {
        return ProductItem::query()
            ->where('product_id', $productId)
            ->where('type', ProductItemType::Kata)
            ->whereNotNull('published_at')
            ->count()
        ;
    }

    public function studentCount(int $productId, string $eventName): int
    {
        return Enrollment::query()
            ->has('entity')
            ->where('entity_type', (new Product())->getMorphClass())
            ->where('entity_id', $productId)
            ->whereNull('refunded_at')
            ->count()
        ;
    }

    public function duration(int $productId, string $eventName): float
    {
        return (float) MediaLibrary::query()
            ->whereHasMorph(
                'model',
                ['lms_product_items'],
                static fn ($query) => $query->where('product_id', $productId)
            )
            ->sum('custom_properties->duration');
    }

    public function iconSingleColor(int $productId, string $eventName): array
    {
        $product = Product::withoutEvents(fn () => Product::query()->find($productId));
        return MediaTransformUtility::handle(
            $product,
            MediaCollectionEnum::ICON,
            MediaTransformTypeEnum::IMAGE
        );
    }

    public function iconMultiColor(int $productId, string $eventName): array
    {
        $product = Product::withoutEvents(fn () => Product::query()->find($productId));
        return MediaTransformUtility::handle(
            $product,
            MediaCollectionEnum::ICON_MULTIPLE_COLOR,
            MediaTransformTypeEnum::IMAGE
        );
    }

    public function banner(int $productId, string $eventName): array
    {
        $product = Product::withoutEvents(fn () => Product::query()->find($productId));
        return MediaTransformUtility::handle(
            $product,
            MediaCollectionEnum::BANNER,
            MediaTransformTypeEnum::IMAGE
        );
    }

    public function catalogue(int $productId, string $eventName): array
    {
        $product = Product::withoutEvents(fn () => Product::query()->find($productId));
        return MediaTransformUtility::handle(
            $product,
            MediaCollectionEnum::DOCUMENT
        );
    }

    public function introVideo(int $productId, string $eventName): array
    {
        $product = Product::withoutEvents(fn () => Product::query()->find($productId));
        return MediaTransformUtility::handle(
            $product,
            MediaCollectionEnum::VIDEO,
            MediaTransformTypeEnum::VIDEO
        );
    }
}
