<?php

namespace App\Modules\LMS\Product\Services;

use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

class ProductItemNavigationService
{
    public function firstChapterOfProduct(Product $product): ?ProductItem
    {
        return $product->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->with('enrollmentLog')
            ->orderBy('order')
            ->first();
    }

    public function lastChapterOfProduct(Product $product): ?ProductItem
    {
        return $product->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->with('enrollmentLog')
            ->orderByDesc('order')
            ->first();
    }

    public function firstCourseOfChapter(ProductItem $chapter): ?ProductItem
    {
        return $chapter->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderBy('order')
            ->first();
    }

    public function lastCourseOfChapter(ProductItem $chapter): ?ProductItem
    {
        return $chapter->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderByDesc('order')
            ->first();
    }

    public function nextChapter(ProductItem $chapter): ?ProductItem
    {
        return $chapter->product->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->where('order', '>', $chapter->order)
            ->orderBy('order')
            ->first();
    }

    public function prevChapter(ProductItem $chapter): ?ProductItem
    {
        return $chapter->product->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->where('order', '<', $chapter->order)
            ->orderByDesc('order')
            ->first();
    }

    public function nextCourse(ProductItem $course): ?ProductItem
    {
        if (! $course->parent) {
            return null;
        }

        $nextCourse = $this->nextCourseOfChapter($course->parent, $course->order);

        if (! $nextCourse) {
            if ($chapter = $this->nextChapter($course->parent)) {
                return $this->nextCourseOfChapter($chapter, $course->order);
            }
            $chapter = $this->firstChapterOfProduct($course->product);
            $nextCourse = $this->firstCourseOfChapter($chapter);
        }
        return $nextCourse;
    }

    public function prevCourse(ProductItem $course): ?ProductItem
    {
        if (! $course->parent) {
            return null;
        }

        $prevCourse = $this->prevCourseOfChapter($course->parent, $course->order);

        if (! $prevCourse) {
            if ($chapter = $this->prevChapter($course->parent)) {
                return $this->prevCourseOfChapter($chapter, $course->order);
            }
            $chapter = $this->firstChapterOfProduct($course->product);
            $prevCourse = $this->firstCourseOfChapter($chapter);
        }
        return $prevCourse;
    }

    public function nextCourseOfChapter(ProductItem $chapter, int $orderId): ?ProductItem
    {
        return $chapter->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('order', '>', $orderId)
            ->orderBy('order')
            ->first();
    }

    public function prevCourseOfChapter(ProductItem $chapter, int $orderId): ?ProductItem
    {
        return $chapter->items()
            ->whereNotNull('published_at')
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('order', '<', $orderId)
            ->orderByDesc('order')
            ->first();
    }

    public function latestChapterVisited(Enrollment $enrollment, User $user): ?ProductItem
    {
        $chapter = $enrollment->entity->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->whereHas('enrollmentLog', fn ($query) => $query->when($user, fn ($query) => $query->where('user_id', $user->id)))
            ->with(['enrollmentLog' => fn ($query) => $query->when($user, fn ($query) => $query->where('user_id', $user->id))])
            ->orderByDesc('order')
            ->first();
        if (! $chapter) {
            $chapter = $this->firstChapterOfProduct($enrollment->entity);
        }

        return $chapter;
    }

    public function latestCourseVisited(Enrollment $enrollment, User $user): ?ProductItem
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
            return $this->firstCourseOfChapter($chapter);
        }

        return $this->nextCourse($course);
    }
}