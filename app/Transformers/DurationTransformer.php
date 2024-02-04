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

namespace App\Transformers;

use Carbon\CarbonInterval;
use League\Fractal\Resource\Collection;

class DurationTransformer extends BaseTransformer
{
    public function transform($duration): array|Collection
    {
        return [
            'seconds'     => $duration,
            'minutes'    => floor($duration / 60),
            'hours' => floor($duration / 3600),
            'human' => CarbonInterval::seconds($duration)->cascade()->forHumans(),
        ];
    }
}
