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
    public function transform($meta): array|Collection
    {
        $imageTransformer = (new ImageTransformer($this->request));
        return [
            'color' => $meta['color'] ?? '',
            'slogan' => $meta['slogan'] ?? '',
            'banner_url' => isset($meta['banner_url']['url']) ? $imageTransformer->transform($meta['banner_url']['url']) : null,
            'catalogue_url' => isset($meta['catalogue_url']['url']) ? $imageTransformer->transform($meta['catalogue_url']['url']) : null,
            'intro_video' => $meta['intro_video'] ?? null,
            'demo_video_urls' => $meta['demo_video_urls'] ?? [],
            'review_rate_avg' => $meta['review_rate_avg'] ?? 0,
            'icon_multi_color' => isset($meta['icon_multi_color']) ? $imageTransformer->transform($meta['icon_multi_color']) : null,
            'icon_single_color' => isset($meta['icon_single_color']) ? $imageTransformer->transform($meta['icon_single_color']) : null,
            'short_description' => $meta['short_description'] ?? null,
            'attachment_duration_sum' => (new DurationTransformer($this->request))->transform($meta['attachment_duration_sum'] ?? 0),
        ];
    }
}
