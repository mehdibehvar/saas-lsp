<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateVideoDurationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly ProductItem $productItem)
    {
    }

    public function handle()
    {
        $payload = $this->productItem->payload ?? [];

        if (is_string($payload)) {
            $payload = json_decode($payload, true);
        }

        $payload['attachment_duration_sum'] = $this->productItem->media()
            ->where('collection_name', MediaCollectionEnum::VIDEO->value)
            ->sum('custom_properties->duration');

        $this->productItem->update([
            'payload' => $payload,
        ]);

        if ($this->productItem->parent && ProductItemType::Chapter === $this->productItem->parent->type) {
            UpdateChapterDurationJob::dispatch($this->productItem->parent);
        }
    }
}
