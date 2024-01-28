<?php

namespace App\Modules\LMS\Enrollment\Http\Resources;

use App\Core\User\Entities\User;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\QC\Enums\ReviewRate;
use Illuminate\Database\Eloquent\Collection;

class StartItemTransformerResourceCollection extends BaseResourceTransformer
{
    private Enrollment $enrollment;
    private ?EnrollmentLog $userChapterLog = null;
    private Collection $chapterItems;
    private Collection $topics;
    private Collection $reviews;
    private array $reviewsCount;
    private ProductItem $chapter;
    private ?ProductItem $nextChapter = null;
    private ?ProductItem $prevChapter = null;
    private ?ProductItem $nextItem = null;
    private ?ProductItem $prevItem = null;
    private User $user;
    private Product $product;
    private int $chapterItemsLogCount;


    public function transform(): array
    {
        return [
            'enrollment' => $this->enrollment,
            'chapterItems' => $this->chapterItems,
            'chapterItemsLogCount' => $this->chapterItemsLogCount,
            'chapter' => $this->chapter,
            'userChapterLog' => $this->userChapterLog,
            'item' => $this->resource,
            'nextChapter' => $this->nextChapter,
            'prevChapter' => $this->prevChapter,
            'nextItem' => $this->nextItem,
            'prevItem' => $this->prevItem,
            'topics' => $this->topics,
            'reviews' => $this->reviews,
            'reviewsCount' => $this->reviewsCount,
            'user' => $this->user,
            'product' => $this->product,
            'feedbackSuccessMessageRedirect' => sprintf("مرسی %s عزیز، در حال انتقال به جلسه بعدی", $this->user->full_name),
            'feedbackSuccessMessage' => sprintf("مرسی %s عزیز، دیدگاهت با موفقیت ذخیره شد", $this->user->full_name),
        ];
    }

    public function setEnrollment(Enrollment $enrollment): self
    {
        $this->enrollment = $enrollment;

        return $this;
    }

    public function setChapterItems(Collection $chapterItems): self
    {
        $this->chapterItems = $chapterItems;

        return $this;
    }

    public function setChapterItemsLogCount(int $chapterItemsLogCount): self
    {
        $this->chapterItemsLogCount = $chapterItemsLogCount;

        return $this;
    }

    public function setChapter(ProductItem $chapter): self
    {
        if ($chapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item must be type of chapter');
        }

        $this->chapter = $chapter;

        return $this;
    }

    public function setUserChapterLog(EnrollmentLog $userChapterLog): self
    {
        $this->userChapterLog = $userChapterLog;

        return $this;
    }

    public function setNextChapter(ProductItem $nextChapter): self
    {
        if ($nextChapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item must be type of chapter');
        }

        $this->nextChapter = $nextChapter;

        return $this;
    }

    public function setPrevChapter(ProductItem $prevChapter): self
    {
        if ($prevChapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item must be type of chapter');
        }

        $this->prevChapter = $prevChapter;

        return $this;
    }


    public function setNextItem(ProductItem $productItem): self
    {
        $this->nextItem = $productItem;

        return $this;
    }

    public function setPrevItem(ProductItem $productItem): self
    {
        $this->prevItem = $productItem;

        return $this;
    }


    public function setTopics(Collection $topics): self
    {
        $this->topics = $topics;

        return $this;
    }

    public function setReviews(Collection $reviews): self
    {
        $this->reviews = $reviews;

        return $this;
    }

    public function setReviewsCount(Collection $reviewsCount): self
    {
        foreach (ReviewRate::cases() as $case) {
            $this->reviewsCount[] = [
                'title' => $case->toPersian(),
                'icon_url' => $case->toEmoji(),
                'count' => isset($reviewsCount[$case->value]) ? $reviewsCount[$case->value]->count() : 0,
            ];
        }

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
}
