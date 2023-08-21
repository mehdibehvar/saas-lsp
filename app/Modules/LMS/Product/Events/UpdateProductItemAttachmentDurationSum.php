<?php

namespace App\Modules\LMS\Product\Events;

use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateProductItemAttachmentDurationSum implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private ProductItem $productItem)
    {
    }

    public function handle()
    {
        $payload = json_decode($this->productItem->payload ?? '', true) ?? [];
        $payload['attachment_duration_sum'] = $this->productItem->attachments()->sum('duration');

        $this->productItem->update([
            'payload' => json_encode($payload),
        ]);
    }
}
