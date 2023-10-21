<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ProductItemNavigationService
{
    public function firstChapterOfProduct(Product $product, ?User $user = null): ?ProductItem
    {
        $item = $product->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->orderBy('order')
            ->first();

        return $this->addIsLocked($item, $user);
    }

    public function lastChapterOfProduct(Product $product, ?User $user = null): ?ProductItem
    {
        $item = $product->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->orderByDesc('order')
            ->first();

        return $this->addIsLocked($item, $user);
    }

    public function firstCourseOfChapter(ProductItem $chapter, ?User $user = null): ?ProductItem
    {
        $item = $chapter->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderBy('order')
            ->first();

        return $this->addIsLocked($item, $user);
    }

    public function lastCourseOfChapter(ProductItem $chapter, ?User $user = null): ?ProductItem
    {
        $item = $chapter->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderByDesc('order')
            ->first();

        return $this->addIsLocked($item, $user);
    }

    public function nextChapter(ProductItem $chapter, ?User $user = null): ?ProductItem
    {
        $item = $chapter->product->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->where('order', '>', $chapter->order)
            ->orderBy('order')
            ->first();

        return $this->addIsLocked($item, $user);
    }

    public function prevChapter(ProductItem $chapter, ?User $user = null): ?ProductItem
    {
        $item = $chapter->product->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->where('order', '<', $chapter->order)
            ->orderByDesc('order')
            ->first();

        return $this->addIsLocked($item, $user);
    }

    public function nextCourse(ProductItem $course, ?User $user = null, bool $repeat = false): ?ProductItem
    {
        if (! $course->parent) {
            return null;
        }

        $nextCourse = $this->nextCourseOfChapter($course->parent, $course->order, $user);

        if (! $nextCourse) {
            if ($chapter = $this->nextChapter($course->parent)) {
                return $this->nextCourseOfChapter($chapter, $course->order, $user);
            }
            if ($repeat) {
                $chapter = $this->firstChapterOfProduct($course->product);
                $nextCourse = $this->firstCourseOfChapter($chapter, $user);
            }
        }

        return $nextCourse;
    }

    public function prevCourse(ProductItem $course, ?User $user = null, bool $repeat = false): ?ProductItem
    {
        if (! $course->parent) {
            return null;
        }

        $prevCourse = $this->prevCourseOfChapter($course->parent, $course->order, $user);

        if (! $prevCourse) {
            if ($chapter = $this->prevChapter($course->parent)) {
                return $this->prevCourseOfChapter($chapter, $course->order, $user);
            }
            if ($repeat) {
                $chapter = $this->firstChapterOfProduct($course->product);
                $prevCourse = $this->firstCourseOfChapter($chapter, $user);
            }
        }

        return $prevCourse;
    }

    public function nextCourseOfChapter(ProductItem $chapter, int $orderId, ?User $user = null): ?ProductItem
    {
        $item = $chapter->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('order', '>', $orderId)
            ->orderBy('order')
            ->first();

        return $this->addIsLocked($item, $user);
    }

    public function prevCourseOfChapter(ProductItem $chapter, int $orderId, ?User $user = null): ?ProductItem
    {
        $item = $chapter->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('order', '<', $orderId)
            ->orderByDesc('order')
            ->first();

        return $this->addIsLocked($item, $user);
    }

    public function resumeCourse(Enrollment $enrollment, User $user): ?ProductItem
    {
        $course = $enrollment->entity->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereHas('enrollmentLog',
                fn ($query) => $query->where('user_id', $user->id)
                    ->where('enrollment_id', $enrollment->id)
                    ->whereNotNull('completed_at')
            )
            ->orderByDesc('order')
            ->first();

        if (! $course) {
            $chapter = $this->firstChapterOfProduct($enrollment->entity);
            return $this->firstCourseOfChapter($chapter, $user);
        }

        return $this->nextCourse($course, $user, true);
    }

    private function addIsLocked(?ProductItem $item = null, ?User $user = null): ?ProductItem
    {
        if (! $item) {
            return null;
        }

        $item->locked = false;
        if ($user && ($enrollment = Enrollment::findByUserAndProduct($user->id, $item->product_id))) {
            $item->locked = (new ProductItemLockService())->isLock($enrollment, $item);
        }

        return $item;
    }

    public function firstItemOfChapter(ProductItem $chapter): ?ProductItem
    {
        $firstItemOfChapter = ProductItem::query()
            ->where('product_id', $chapter->product_id)
            ->where('parent_id', $chapter->id)
            ->orderBy('order')
            ->whereNotNull('published_at')
            ->first();

        if ($chapter->type != ProductItemType::Chapter or is_null($firstItemOfChapter)) {
            return ProductItem::query()
                ->where('product_id', $chapter->product_id)
                ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                ->orderBy('order')
                ->whereNotNull('published_at')
                ->first();
        }

        return $firstItemOfChapter;
    }
}
