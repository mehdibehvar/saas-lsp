<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Product\Http\Transformers\V3;

use App\Transformers\BaseTransformer;
use App\Transformers\DurationTransformer;
use App\Transformers\ImageTransformer;
use League\Fractal\Resource\Collection;

class ProductMetaTransformer extends BaseTransformer
{
    public function transform($product): array|Collection
    {
        $meta = $product->meta;

        return [
            'color' => $meta['color'] ?? '',
            'slogan' => $meta['slogan'] ?? '',
            'demo_video_urls' => $meta['demo_video_urls'] ?? [],
            'review_rate_avg' => $meta['review_rate_avg'] ?? 0,
            'short_description' => $meta['short_description'] ?? null,
            'attachment_duration_sum' => (new DurationTransformer($this->request))->transform($meta['attachment_duration_sum'] ?? 0),
        ];
    }
}
