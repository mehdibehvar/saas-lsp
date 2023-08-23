<?php

namespace App\Modules\LMS\Product\Events;

use App\Core\Attachment\Entities\Attachment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Core\Attachment\Entities\HasAttachment;

class UpdateProductAttachmentDurationSum implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private Product $product)
    {
    }

    public function handle()
    {
        $meta = json_decode($this->product->meta ?? '', true) ?? [];

        $attachmentsIds = HasAttachment::query()
            ->where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $this->product->items()->pluck('id')->toArray())
            ->pluck('attachment_id')
            ->toArray();

        $meta['attachment_duration_sum'] = Attachment::findMany($attachmentsIds)->sum('duration');

        $this->product->update([
            'meta' => json_encode($meta),
        ]);
    }

}
