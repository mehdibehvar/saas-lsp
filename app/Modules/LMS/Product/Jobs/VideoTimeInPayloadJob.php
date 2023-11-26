<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class VideoTimeInPayloadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly ProductItem $productItem)
    {
    }

    public function handle()
    {
        $payload = json_decode($this->productItem->payload ?? '', true) ?? [];
        $payload['attachment_duration_sum'] = $this->productItem->attachments()->sum('duration');

        $this->productItem->update([
            'payload' => json_encode($payload),
        ]);

        ChapterTimeInPayloadJob::dispatch($this->productItem->parent);
    }
}
