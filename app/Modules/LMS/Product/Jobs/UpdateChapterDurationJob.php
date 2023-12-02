<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateChapterDurationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly ProductItem $chapter)
    {
        if ($this->chapter->type != ProductItemType::Chapter) {
            throw new \InvalidArgumentException('Product item must be chapter');
        }
    }

    public function handle()
    {
        $parentPayload = json_decode($this->chapter->payload ?? '', true) ?? [];

        $parentChildrenIds = ProductItem::where('parent_id', $this->chapter->id)->pluck('id')->toArray() ?? [];
        $attachmentsIds = HasAttachment::where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $parentChildrenIds)
            ->pluck('attachment_id')
            ->toArray();

        $parentPayload['attachment_duration_sum'] = Attachment::query()
            ->whereIn('id', $attachmentsIds)
            ->sum('duration') ?? 0;

        $this->chapter->update([
            'payload' => json_encode($parentPayload),
        ]);

        UpdateProductDurationJob::dispatch($this->chapter->product);
    }
}
