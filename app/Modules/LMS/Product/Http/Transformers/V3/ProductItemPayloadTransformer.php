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
use App\Transformers\DateTimeTransformer;
use League\Fractal\Resource\Collection;

class ProductItemPayloadTransformer extends BaseTransformer
{
    public function transform($meta): array|Collection
    {
        return [
            'event_at' => isset($meta['event_at']) ? (new DateTimeTransformer($this->request))->transform($meta['event_at']) : null,
            'quiz_duration' => $meta['quiz_duration'] ?? 0,
            'question_count' => $meta['question_count'] ?? 0,
        ];
    }
}
