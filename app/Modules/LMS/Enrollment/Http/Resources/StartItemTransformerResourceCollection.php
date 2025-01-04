<?php

namespace App\Modules\LMS\Enrollment\Http\Resources;

use App\Core\User\Entities\User;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\QC\Enums\ReviewRate;
use Illuminate\Http\Request;

class StartItemTransformerResourceCollection extends BaseResourceTransformer
{
    public function __construct(Request $request, object $item, private object $chapter)
    {
        parent::__construct($request, $item);
    }

    private Enrollment $enrollment;
    private Product $product;
    private User $user;
    private ?ProductItem $nextChapter = null;
    private ?ProductItem $prevChapter = null;
    private ?ProductItem $nextItem = null;
    private ?ProductItem $prevItem = null;

    public function transform(): array
    {
        return [
            'enrollment' => $this->enrollment,
            'chapterItems' => $this->chapter->publishedItems,
            'chapterItemsLogCount' => $this->getChapterItemsLogCount(),
            'chapter' => $this->chapter,
            'userChapterLog' => $this->chapter->log,
            'item' => $this->resource,
            'nextChapter' => $this->nextChapter,
            'prevChapter' => $this->prevChapter,
            'nextItem' => $this->nextItem,
            'prevItem' => $this->prevItem,
            'topics' => $this->topics,
            'reviews' => $this->getRelation('reviews'),
            'reviewsCount' => $this->reviews_count,
            'separatedReviewsCount' => $this->getReviewsCount(),
            'user' => $this->user,
            'product' => $this->product,
            'feedbackSuccessMessageRedirect' => sprintf("مرسی %s عزیز، در حال انتقال به جلسه بعدی", $this->user->full_name),
            'feedbackSuccessMessage' => sprintf("مرسی %s عزیز، دیدگاهت با موفقیت ذخیره شد", $this->user->full_name),
            'nextItemLink' => $this->getNextItemLink(),
            'prevItemLink' => $this->getPrevItemLink(),
            'nextChapterLink' => $this->getNextChapterLink(),
            'prevChapterLink' => $this->getPrevChapterLink(),
        ];
    }

    public function setEnrollment(Enrollment $enrollment): self
    {
        $this->enrollment = $enrollment;

        return $this;
    }

    public function setNextChapter(?ProductItem $nextChapter = null): self
    {
        if ($nextChapter && $nextChapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item must be type of chapter');
        }

        $this->nextChapter = $nextChapter;

        return $this;
    }

    public function setPrevChapter(?ProductItem $prevChapter = null): self
    {
        if ($prevChapter && $prevChapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item must be type of chapter');
        }

        $this->prevChapter = $prevChapter;

        return $this;
    }

    public function setNextItem(?ProductItem $productItem = null): self
    {
        $this->nextItem = $productItem;

        return $this;
    }

    public function setPrevItem(?ProductItem $productItem = null): self
    {
        $this->prevItem = $productItem;

        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function setProduct(Product $product): self
    {
        $this->product = $product;

        return $this;
    }

    private function getReviewsCount(): array
    {
        $count = [];

        foreach (ReviewRate::cases() as $case) {
            $name = str($case->name)->snake()->value();
            $count[] = [
                'title' => $case->toPersian(),
                'count' => $this->{$name},
                'icon_url' => $case->toEmoji(),
            ];
        }

        return $count;
    }

    private function getChapterItemsLogCount()
    {
        return $this->chapter->publishedItems
            ->pluck('log')
            ->filter()
            ->flatten()
            ->count();
    }

    private function getNextItemLink(): ?string
    {
        if (! $this->nextItem) {
            return null;
        }
        return route('course.item', [$this->product, $this->nextItem->parent_id, $this->nextItem->id]);
    }

    private function getPrevItemLink(): ?string
    {
        if (! $this->prevItem) {
            return null;
        }
        return route('course.item', [$this->product, $this->prevItem->parent_id, $this->prevItem->id]);
    }

    private function getNextChapterLink(): ?string
    {
        if (! $this->nextChapter) {
            return null;
        }
        return route('course.chapter', [$this->product, $this->nextChapter->id]);
    }

    private function getPrevChapterLink(): ?string
    {
        if (! $this->prevChapter) {
            return null;
        }
        return route('course.chapter', [$this->product, $this->prevChapter->id]);
    }
}
