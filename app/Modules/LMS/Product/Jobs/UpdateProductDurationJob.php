<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Media\Enums\MediaCollectionEnum;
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

        $productItems = $this->product->items;
        $attachmentDurationSum = 0;
        $productItems->each(function ($productItem) use (&$attachmentDurationSum){
            $attachmentDurationSum += $productItem->media()
                ->where('collection_name', MediaCollectionEnum::VIDEO->value)
                ->sum('custom_properties->duration');
        });

        $meta['attachment_duration_sum'] = $attachmentDurationSum;

        $this->product->update([
            'meta' => $meta,
        ]);
    }
}
