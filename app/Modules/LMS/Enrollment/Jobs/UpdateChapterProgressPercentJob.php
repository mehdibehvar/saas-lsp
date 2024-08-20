<?php

namespace App\Modules\LMS\Enrollment\Jobs;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateChapterProgressPercentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private ProductItem $productItem,
                                private Enrollment  $enrollment,
                                private User        $user)
    {
    }

    public function handle()
    {
        if (!in_array($this->productItem->type, [ProductItemType::Chapter, ProductItemType::Heading])) {
            $chapterId = $this->productItem->parent_id;

            $itemsCount = ProductItem::query()
                ->where('product_id', $this->productItem->product_id)
                ->where('parent_id', $chapterId)
                ->whereNotNull('published_at')
                ->count();

            $itemsIds = ProductItem::query()
                ->where('product_id', $this->productItem->product_id)
                ->where('parent_id', $chapterId)
                ->whereNotNull('published_at')
                ->orderBy('order')
                ->pluck('id')
                ->toArray();

            $enrollmentLogsCount = EnrollmentLog::query()
                ->where('enrollment_id', $this->enrollment->id)
                ->where('user_id', $this->user->id)
                ->whereIn('product_item_id', $itemsIds)
                ->count();

            EnrollmentLog::query()
                ->where('enrollment_id', $this->enrollment->id)
                ->where('product_item_id', $chapterId)
                ->where('user_id', $this->user->id)
                ->updateOrInsert([
                    'enrollment_id' => $this->enrollment->id,
                    'product_item_id' => $chapterId,
                    'user_id' => $this->user->id,
                ], [
                    'progress_percent' => (int) PercentageCalculation::part($enrollmentLogsCount)->whole($itemsCount)->calculate(),
                ]);
        }
    }
}
