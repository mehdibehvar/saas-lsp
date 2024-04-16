<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateProductDurationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly Product $product)
    {
    }

    public function handle()
    {
        $meta = $this->product->meta ?? [];

        if (is_string($meta)) {
            $meta = json_decode($meta, true);
        }

        $attachmentsIds = HasAttachment::query()
            ->where('entity_type', 'lms_product_items')
            ->whereIn('entity_id', $this->product->items()->pluck('id')->toArray())
            ->pluck('attachment_id')
            ->toArray();

        $meta['attachment_duration_sum'] = Attachment::query()
            ->whereIn('id', $attachmentsIds)
            ->sum('duration');

        $this->product->update([
            'meta' => $meta,
        ]);
    }
}
