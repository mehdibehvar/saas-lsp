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
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/** @deprecated */
class UpdateVideoDurationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private readonly ProductItem $productItem
    ) {
    }

    public function handle(): void
    {
        deprecated_log();
        $payload = $this->productItem->payload ?? [];

        if (\is_string($payload)) {
            $payload = json_decode($payload, true);
        }

        $payload['attachment_duration_sum'] = $this->productItem->media()
            ->where('collection_name', MediaCollectionEnum::VIDEO->value)
            ->sum('custom_properties->duration')
        ;

        $this->productItem->update([
            'payload' => $payload,
        ]);

        if ($this->productItem->parent && ProductItemType::Chapter === $this->productItem->parent->type) {
            UpdateChapterDurationJob::dispatch($this->productItem->parent);
        }
    }
}
