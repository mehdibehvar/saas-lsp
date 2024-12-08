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

namespace App\Modules\LMS\Product\Services;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ProductItemNavigationService
{
    public function __construct(
        private ?ProductItemLockService $productItemLockService = null
    ) {
    }

    public function firstChapterOfProduct(Product $product, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('product_id', $product->id)
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->orderBy('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function lastChapterOfProduct(Product $product, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('product_id', $product->id)
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->orderByDesc('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function firstCourseOfChapter(ProductItem $chapter, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('parent_id', $chapter->id)
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderBy('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function lastCourseOfChapter(ProductItem $chapter, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('parent_id', $chapter->id)
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderByDesc('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function firstCourseOfProduct(Product $product, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('product_id', $product->id)
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderBy('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function lastCourseOfProduct(Product $product, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('product_id', $product->id)
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderByDesc('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function nextChapter(ProductItem $chapter, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('product_id', $chapter->product_id)
            ->has('publishedItems')
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->where('order', '>', $chapter->order)
            ->orderBy('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function prevChapter(ProductItem $chapter, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('product_id', $chapter->product_id)
            ->has('publishedItems')
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->where('order', '<', $chapter->order)
            ->orderByDesc('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function nextCourse(ProductItem $course, ?User $user = null, bool $repeat = false): ?ProductItem
    {
        if (!$course->parent) {
            return null;
        }

        $nextCourse = $this->nextCourseOfChapter($course->parent, $course->order, $user);

        if (!$nextCourse) {
            $chapter = $this->nextChapter($course->parent);
            if ($chapter) {
                return $this->nextCourseOfChapter($chapter, $course->order, $user);
            }
            if ($repeat) {
                $chapter    = $this->firstChapterOfProduct($course->product);
                $nextCourse = $this->firstCourseOfChapter($chapter, $user);
            }
        }

        return $nextCourse;
    }

    public function prevCourse(ProductItem $course, ?User $user = null, bool $repeat = false): ?ProductItem
    {
        if (!$course->parent) {
            return null;
        }

        $prevCourse = $this->prevCourseOfChapter($course->parent, $course->order, $user);

        if (!$prevCourse) {
            $chapter = $this->prevChapter($course->parent);
            if ($chapter) {
                return $this->prevCourseOfChapter($chapter, $course->order, $user);
            }
            if ($repeat) {
                $chapter    = $this->firstChapterOfProduct($course->product);
                $prevCourse = $this->firstCourseOfChapter($chapter, $user);
            }
        }

        return $prevCourse;
    }

    public function nextCourseOfChapter(ProductItem $chapter, int $orderId, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('parent_id', $chapter->id)
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('order', '>', $orderId)
            ->orderBy('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function prevCourseOfChapter(ProductItem $chapter, int $orderId, ?User $user = null): ?ProductItem
    {
        $item = ProductItem::query()
            ->where('parent_id', $chapter->id)
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('order', '<', $orderId)
            ->orderByDesc('order')
            ->first()
        ;

        return $this->addIsLocked($item, $user);
    }

    public function resumeCourse(Enrollment $enrollment, User $user, EnrollmentLogType $type = EnrollmentLogType::Completed): ?ProductItem
    {
        $course = ProductItem::query()
            ->where('product_id', $enrollment->entity_id)
            ->select('lms_product_items.*')
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->join(
                'lms_enrollment_logs',
                static fn ($join) => $join
                    ->on('lms_enrollment_logs.product_item_id', '=', 'lms_product_items.id')
                    ->where('user_id', $user->id)
                    ->where('enrollment_id', $enrollment->id)
                    ->whereNotNull($type->resumeConditionField())
            )
            ->orderByDesc($type->resumeOrderField())
            ->first()
        ;

        if (!$course) {
            $chapter = $this->firstChapterOfProduct($enrollment->entity);

            return $chapter ? $this->firstCourseOfChapter($chapter, $user) : null;
        }

        if (EnrollmentLogType::Visited === $type) {
            return $course;
        }

        return $this->nextCourse($course, $user, true);
    }

    public function next(ProductItem $item, ?User $user = null): ?ProductItem
    {
        if (ProductItemType::Chapter === $item->type) {
            $chapter = $this->nextChapter($item, $user);

            return $chapter ? $this->nextCourseOfChapter($chapter, $item->order, $user) : null;
        }

        return $this->nextCourse($item, $user);
    }

    public function prev(ProductItem $item, ?User $user = null): ?ProductItem
    {
        if (ProductItemType::Chapter === $item->type) {
            $chapter = $this->prevChapter($item, $user);

            return $chapter ? $this->prevCourseOfChapter($chapter, $item->order, $user) : null;
        }

        return $this->prevCourse($item, $user);
    }

    public function navigator(Enrollment $enrollment, ProductItem $item, User $user, array $methods): array
    {
        $data = [];
        foreach ($methods as $method) {
            if (! method_exists($this, $method)) {
                continue;
            }
            if ($method === 'resumeCourse') {
                $data[$method] = $this->{$method}($enrollment, $user);
                continue;
            }
            if (in_array($method,  ['firstChapterOfProduct', 'lastChapterOfProduct'])) {
                $data[$method] = $this->{$method}($item->product, $user);
                continue;
            }
            $data[$method] = $this->{$method}($item, $user);
        }
        return $data;
    }

    private function addIsLocked(?ProductItem $item = null, ?User $user = null): ?ProductItem
    {
        if (!$item) {
            return null;
        }

        if (!$this->productItemLockService && $user) {
            $enrollment = Enrollment::findByUserAndProduct($user->id, $item->product_id);
            if (null !== $enrollment) {
                $this->productItemLockService = (new ProductItemLockService($enrollment));
            }
        }

        $item->locked = false;
        if ($this->productItemLockService) {
            $item->locked = $this->productItemLockService->isLock($item);
        }

        return $item;
    }
}
