<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Product\Jobs;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Entities\HasAttachment;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateChapterDurationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private readonly ProductItem $chapter
    ) {
        if (ProductItemType::Chapter !== $this->chapter->type) {
            throw new \InvalidArgumentException('Product item must be chapter');
        }
    }

    public function handle(): void
    {
        $parentPayload = $this->chapter->payload ?? [];

        if (is_string($parentPayload)) {
            $parentPayload = json_decode($parentPayload, true);
        }

        $productItems = ProductItem::query()
            ->with('media')
            ->where('parent_id', $this->chapter->id)
            ->get();

        $attachmentDurationSum = 0;
        $productItems->each(function ($productItem) use (&$attachmentDurationSum){
            $attachmentDurationSum += $productItem->media()
                ->where('collection_name', MediaCollectionEnum::VIDEO->value)
                ->sum('custom_properties->duration');
        });

        $parentPayload['attachment_duration_sum'] = $attachmentDurationSum;

        $this->chapter->update([
            'payload' => $parentPayload,
        ]);

        if (null !== $this->chapter->product) {
            UpdateProductDurationJob::dispatch($this->chapter->product);
        }
    }
}
