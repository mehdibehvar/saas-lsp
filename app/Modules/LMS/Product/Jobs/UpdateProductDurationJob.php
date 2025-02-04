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

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/** @deprecated */
class UpdateProductDurationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private readonly Product $product
    ) {
    }

    public function handle(): void
    {
        deprecated_log();
        $meta = $this->product->meta ?? [];

        if (\is_string($meta)) {
            $meta = json_decode($meta, true);
        }

        $productItems          = $this->product->items;
        $attachmentDurationSum = 0;
        $productItems->each(static function ($productItem) use (&$attachmentDurationSum): void {
            $attachmentDurationSum += $productItem->media()
                ->where('collection_name', MediaCollectionEnum::VIDEO->value)
                ->sum('custom_properties->duration')
            ;
        });

        $meta['attachment_duration_sum'] = $attachmentDurationSum;

        $this->product->update([
            'meta' => $meta,
        ]);
    }
}
