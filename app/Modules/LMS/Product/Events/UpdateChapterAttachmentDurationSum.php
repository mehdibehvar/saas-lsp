<?php

namespace App\Modules\LMS\Product\Events;

use App\Core\Attachment\Entities\Attachment;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Core\Attachment\Entities\HasAttachment;

class UpdateChapterAttachmentDurationSum implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private ProductItem $chapter)
    {
    }

    public function handle()
    {
        $parentPayload = json_decode($this->chapter->payload ?? '', true) ?? [];

        $parentChildrenIds = ProductItem::where('parent_id', $this->chapter->id)->pluck('id')->toArray() ?? [];
        $attachmentsIds = HasAttachment::where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $parentChildrenIds)
            ->pluck('attachment_id')
            ->toArray();

        $parentPayload['attachment_duration_sum'] = Attachment::findMany($attachmentsIds)->sum('duration') ?? 0;

        $this->chapter->update([
            'payload' => json_encode($parentPayload),
        ]);
    }
}
