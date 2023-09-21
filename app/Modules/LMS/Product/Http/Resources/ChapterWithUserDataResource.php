<?php

namespace App\Modules\LMS\Product\Http\Resources;

use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Http\Resources\Json\JsonResource;

class ChapterWithUserDataResource extends JsonResource
{
    private ?Enrollment $enrollment = null;

    public function __construct($resource)
    {
        parent::__construct($resource);

        if (is_null($this->enrollment)) {
            $this->enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $this->product_id);
        }
    }

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'root_item' => $this->root_item,
            'parent_id' => $this->parent_id,
            'product_id' => $this->product_id,
            'type' => $this->type,
            'title' => $this->title,
            'description' => $this->description,
            'is_demo' => $this->is_demo,
            'is_wrapper' => $this->is_wrapper,
            'payload' => $this->payload,
            'order' => $this->order,
            'creator_id' => $this->creator_id,
            'published_at' => $this->published_at,
            'scheduled_for' => $this->scheduled_for,
            'deleted_at' => $this->deleted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'is_published' => $this->is_published,
            'items_count' => $this->chapterItemsCount(),
            'attachment_duration_sum' => $this->attachment_duration_sum,
            'progress_percent' => $this->progressPercent(),
            'completed_items' => $this->completedItems(),
            'first_item' => $this->firstItemOfChapter(),
        ];
    }

    private function chapterItemsCount(): int
    {
        return ProductItem::query()
            ->where('parent_id', $this->id)
            ->whereNotNull('published_at')
            ->count();
    }

    private function completedItems(): int
    {
        return EnrollmentLog::query()->
        whereIn('product_item_id', ProductItem::query()
            ->where('parent_id', $this->id)
            ->whereNotNull('published_at')
            ->pluck('id')
            ->toArray()
        )
            ->where('enrollment_id', $this->enrollment->id)
            ->whereNotNull('completed_at')
            ->count();
    }

    private function progressPercent(): int
    {
        return EnrollmentLog::query()
            ->where('enrollment_id', $this->enrollment->id)
            ->where('product_item_id', $this->id)
            ->where('user_id', UserService::userId())
            ->first()
            ?->progress_percent ?? 0;
    }
}
